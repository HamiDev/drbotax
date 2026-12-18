<?php
/**
 * Shop catalog: filters, loop setup, and drawer script.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp', 'drbotax_shop_hooks' );
add_filter( 'loop_shop_columns', 'drbotax_shop_loop_columns' );
add_filter( 'body_class', 'drbotax_shop_body_class' );

/**
 * Whether the current view is the shop or a product taxonomy archive.
 *
 * @return bool
 */
function drbotax_is_shop_catalog() {
	return ( function_exists( 'is_shop' ) && is_shop() )
		|| ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() );
}

/**
 * Strip default WooCommerce chrome that the theme replaces.
 */
function drbotax_shop_hooks() {
	if ( ! drbotax_is_shop_catalog() ) {
		return;
	}

	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_output_all_notices', 10 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10 );
}

/**
 * Catalog columns from the Customizer.
 *
 * @return int
 */
function drbotax_shop_loop_columns() {
	$columns = (int) drbotax_mod( 'product_columns' );

	if ( $columns < 2 ) {
		$columns = 2;
	}

	if ( $columns > 4 ) {
		$columns = 4;
	}

	return $columns;
}

/**
 * Mark shop catalog views for scoped styles.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function drbotax_shop_body_class( $classes ) {
	if ( drbotax_is_shop_catalog() ) {
		$classes[] = 'drbotax-shop';
	}

	return $classes;
}

/**
 * Base URL for building filter links on the current catalog view.
 *
 * @return string
 */
function drbotax_shop_filter_base_url() {
	$link = home_url( '/' );

	if ( function_exists( 'is_shop' ) && is_shop() && function_exists( 'wc_get_page_id' ) ) {
		$shop = get_permalink( wc_get_page_id( 'shop' ) );
		if ( is_string( $shop ) && '' !== $shop ) {
			$link = $shop;
		}
	} elseif ( is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );
			if ( ! is_wp_error( $term_link ) ) {
				$link = $term_link;
			}
		}
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public catalog filters.
	if ( isset( $_GET['min_price'] ) ) {
		$link = add_query_arg( 'min_price', wc_clean( wp_unslash( $_GET['min_price'] ) ), $link );
	}

	if ( isset( $_GET['max_price'] ) ) {
		$link = add_query_arg( 'max_price', wc_clean( wp_unslash( $_GET['max_price'] ) ), $link );
	}

	if ( isset( $_GET['orderby'] ) ) {
		$link = add_query_arg( 'orderby', wc_clean( wp_unslash( $_GET['orderby'] ) ), $link );
	}

	if ( get_search_query() ) {
		$link = add_query_arg( 's', rawurlencode( htmlspecialchars_decode( get_search_query() ) ), $link );
	}

	if ( isset( $_GET['post_type'] ) ) {
		$link = add_query_arg( 'post_type', wc_clean( wp_unslash( $_GET['post_type'] ) ), $link );
	}

	if ( class_exists( 'WC_Query' ) ) {
		foreach ( WC_Query::get_layered_nav_chosen_attributes() as $taxonomy => $data ) {
			$filter_name = 'filter_' . wc_attribute_taxonomy_slug( $taxonomy );
			if ( ! empty( $data['terms'] ) ) {
				$link = add_query_arg( $filter_name, implode( ',', $data['terms'] ), $link );
			}
			if ( ! empty( $data['query_type'] ) && 'or' === $data['query_type'] ) {
				$link = add_query_arg( 'query_type_' . wc_attribute_taxonomy_slug( $taxonomy ), 'or', $link );
			}
		}
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	return $link;
}

/**
 * Nested product category tree for the filter panel.
 *
 * @return array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}>
 */
function drbotax_shop_filter_categories() {
	if ( ! function_exists( 'drbotax_get_product_category_tree' ) ) {
		return array();
	}

	return drbotax_prune_shop_filter_categories( drbotax_get_product_category_tree() );
}

/**
 * Keep parents that still have children; drop empty leaves.
 *
 * @param array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}> $nodes Tree nodes.
 * @return array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}>
 */
function drbotax_prune_shop_filter_categories( array $nodes ) {
	$default = (int) get_option( 'default_product_cat', 0 );
	$kept    = array();

	foreach ( $nodes as $node ) {
		if ( empty( $node['term'] ) || ! $node['term'] instanceof WP_Term ) {
			continue;
		}

		if ( $default === (int) $node['term']->term_id ) {
			continue;
		}

		$children = array();

		if ( ! empty( $node['children'] ) && is_array( $node['children'] ) ) {
			$children = drbotax_prune_shop_filter_categories( $node['children'] );
		}

		if ( (int) $node['term']->count < 1 && empty( $children ) ) {
			continue;
		}

		$kept[] = array(
			'term'          => $node['term'],
			'thumbnail_id'  => isset( $node['thumbnail_id'] ) ? absint( $node['thumbnail_id'] ) : 0,
			'home_image_id' => isset( $node['home_image_id'] ) ? absint( $node['home_image_id'] ) : 0,
			'children'      => $children,
		);
	}

	return $kept;
}

