<?php
/**
 * Single product page hooks and helpers.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp', 'drbotax_product_hooks' );
add_filter( 'body_class', 'drbotax_product_body_class' );
add_filter( 'woocommerce_sale_flash', 'drbotax_sale_flash_html', 10, 3 );

/**
 * Strip default WooCommerce chrome and rebuild the product summary.
 */
function drbotax_product_hooks() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

	add_action( 'woocommerce_single_product_summary', 'drbotax_product_trust_meta', 8 );
	add_action( 'woocommerce_single_product_summary', 'drbotax_product_purchase', 30 );

	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
}

/**
 * Mark single product views for scoped styles.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function drbotax_product_body_class( $classes ) {
	if ( function_exists( 'is_product' ) && is_product() ) {
		$classes[] = 'drbotax-product';
	}

	return $classes;
}

/**
 * Breadcrumb items for the visible product trail.
 *
 * @return array<int, array{name: string, url: string}>
 */
function drbotax_product_breadcrumb_items() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return array();
	}

	$product = wc_get_product( get_queried_object_id() );

	if ( ! $product instanceof WC_Product ) {
		return array();
	}

	$items = array(
		array(
			'name' => __( 'Home', 'drbotax' ),
			'url'  => home_url( '/' ),
		),
	);

	$shop_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;

	if ( $shop_id > 0 ) {
		$shop_url = get_permalink( $shop_id );

		if ( is_string( $shop_url ) && '' !== $shop_url ) {
			$items[] = array(
				'name' => get_the_title( $shop_id ),
				'url'  => $shop_url,
			);
		}
	}

	$primary = drbotax_product_primary_category( $product->get_id() );

	if ( $primary instanceof WP_Term ) {
		$ancestors = array_reverse( get_ancestors( $primary->term_id, 'product_cat' ) );

		foreach ( $ancestors as $ancestor_id ) {
			$ancestor = get_term( (int) $ancestor_id, 'product_cat' );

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

		$primary_link = get_term_link( $primary );

		if ( ! is_wp_error( $primary_link ) ) {
			$items[] = array(
				'name' => $primary->name,
				'url'  => $primary_link,
			);
		}
	}

	$items[] = array(
		'name' => $product->get_name(),
		'url'  => '',
	);

	return $items;
}

/**
 * Deepest product category for breadcrumb context.
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function drbotax_product_primary_category( $product_id ) {
	$terms = get_the_terms( (int) $product_id, 'product_cat' );

	if ( ! is_array( $terms ) || empty( $terms ) || is_wp_error( $terms ) ) {
		return null;
	}

	$default = (int) get_option( 'default_product_cat', 0 );
	$best    = null;
	$depth   = -1;

	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		if ( $default === (int) $term->term_id ) {
			continue;
		}

		$ancestors = get_ancestors( $term->term_id, 'product_cat' );
		$count     = is_array( $ancestors ) ? count( $ancestors ) : 0;

		if ( $count > $depth ) {
			$depth = $count;
			$best  = $term;
		}
	}

	if ( null === $best && isset( $terms[0] ) && $terms[0] instanceof WP_Term ) {
		return $terms[0];
	}

	return $best;
}

/**
 * First brand name assigned to a product.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function drbotax_product_brand_name( WC_Product $product ) {
	if ( ! taxonomy_exists( 'product_brand' ) ) {
		return '';
	}

	$terms = get_the_terms( $product->get_id(), 'product_brand' );

	if ( ! is_array( $terms ) || is_wp_error( $terms ) ) {
		return '';
	}

	foreach ( $terms as $term ) {
		if ( $term instanceof WP_Term && '' !== $term->name ) {
			return $term->name;
		}
	}

	return '';
}

/**
 * Brand and authenticity meta under the title.
 */
function drbotax_product_trust_meta() {
	get_template_part( 'template-parts/product/trust-meta' );
}

/**
 * Price band and add-to-cart controls.
 */
function drbotax_product_purchase() {
	get_template_part( 'template-parts/product/buy-bar' );
}

/**
 * Branded sale flash with the product discount percent.
 *
 * @param string     $html    Default flash markup.
 * @param WP_Post    $post    Product post.
 * @param WC_Product $product Product.
 * @return string
 */
function drbotax_sale_flash_html( $html, $post, $product ) {
	unset( $post );

	if ( ! $product instanceof WC_Product || ! $product->is_on_sale() ) {
		return $html;
	}

	$percent = 0;

	if ( function_exists( 'drbotax_product_sale_offer' ) ) {
		$offer   = drbotax_product_sale_offer( $product );
		$percent = isset( $offer['percent'] ) ? (int) $offer['percent'] : 0;
	}

	if ( $percent < 1 ) {
		return $html;
	}

	return sprintf(
		'<span class="onsale"><span class="screen-reader-text">%1$s</span><span aria-hidden="true">%2$s</span></span>',
		esc_html(
			sprintf(
				/* translators: %s: discount percentage. */
				__( '%s percent off', 'drbotax' ),
				(string) $percent
			)
		),
		esc_html( (string) $percent . '%' )
	);
}
