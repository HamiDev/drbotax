<?php
/**
 * On-sale products for the homepage amazing-offer section.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Published, in-stock products that currently have a discount.
 *
 * @param int $limit Maximum products to return.
 * @return WC_Product[]
 */
function drbotax_get_sale_products( $limit = 16 ) {
	if ( ! function_exists( 'wc_get_product_ids_on_sale' ) || ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$ids = array_values( array_filter( array_map( 'absint', wc_get_product_ids_on_sale() ) ) );

	if ( empty( $ids ) ) {
		return array();
	}

	$products = wc_get_products(
		array(
			'status'       => 'publish',
			'include'      => $ids,
			'limit'        => max( 1, (int) $limit ),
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

/**
 * Shop URL filtered to products on sale.
 *
 * @return string
 */
function drbotax_sale_products_url() {
	return add_query_arg( 'on_sale', '1', drbotax_shop_url() );
}

/**
 * Amazing-offer “view all” URL from the Customizer, or the sale catalog.
 *
 * @return string
 */
function drbotax_amazing_offer_url() {
	$url = trim( (string) drbotax_mod( 'amazing_url' ) );

	if ( '' !== $url ) {
		return $url;
	}

	return drbotax_sale_products_url();
}

/**
 * Header offers link from the Customizer, or the same sale catalog as “view all”.
 *
 * @return string
 */
function drbotax_header_offers_url() {
	$url = trim( (string) drbotax_mod( 'header_offers_url' ) );

	if ( '' !== $url ) {
		return $url;
	}

	return drbotax_amazing_offer_url();
}

/**
 * Discount percent, regular price, and current price for an offer card.
 *
 * Variable products use the variation with the largest discount.
 *
 * @param WC_Product $product Product.
 * @return array{percent: int, regular: float, current: float}
 */
function drbotax_product_sale_offer( WC_Product $product ) {
	$current = (float) $product->get_price();

	if ( $product->is_type( 'variable' ) ) {
		return drbotax_variable_sale_offer( $product, $current );
	}

	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();

	return drbotax_sale_offer_from_prices( $regular, $sale, $current );
}

/**
 * Sale figures for a variable product.
 *
 * @param WC_Product $product Variable product.
 * @param float      $fallback Current catalog price when no variation sale is found.
 * @return array{percent: int, regular: float, current: float}
 */
function drbotax_variable_sale_offer( WC_Product $product, $fallback ) {
	$best = array(
		'percent' => 0,
		'regular' => 0.0,
		'current' => (float) $fallback,
	);

	foreach ( $product->get_children() as $child_id ) {
		$variation = wc_get_product( $child_id );

		if ( ! $variation instanceof WC_Product || ! $variation->is_on_sale() ) {
			continue;
		}

		$offer = drbotax_sale_offer_from_prices(
			(float) $variation->get_regular_price(),
			(float) $variation->get_sale_price(),
			(float) $variation->get_price()
		);

		if ( $offer['percent'] > $best['percent'] ) {
			$best = $offer;
		}
	}

	return $best;
}

/**
 * Build sale figures from regular and sale amounts.
 *
 * @param float $regular Regular price.
 * @param float $sale    Sale price.
 * @param float $current Fallback current price.
 * @return array{percent: int, regular: float, current: float}
 */
function drbotax_sale_offer_from_prices( $regular, $sale, $current ) {
	$regular = (float) $regular;
	$sale    = (float) $sale;
	$current = (float) $current;

	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return array(
			'percent' => 0,
			'regular' => $regular,
			'current' => $current > 0 ? $current : $sale,
		);
	}

	return array(
		'percent' => (int) round( ( ( $regular - $sale ) / $regular ) * 100 ),
		'regular' => $regular,
		'current' => $sale,
	);
}