/**
 * Global product attribute taxonomies with their terms.
 *
 * @return array<int, array{taxonomy: string, label: string, slug: string, terms: WP_Term[]}>
 */
function drbotax_shop_filter_attributes() {
	if ( ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
		return array();
	}

	$groups = array();

	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );

		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}

		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			continue;
		}

		$groups[] = array(
			'taxonomy' => $taxonomy,
			'label'    => $attribute->attribute_label ? $attribute->attribute_label : wc_attribute_label( $taxonomy ),
			'slug'     => wc_attribute_taxonomy_slug( $taxonomy ),
			'terms'    => array_values( $terms ),
		);
	}

	return $groups;
}

/**
 * Catalog price bounds for the price filter form.
 *
 * @return array{min: float, max: float, current_min: float, current_max: float}
 */
function drbotax_shop_price_range() {
	global $wpdb;

	$min = 0.0;
	$max = 0.0;

	if ( isset( $wpdb ) && $wpdb instanceof wpdb ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Aggregate over WC lookup table.
		$row = $wpdb->get_row(
			"SELECT MIN( min_price ) AS min_price, MAX( max_price ) AS max_price FROM {$wpdb->wc_product_meta_lookup} WHERE min_price IS NOT NULL AND max_price IS NOT NULL AND max_price > 0"
		);

		if ( $row ) {
			$min = (float) $row->min_price;
			$max = (float) $row->max_price;
		}
	}

	$step = max( (float) apply_filters( 'woocommerce_price_filter_widget_step', 10 ), 1.0 );
	$min  = (float) floor( $min / $step ) * $step;
	$max  = (float) ceil( $max / $step ) * $step;

	if ( $max < $min ) {
		$max = $min;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public catalog filters.
	$current_min = isset( $_GET['min_price'] ) ? (float) wp_unslash( $_GET['min_price'] ) : $min;
	$current_max = isset( $_GET['max_price'] ) ? (float) wp_unslash( $_GET['max_price'] ) : $max;
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	$current_min = max( $min, min( $current_min, $max ) );
	$current_max = max( $min, min( $current_max, $max ) );

	if ( $current_min > $current_max ) {
		$current_min = $min;
		$current_max = $max;
	}

	return array(
		'min'         => $min,
		'max'         => $max,
		'current_min' => $current_min,
		'current_max' => $current_max,
		'step'        => $step,
	);
}

/**
 * Whether a price filter is currently applied.
 *
 * @return bool
 */
function drbotax_shop_has_price_filter() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public catalog filters.
	return isset( $_GET['min_price'] ) || isset( $_GET['max_price'] );
}

/**
 * Active filter chips for the panel and toolbar.
 *
 * @return array<int, array{label: string, url: string}>
 */
function drbotax_shop_active_filters() {
	$chips = array();
	$base  = drbotax_shop_filter_base_url();

	if ( class_exists( 'WC_Query' ) ) {
		foreach ( WC_Query::get_layered_nav_chosen_attributes() as $taxonomy => $data ) {
			$filter_name = 'filter_' . wc_attribute_taxonomy_slug( $taxonomy );
			$terms       = isset( $data['terms'] ) ? $data['terms'] : array();

			foreach ( $terms as $slug ) {
				$term = get_term_by( 'slug', $slug, $taxonomy );
				if ( ! $term instanceof WP_Term ) {
					continue;
				}

				$remaining = array_values( array_diff( $terms, array( $slug ) ) );
				$url       = remove_query_arg( array( $filter_name, 'query_type_' . wc_attribute_taxonomy_slug( $taxonomy ) ), $base );

				if ( ! empty( $remaining ) ) {
					$url = add_query_arg( $filter_name, implode( ',', $remaining ), $url );
					if ( ! empty( $data['query_type'] ) && 'or' === $data['query_type'] && count( $remaining ) > 1 ) {
						$url = add_query_arg( 'query_type_' . wc_attribute_taxonomy_slug( $taxonomy ), 'or', $url );
					}
				}

				$chips[] = array(
					'label' => $term->name,
					'url'   => $url,
				);
			}
		}
	}

	if ( drbotax_shop_has_price_filter() ) {
		$range = drbotax_shop_price_range();
		$chips[] = array(
			'label' => sprintf(
				/* translators: 1: min price, 2: max price. */
				__( 'Price: %1$s – %2$s', 'drbotax' ),
				wp_strip_all_tags( wc_price( $range['current_min'] ) ),
				wp_strip_all_tags( wc_price( $range['current_max'] ) )
			),
			'url'   => remove_query_arg( array( 'min_price', 'max_price' ), $base ),
		);
	}

	return $chips;
}

/**
 * URL that clears layered filters while keeping the archive path.
 *
 * @return string
 */
