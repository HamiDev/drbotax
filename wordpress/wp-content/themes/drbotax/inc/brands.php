<?php
/**
 * Product brands for the homepage slideshow.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Brand logo attachment ID, or 0 when the brand has no image.
 *
 * @param WP_Term $term Brand term.
 * @return int
 */
function drbotax_brand_logo_id( WP_Term $term ) {
	return absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
}

/**
 * Published product brands for the landing page.
 *
 * @return array<int, array{id: int, name: string, url: string, logo_id: int}>
 */
function drbotax_get_home_brands() {
	if ( ! taxonomy_exists( 'product_brand' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_brand',
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	if ( ! is_array( $terms ) || is_wp_error( $terms ) ) {
		return array();
	}

	$brands = array();

	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term || '' === $term->name ) {
			continue;
		}

		$url = get_term_link( $term );

		if ( is_wp_error( $url ) ) {
			continue;
		}

		$brands[] = array(
			'id'      => (int) $term->term_id,
			'name'    => $term->name,
			'url'     => $url,
			'logo_id' => drbotax_brand_logo_id( $term ),
		);
	}

	return $brands;
}
