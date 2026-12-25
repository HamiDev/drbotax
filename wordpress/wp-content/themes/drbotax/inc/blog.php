<?php
/**
 * Blog post helpers: breadcrumbs, related stories, and comment form.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'comment_form_defaults', 'drbotax_comment_form_defaults' );
add_filter( 'comment_form_submit_button', 'drbotax_comment_form_submit_button', 10, 2 );
add_action( 'wp_enqueue_scripts', 'drbotax_enqueue_comment_reply' );

/**
 * Journal archive URL.
 *
 * @return string
 */
function drbotax_blog_url() {
	$page_id = (int) get_option( 'page_for_posts' );

	if ( $page_id > 0 ) {
		$url = get_permalink( $page_id );

		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	$archive = get_post_type_archive_link( 'post' );

	if ( is_string( $archive ) && '' !== $archive ) {
		return $archive;
	}

	return home_url( '/' );
}

/**
 * Visible journal title for breadcrumbs.
 *
 * @return string
 */
function drbotax_blog_title() {
	$page_id = (int) get_option( 'page_for_posts' );

	if ( $page_id > 0 ) {
		$title = get_the_title( $page_id );

		if ( is_string( $title ) && '' !== $title ) {
			return $title;
		}
	}

	return __( 'Beauty Journal', 'drbotax' );
}

/**
 * Categories assigned to a post, excluding the default uncategorized term.
 *
 * @param int $post_id Post ID.
 * @return WP_Term[]
 */
function drbotax_post_categories( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$terms   = get_the_category( $post_id );

	if ( ! is_array( $terms ) ) {
		return array();
	}

	$default = (int) get_option( 'default_category' );

	return array_values(
		array_filter(
			$terms,
			static function ( $term ) use ( $default ) {
				return $term instanceof WP_Term && (int) $term->term_id !== $default;
			}
		)
	);
}

/**
 * Breadcrumb trail for a single post.
 *
 * @return array<int, array{name: string, url: string}>
 */
function drbotax_post_breadcrumb_items() {
	if ( ! is_singular( 'post' ) ) {
		return array();
	}

	$items = array(
		array(
			'name' => __( 'Home', 'drbotax' ),
			'url'  => home_url( '/' ),
		),
		array(
			'name' => drbotax_blog_title(),
			'url'  => drbotax_blog_url(),
		),
	);

	$categories = drbotax_post_categories();

	if ( ! empty( $categories ) ) {
		$category = $categories[0];
		$link     = get_category_link( $category );

		if ( ! is_wp_error( $link ) ) {
			$items[] = array(
				'name' => $category->name,
				'url'  => $link,
			);
		}
	}

	$items[] = array(
		'name' => get_the_title(),
		'url'  => '',
	);

	return $items;
}

/**
 * Estimated reading time in minutes.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function drbotax_post_reading_minutes( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$content = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
	$parts   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
	$words   = is_array( $parts ) ? count( $parts ) : 0;

	return max( 1, (int) ceil( $words / 180 ) );
}

/**
 * Related posts, falling back to recent stories when a category has no siblings.
 *
 * @param int $post_id Post ID.
 * @param int $limit   Number of posts.
 * @return WP_Post[]
 */
function drbotax_get_related_posts( $post_id = 0, $limit = 4 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$limit   = max( 1, (int) $limit );
	$cats    = wp_list_pluck( drbotax_post_categories( $post_id ), 'term_id' );

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( ! empty( $cats ) ) {
		$args['category__in'] = array_map( 'intval', $cats );
	}

	$query = new WP_Query( $args );
	$posts = $query->posts;

	if ( empty( $posts ) && ! empty( $cats ) ) {
		unset( $args['category__in'] );
		$query = new WP_Query( $args );
		$posts = $query->posts;
	}

	wp_reset_postdata();

	return is_array( $posts ) ? $posts : array();
}

/**
 * Comment form labels that match the journal layout.
 *
 * @param array<string, mixed> $defaults Comment form defaults.
 * @return array<string, mixed>
 */
function drbotax_comment_form_defaults( $defaults ) {
	if ( ! is_array( $defaults ) ) {
		$defaults = array();
	}

	$defaults['title_reply']          = __( 'Write a comment', 'drbotax' );
	$defaults['title_reply_to']       = __( 'Reply to %s', 'drbotax' );
	$defaults['cancel_reply_link']    = __( 'Cancel reply', 'drbotax' );
	$defaults['label_submit']         = __( 'Post comment', 'drbotax' );
	$defaults['comment_notes_before'] = '';
	$defaults['class_form']           = 'comment-form post-comments__form';
	$defaults['class_submit']         = 'button';
	$defaults['title_reply_before']   = '<h2 id="reply-title" class="comment-reply-title post-comments__title">';
	$defaults['title_reply_after']    = '</h2>';

	return $defaults;
}

/**
 * Comment submit control using the theme button.
 *
 * @param string               $submit_button Submit markup.
 * @param array<string, mixed> $args          Comment form arguments.
 * @return string
 */
function drbotax_comment_form_submit_button( $submit_button, $args ) {
	unset( $submit_button );

	$label = isset( $args['label_submit'] ) ? (string) $args['label_submit'] : __( 'Post comment', 'drbotax' );
	$name  = isset( $args['name_submit'] ) ? (string) $args['name_submit'] : 'submit';
	$id    = isset( $args['id_submit'] ) ? (string) $args['id_submit'] : 'submit';
	$class = isset( $args['class_submit'] ) ? (string) $args['class_submit'] : 'button';

	return sprintf(
		'<button name="%1$s" type="submit" id="%2$s" class="%3$s">%4$s</button>',
		esc_attr( $name ),
		esc_attr( $id ),
		esc_attr( $class ),
		esc_html( $label )
	);
}

/**
 * Threaded comment replies on singular posts.
 */
function drbotax_enqueue_comment_reply() {
	if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
