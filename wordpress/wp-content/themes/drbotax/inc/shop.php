<?php
/**
 * Shop catalog: filters, loop setup, and drawer script.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp', 'drbotax_shop_hooks' );
add_action( 'woocommerce_product_query', 'drbotax_shop_sale_query' );
add_action( 'woocommerce_product_query', 'drbotax_shop_category_query' );
add_filter( 'posts_clauses', 'drbotax_shop_capture_filter_scope', PHP_INT_MAX, 2 );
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
 * Limit the catalog to on-sale products when `on_sale=1` is present.
 *
 * @param WP_Query $query Product query.
 */
function drbotax_shop_sale_query( $query ) {
	if ( is_admin() || ! $query instanceof WP_Query ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public catalog filter.
	if ( ! isset( $_GET['on_sale'] ) || '1' !== wc_clean( wp_unslash( $_GET['on_sale'] ) ) ) {
		return;
	}

	if ( ! function_exists( 'wc_get_product_ids_on_sale' ) ) {
		return;
	}

	$ids = array_values( array_filter( array_map( 'absint', wc_get_product_ids_on_sale() ) ) );

	$query->set( 'post__in', empty( $ids ) ? array( 0 ) : $ids );
}

/**
 * Shop page URL, or home if the shop page is missing.
 *
 * @return string
 */
function drbotax_shop_page_url() {
	if ( function_exists( 'wc_get_page_id' ) ) {
		$shop = get_permalink( wc_get_page_id( 'shop' ) );
		if ( is_string( $shop ) && '' !== $shop ) {
			return $shop;
		}
	}

	return home_url( '/' );
}

/**
 * Query argument used for multi-category catalog filters.
 *
 * @return string
 */
function drbotax_shop_category_filter_arg() {
	return 'filter_product_cat';
}

/**
 * Sanitize a list of product category slugs.
 *
 * @param string[] $slugs Raw slugs.
 * @return string[]
 */
function drbotax_shop_normalize_category_slugs( array $slugs ) {
	$normalized = array();

	foreach ( $slugs as $slug ) {
		$slug = sanitize_title( (string) $slug );

		if ( '' === $slug || in_array( $slug, $normalized, true ) ) {
			continue;
		}

		$term = get_term_by( 'slug', $slug, 'product_cat' );

		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		$normalized[] = $term->slug;
	}

	return $normalized;
}

/**
 * Category slugs requested through the catalog query argument.
 *
 * @return string[]
 */
function drbotax_shop_query_category_slugs() {
	$arg = drbotax_shop_category_filter_arg();

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public catalog filter.
	if ( ! isset( $_GET[ $arg ] ) ) {
		return array();
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public catalog filter.
	$raw = wc_clean( wp_unslash( $_GET[ $arg ] ) );

	if ( ! is_string( $raw ) || '' === $raw ) {
		return array();
	}

	return drbotax_shop_normalize_category_slugs( explode( ',', $raw ) );
}

/**
 * Category slugs currently applied to the catalog.
 *
 * Query filters win. A single category archive counts as selected when no query is present.
 *
 * @return string[]
 */
function drbotax_shop_chosen_category_slugs() {
	$query_slugs = drbotax_shop_query_category_slugs();

	if ( ! empty( $query_slugs ) ) {
		return $query_slugs;
	}

	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term && 'product_cat' === $term->taxonomy ) {
			return array( $term->slug );
		}
	}

	return array();
}

/**
 * Catalog path for a set of selected category slugs.
 *
 * @param string[] $slugs Category slugs.
 * @return string
 */
function drbotax_shop_category_destination_url( array $slugs ) {
	$slugs = drbotax_shop_normalize_category_slugs( $slugs );
	$shop  = drbotax_shop_page_url();

	if ( empty( $slugs ) ) {
		return $shop;
	}

	if ( 1 === count( $slugs ) ) {
		$term = get_term_by( 'slug', $slugs[0], 'product_cat' );

		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );

			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}

		return $shop;
	}

	$url = add_query_arg( drbotax_shop_category_filter_arg(), implode( ',', $slugs ), $shop );

	return str_replace( '%2C', ',', $url );
}

