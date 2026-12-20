<?php
/**
 * Newest products for the homepage fresh-shelf section.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Maximum products shown in the homepage newest-products slideshow.
 *
 * @return int
 */
function drbotax_fresh_product_limit() {
	return 8;
}

/**
 * Published, in-stock products ordered by newest first.
 *
 * @param int $limit Maximum products to return. Capped at the homepage limit.
 * @return WC_Product[]
 */
function drbotax_get_fresh_products( $limit = 0 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$max   = drbotax_fresh_product_limit();
	$limit = (int) $limit;

	if ( $limit < 1 ) {
		$limit = $max;
	}

	$products = wc_get_products(
		array(
			'status'       => 'publish',
			'limit'        => min( $max, $limit ),
			'orderby'      => 'date',
			'order'        => 'DESC',
			'stock_status' => 'instock',
		)
	);

	if ( ! is_array( $products ) ) {
		return array();
	}

	return $products;
}
