<?php
/**
 * Article comments and reply form.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="post-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="post-comments__title">
			<?php
			$drbotax_comment_count = (int) get_comments_number();
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s comment', '%s comments', $drbotax_comment_count, 'drbotax' ) ),
				esc_html( number_format_i18n( $drbotax_comment_count ) )
			);
			?>
		</h2>

		<?php the_comments_navigation(); ?>

		<ol class="post-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php elseif ( comments_open() ) : ?>
		<p class="post-comments__empty"><?php esc_html_e( 'No comments yet. Be the first to share your thoughts.', 'drbotax' ); ?></p>
	<?php endif; ?>

	<?php if ( comments_open() ) : ?>
		<?php comment_form(); ?>
	<?php elseif ( get_comments_number() ) : ?>
		<p class="post-comments__closed"><?php esc_html_e( 'Comments are closed.', 'drbotax' ); ?></p>
	<?php endif; ?>
</section>