/**
 * Append the current catalog filter query args to a URL.
 *
 * @param string $link Base catalog URL.
 * @return string
 */
function drbotax_shop_append_filter_query_args( $link ) {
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

	if ( isset( $_GET['on_sale'] ) && '1' === wc_clean( wp_unslash( $_GET['on_sale'] ) ) ) {
		$link = add_query_arg( 'on_sale', '1', $link );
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
 * Catalog path for the current category selection or taxonomy archive.
 *
 * @return string
 */
function drbotax_shop_filter_path_url() {
	$slugs = drbotax_shop_chosen_category_slugs();

	if ( count( $slugs ) >= 2 ) {
		return drbotax_shop_category_destination_url( $slugs );
	}

	if ( 1 === count( $slugs ) ) {
		return drbotax_shop_category_destination_url( $slugs );
	}

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return drbotax_shop_page_url();
	}

	if ( is_tax() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );

			if ( ! is_wp_error( $term_link ) ) {
				return $term_link;
			}
		}
	}

	return home_url( '/' );
}

/**
 * Base URL for building filter links on the current catalog view.
 *
 * @return string
 */
function drbotax_shop_filter_base_url() {
	return drbotax_shop_append_filter_query_args( drbotax_shop_filter_path_url() );
}

/**
 * Limit the shop catalog to the union of queried product categories.
 *
 * @param WP_Query $query Product query.
 */
function drbotax_shop_category_query( $query ) {
	if ( is_admin() || ! $query instanceof WP_Query ) {
		return;
	}

	if ( ! function_exists( 'drbotax_is_shop_catalog' ) || ! drbotax_is_shop_catalog() ) {
		return;
	}

	$slugs = drbotax_shop_query_category_slugs();

	if ( empty( $slugs ) ) {
		return;
	}

	$tax_query   = $query->get( 'tax_query' );
	$tax_query   = is_array( $tax_query ) ? $tax_query : array();
	$tax_query[] = array(
		'taxonomy'         => 'product_cat',
		'field'            => 'slug',
		'terms'            => $slugs,
		'operator'         => 'IN',
		'include_children' => true,
	);

	$query->set( 'tax_query', $tax_query );
}

/**
 * Toggle URL for one product category filter.
 *
 * @param WP_Term $term Category term.
 * @return array{url: string, active: bool}
 */
function drbotax_shop_category_filter_link( $term ) {
	$chosen = drbotax_shop_chosen_category_slugs();
	$active = false;
	$next   = $chosen;

	if ( $term instanceof WP_Term ) {
		$active = in_array( $term->slug, $chosen, true );

		if ( $active ) {
			$next = array_values( array_diff( $chosen, array( $term->slug ) ) );
		} else {
			$next[] = $term->slug;
		}
	}

	return array(
		'url'    => drbotax_shop_append_filter_query_args( drbotax_shop_category_destination_url( $next ) ),
		'active' => $active,
	);
}

/**
 * Whether a category filter branch should start open.
 *
 * @param array{term?: WP_Term, children?: array<int, mixed>} $node Category tree node.
 * @return bool
 */
function drbotax_shop_filter_category_is_open( array $node ) {
	if ( empty( $node['children'] ) || ! is_array( $node['children'] ) ) {
		return false;
	}

	return drbotax_shop_filter_category_contains_chosen( $node, drbotax_shop_chosen_category_slugs() );
}

/**
 * Whether a category node or one of its descendants is selected.
 *
 * @param array{term?: WP_Term, children?: array<int, mixed>} $node   Category tree node.
 * @param string[]                                            $chosen Selected category slugs.
 * @return bool
 */