function drbotax_shop_clear_filters_url() {
	$link = home_url( '/' );

	if ( function_exists( 'is_shop' ) && is_shop() && function_exists( 'wc_get_page_id' ) ) {
		$shop = get_permalink( wc_get_page_id( 'shop' ) );
		if ( is_string( $shop ) && '' !== $shop ) {
			$link = $shop;
		}
	} elseif ( is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );
			if ( ! is_wp_error( $term_link ) ) {
				$link = $term_link;
			}
		}
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Preserve sort/search only.
	if ( isset( $_GET['orderby'] ) ) {
		$link = add_query_arg( 'orderby', wc_clean( wp_unslash( $_GET['orderby'] ) ), $link );
	}

	if ( get_search_query() ) {
		$link = add_query_arg( 's', rawurlencode( htmlspecialchars_decode( get_search_query() ) ), $link );
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	return $link;
}

/**
 * Toggle URL for one attribute term filter.
 *
 * @param string   $taxonomy Attribute taxonomy.
 * @param WP_Term  $term     Term.
 * @param string   $query_type Query type (and|or).
 * @return array{url: string, active: bool}
 */
function drbotax_shop_attribute_filter_link( $taxonomy, $term, $query_type = 'or' ) {
	$base         = drbotax_shop_filter_base_url();
	$filter_name  = 'filter_' . wc_attribute_taxonomy_slug( $taxonomy );
	$chosen       = array();
	$active       = false;

	if ( class_exists( 'WC_Query' ) ) {
		$all = WC_Query::get_layered_nav_chosen_attributes();
		if ( isset( $all[ $taxonomy ]['terms'] ) ) {
			$chosen = $all[ $taxonomy ]['terms'];
		}
	}

	$active = in_array( $term->slug, $chosen, true );
	$next   = $chosen;

	if ( $active ) {
		$next = array_values( array_diff( $chosen, array( $term->slug ) ) );
	} else {
		$next[] = $term->slug;
	}

	$url = remove_query_arg(
		array(
			$filter_name,
			'query_type_' . wc_attribute_taxonomy_slug( $taxonomy ),
		),
		$base
	);

	if ( ! empty( $next ) ) {
		asort( $next );
		$url = add_query_arg( $filter_name, implode( ',', $next ), $url );
		if ( 'or' === $query_type && count( $next ) > 1 ) {
			$url = add_query_arg( 'query_type_' . wc_attribute_taxonomy_slug( $taxonomy ), 'or', $url );
		}
		$url = str_replace( '%2C', ',', $url );
	}

	return array(
		'url'    => $url,
		'active' => $active,
	);
}

/**
 * Breadcrumb items for the shop catalog masthead.
 *
 * @return array<int, array{name: string, url: string}>
 */
function drbotax_shop_breadcrumb_items() {
	if ( ! drbotax_is_shop_catalog() ) {
		return array();
	}

	$items = array(
		array(
			'name' => __( 'Home', 'drbotax' ),
			'url'  => home_url( '/' ),
		),
	);

	$shop_id  = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
	$shop_url = $shop_id > 0 ? get_permalink( $shop_id ) : '';
	$shop_name = $shop_id > 0 ? get_the_title( $shop_id ) : __( 'Shop', 'drbotax' );

	if ( ! is_string( $shop_url ) || '' === $shop_url ) {
		$shop_url = home_url( '/' );
	}

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$items[] = array(
			'name' => $shop_name,
			'url'  => '',
		);

		return $items;
	}

	$items[] = array(
		'name' => $shop_name,
		'url'  => $shop_url,
	);

	$term = get_queried_object();

	if ( ! $term instanceof WP_Term ) {
		return $items;
	}

	$taxonomy = $term->taxonomy;

	if ( is_string( $taxonomy ) && '' !== $taxonomy ) {
		$ancestors = array_reverse( get_ancestors( $term->term_id, $taxonomy ) );

		foreach ( $ancestors as $ancestor_id ) {
			$ancestor = get_term( (int) $ancestor_id, $taxonomy );

			if ( ! $ancestor instanceof WP_Term || is_wp_error( $ancestor ) ) {
				continue;
			}

			$link = get_term_link( $ancestor );

			if ( is_wp_error( $link ) ) {
				continue;
			}

			$items[] = array(
				'name' => $ancestor->name,
				'url'  => $link,
			);
		}
	}

	$items[] = array(
		'name' => $term->name,
		'url'  => '',
	);

	return $items;
}

/**
 * Optional lead copy for the shop catalog masthead.
 *
 * @return string Plain text, ready for escaping or autop.
 */
function drbotax_shop_header_description() {
	$content = '';

	if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$content = (string) $term->description;
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() && function_exists( 'wc_get_page_id' ) ) {
		$shop_id = (int) wc_get_page_id( 'shop' );

		if ( $shop_id > 0 ) {
			$shop_page = get_post( $shop_id );

			if ( $shop_page instanceof WP_Post ) {
				$content = (string) $shop_page->post_excerpt;

				if ( '' === trim( $content ) ) {
					$content = (string) $shop_page->post_content;
				}
			}
		}
	}

	$content = trim( wp_strip_all_tags( $content ) );

	if ( '' === $content ) {
		return '';
	}

	return wp_trim_words( $content, 28, '…' );
}
