<?php
/**
 * Landing-page strip banners.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * How many strip banner slots the Customizer offers.
 *
 * @return int
 */
function drbotax_strip_banner_slot_count() {
	return 4;
}

/**
 * Seconds each strip banner stays visible.
 *
 * @return int
 */
function drbotax_strip_banner_duration() {
	return drbotax_sanitize_strip_banner_duration( get_theme_mod( 'drbotax_strip_banner_duration', 5 ) );
}

/**
 * Whether strip banners may appear on every storefront view.
 *
 * @return bool
 */
function drbotax_strip_banners_on_all_pages() {
	return (bool) get_theme_mod( 'drbotax_strip_banner_all_pages', false );
}

/**
 * Attachment data for one strip banner image.
 *
 * The original file is used so animated GIFs keep their motion.
 *
 * @param int $image_id Attachment id.
 * @return array{id: int, url: string, alt: string, width: int, height: int}|null
 */
function drbotax_strip_banner_image( $image_id ) {
	$image_id = absint( $image_id );

	if ( ! $image_id || ! wp_attachment_is_image( $image_id ) ) {
		return null;
	}

	$image_url = wp_get_attachment_url( $image_id );

	if ( ! is_string( $image_url ) || '' === $image_url ) {
		return null;
	}

	$width  = 0;
	$height = 0;
	$meta   = wp_get_attachment_metadata( $image_id );

	if ( is_array( $meta ) ) {
		if ( ! empty( $meta['width'] ) ) {
			$width = absint( $meta['width'] );
		}

		if ( ! empty( $meta['height'] ) ) {
			$height = absint( $meta['height'] );
		}
	}

	return array(
		'id'     => $image_id,
		'url'    => $image_url,
		'alt'    => trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ),
		'width'  => $width,
		'height' => $height,
	);
}

/**
 * Filled strip banners, in Customizer order.
 *
 * Empty slots are skipped.
 *
 * @return array<int, array{id: int, url: string, alt: string, width: int, height: int, link: string}>
 */
function drbotax_get_strip_banners() {
	$banners = array();
	$count   = drbotax_strip_banner_slot_count();

	for ( $index = 1; $index <= $count; $index++ ) {
		$image = drbotax_strip_banner_image( absint( get_theme_mod( 'drbotax_strip_banner_image_' . $index, 0 ) ) );

		if ( null === $image ) {
			continue;
		}

		$alt = $image['alt'];

		if ( '' === $alt ) {
			$alt = sprintf(
				/* translators: %d: banner number. */
				__( 'Banner %d', 'drbotax' ),
				$index
			);
		}

		$banners[] = array(
			'id'     => $image['id'],
			'url'    => $image['url'],
			'alt'    => $alt,
			'width'  => $image['width'],
			'height' => $image['height'],
			'link'   => esc_url_raw( (string) get_theme_mod( 'drbotax_strip_banner_url_' . $index, '' ) ),
		);
	}

	return $banners;
}

/**
 * Whether the current view should render the strip banners.
 *
 * @return bool
 */
function drbotax_should_show_strip_banners() {
	if ( function_exists( 'drbotax_is_account_login' ) && drbotax_is_account_login() ) {
		return false;
	}

	if ( empty( drbotax_get_strip_banners() ) ) {
		return false;
	}

	if ( drbotax_strip_banners_on_all_pages() ) {
		return true;
	}

	return is_front_page();
}