function drbotax_shop_filter_category_contains_chosen( array $node, array $chosen ) {
	if ( isset( $node['term'] ) && $node['term'] instanceof WP_Term && in_array( $node['term']->slug, $chosen, true ) ) {
		return true;
	}

	if ( empty( $node['children'] ) || ! is_array( $node['children'] ) ) {
		return false;
	}

	foreach ( $node['children'] as $child ) {
		if ( is_array( $child ) && drbotax_shop_filter_category_contains_chosen( $child, $chosen ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Reuse WooCommerce's product conditions without sorting or pagination.
 */
function drbotax_shop_capture_filter_scope( $clauses, $query ) {
	global $wpdb;

	if ( $query->is_main_query() && 'product_query' === $query->get( 'wc_query' ) ) {
		$query->set( 'drbotax_filter_scope', "SELECT {$wpdb->posts}.ID FROM {$wpdb->posts} {$clauses['join']} WHERE 1=1 {$clauses['where']}" );
	}

	return $clauses;
}

/**
 * Get the current archive's product ID subquery.
 */
function drbotax_shop_filter_scope() {
	$query = class_exists( 'WC_Query' ) ? WC_Query::get_main_query() : null;
	return $query instanceof WP_Query ? $query->get( 'drbotax_filter_scope' ) : '';
}

/**
 * Share matching terms between the sidebar and mobile drawer.
 */
function drbotax_shop_filter_term_ids() {
	global $wpdb;
	static $ids = null;

	if ( null === $ids ) {
		$scope = drbotax_shop_filter_scope();
		$ids   = array();
		if ( $scope ) {
			$terms = $wpdb->get_col(
				"SELECT DISTINCT tt.term_id
				FROM {$wpdb->term_taxonomy} AS tt
				INNER JOIN {$wpdb->term_relationships} AS tr ON tr.term_taxonomy_id = tt.term_taxonomy_id
				WHERE tr.object_id IN ( {$scope} )"
			);
			$ids = array_fill_keys( $terms, true );
		}
	}

	return $ids;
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

	return drbotax_prune_shop_filter_categories( drbotax_get_product_category_tree(), drbotax_shop_filter_term_ids() );
}

/**
 * Keep parents that still have children; drop empty leaves.
 *
 * @param array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}> $nodes Tree nodes.
 * @param array<int, bool> $term_ids Matching term IDs.
 * @return array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}>
 */
function drbotax_prune_shop_filter_categories( array $nodes, array $term_ids ) {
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
			$children = drbotax_prune_shop_filter_categories( $node['children'], $term_ids );
		}

		if ( ! isset( $term_ids[ $node['term']->term_id ] ) && empty( $children ) ) {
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
 * Product attribute taxonomies with matching terms.
 *
 * @return array<int, array{taxonomy: string, label: string, slug: string, terms: WP_Term[]}>
 */
function drbotax_shop_filter_attributes() {
	if ( ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
		return array();
	}

	$groups   = array();
	$term_ids = drbotax_shop_filter_term_ids();

	if ( empty( $term_ids ) ) {
		return array();
	}

	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );

		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}

		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'include'    => array_keys( $term_ids ),
				'hide_empty' => false,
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
 * @return array{min: float, max: float, current_min: float, current_max: float, step: float, available: bool}
 */
function drbotax_shop_price_range() {
	global $wpdb;
	static $row = null;

	$min = 0.0;
	$max = 0.0;

	$scope = drbotax_shop_filter_scope();
	if ( $scope ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Aggregate over WC lookup table.
		$row = $row ?? $wpdb->get_row(
			"SELECT MIN( min_price ) AS min_price, MAX( max_price ) AS max_price
			FROM {$wpdb->wc_product_meta_lookup}
			WHERE product_id IN ( {$scope} ) AND min_price IS NOT NULL AND max_price > 0"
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

	$current_min = max( 0, $current_min );
	$current_max = max( 0, $current_max );
	$min         = min( $min, $current_min );
	$max         = max( $max, $current_max );

	if ( $current_min > $current_max ) {
		$current_min = $min;
		$current_max = $max;
	}

	return array(
		'available'   => ! empty( $row->max_price ),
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
	$chips       = array();
	$base        = drbotax_shop_filter_base_url();
	$query_slugs = drbotax_shop_query_category_slugs();

	foreach ( $query_slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );

		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		$remaining = array_values( array_diff( $query_slugs, array( $slug ) ) );
		$chips[]   = array(
			'label' => $term->name,
			'url'   => drbotax_shop_append_filter_query_args( drbotax_shop_category_destination_url( $remaining ) ),
		);
	}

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
 * Back link for the shop navigation.
 *
 * @return string
 */
function drbotax_shop_header_back_url() {
	if ( is_product() ) {
		$category = drbotax_product_primary_category( get_queried_object_id() );

		if ( $category instanceof WP_Term ) {
			$category_url = get_term_link( $category );

			if ( ! is_wp_error( $category_url ) ) {
				return $category_url;
			}
		}

		return drbotax_shop_url();
	}

	if ( is_shop() && ! is_search() ) {
		return home_url( '/' );
	}

	$term = get_queried_object();

	if ( $term instanceof WP_Term && $term->parent ) {
		$parent_url = get_term_link( (int) $term->parent, $term->taxonomy );

		if ( ! is_wp_error( $parent_url ) ) {
			return $parent_url;
		}
	}

	return drbotax_shop_url();
}

/**
 * Heading for the shop navigation.
 *
 * @return string
 */
function drbotax_shop_header_title() {
	if ( is_shop() && ! is_search() ) {
		return __( 'Shop', 'drbotax' );
	}

	return woocommerce_page_title( false );
}

/**
 * Catalog breadcrumb trail from the home page through a product category.
 *
 * @param WP_Term|null $category Last category in the trail.
 * @return array<int, array{name: string, url: string}>
 */
function drbotax_catalog_breadcrumb_items( $category = null ) {
	$shop_id    = wc_get_page_id( 'shop' );
	$shop_title = $shop_id > 0 ? get_the_title( $shop_id ) : '';
	$items      = array(
		array(
			'name' => __( 'Home', 'drbotax' ),
			'url'  => home_url( '/' ),
		),
		array(
			'name' => '' !== $shop_title ? $shop_title : __( 'Shop', 'drbotax' ),
			'url'  => drbotax_shop_url(),
		),
	);

	if ( ! $category instanceof WP_Term ) {
		return $items;
	}

	$term_ids   = array_reverse( get_ancestors( $category->term_id, 'product_cat' ) );
	$term_ids[] = $category->term_id;

	foreach ( $term_ids as $term_id ) {
		$term = get_term( (int) $term_id, 'product_cat' );

		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		$link = get_term_link( $term );

		if ( ! is_wp_error( $link ) ) {
			$items[] = array(
				'name' => $term->name,
				'url'  => $link,
			);
		}
	}

	return $items;
}

/**
 * Render the WooCommerce search form with the theme submit button style.
 */
function drbotax_shop_header_search_form() {
	$style_submit = static function ( $markup ) {
		$form = new WP_HTML_Tag_Processor( $markup );

		while ( $form->next_tag( 'BUTTON' ) ) {
			if ( 'submit' === $form->get_attribute( 'type' ) ) {
				$form->add_class( 'button' );
				break;
			}
		}

		return $form->get_updated_html();
	};

	add_filter( 'get_product_search_form', $style_submit );
	get_product_search_form();
	remove_filter( 'get_product_search_form', $style_submit );
}

/**
 * Product category terms for hero pills.
 *
 * @param int $parent_id  Parent term ID.
 * @param int $default_id Default uncategorized term ID.
 * @return WP_Term[]
 */
function drbotax_shop_header_pill_terms( $parent_id, $default_id ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => absint( $parent_id ),
			'hide_empty' => true,
			'orderby'    => 'menu_order',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	$kept = array();

	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		if ( (int) $term->term_id === (int) $default_id || 'uncategorized' === $term->slug ) {
			continue;
		}

		$kept[] = $term;
	}

	return $kept;
}

/**
 * Build one hero pill from a product category term.
 *
 * @param WP_Term $term    Category term.
 * @param bool    $current Whether this pill is the current view.
 * @return array{label: string, url: string, current: bool}|null
 */
function drbotax_shop_header_pill_from_term( $term, $current = false ) {
	if ( ! $term instanceof WP_Term ) {
		return null;
	}

	$link = get_term_link( $term );

	if ( is_wp_error( $link ) ) {
		return null;
	}

	return array(
		'label'   => $term->name,
		'url'     => $link,
		'current' => (bool) $current,
	);
}

/**
 * Quick category pills for the catalog hero.
 *
 * @return array<int, array{label: string, url: string, current: bool}>
 */
function drbotax_shop_header_pills() {
	if ( ! drbotax_is_shop_catalog() ) {
		return array();
	}

	$default = (int) get_option( 'default_product_cat', 0 );

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return drbotax_shop_header_shop_pills( $default );
	}

	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return array();
	}

	$term = get_queried_object();

	if ( ! $term instanceof WP_Term ) {
		return array();
	}

	$children = drbotax_shop_header_pill_terms( (int) $term->term_id, $default );

	if ( ! empty( $children ) ) {
		return drbotax_shop_header_parent_pills( $children );
	}

	return drbotax_shop_header_leaf_pills( $term, $default );
}

/**
 * Top-level category pills for the shop archive.
 *
 * @param int $default_id Default uncategorized term ID.
 * @return array<int, array{label: string, url: string, current: bool}>
 */
function drbotax_shop_header_shop_pills( $default_id ) {
	$pills = array();

	foreach ( drbotax_shop_header_pill_terms( 0, $default_id ) as $term ) {
		$pill = drbotax_shop_header_pill_from_term( $term, false );

		if ( null !== $pill ) {
			$pills[] = $pill;
		}
	}

	return $pills;
}

/**
 * Child pills when the current category has children.
 *
 * @param WP_Term[] $children Child categories.
 * @return array<int, array{label: string, url: string, current: bool}>
 */
function drbotax_shop_header_parent_pills( array $children ) {
	$pills = array();

	foreach ( $children as $child ) {
		$pill = drbotax_shop_header_pill_from_term( $child, false );

		if ( null !== $pill ) {
			$pills[] = $pill;
		}
	}

	return $pills;
}

/**
 * Sibling pills when the current category is a leaf.
 *
 * @param WP_Term $term       Current category.
 * @param int     $default_id Default uncategorized term ID.
 * @return array<int, array{label: string, url: string, current: bool}>
 */
function drbotax_shop_header_leaf_pills( $term, $default_id ) {
	$parent_id = (int) $term->parent;
	$pills     = array();

	foreach ( drbotax_shop_header_pill_terms( $parent_id, $default_id ) as $sibling ) {
		$pill = drbotax_shop_header_pill_from_term(
			$sibling,
			(int) $sibling->term_id === (int) $term->term_id
		);

		if ( null !== $pill ) {
			$pills[] = $pill;
		}
	}

	return $pills;
}

/**
 * Category description for the expandable archive box.
 *
 * @return array{title: string, html: string}|array{}
 */
function drbotax_shop_category_guide() {
	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return array();
	}

	$term = get_queried_object();

	if ( ! $term instanceof WP_Term ) {
		return array();
	}

	$html  = trim( (string) $term->description );
	$plain = trim( wp_strip_all_tags( $html ) );

	if ( '' === $plain ) {
		return array();
	}

	return array(
		'title' => sprintf(
			/* translators: %s: product category name. */
			__( 'Category products %s', 'drbotax' ),
			$term->name
		),
		'html'  => $html,
	);
}
