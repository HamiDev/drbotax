<?php
/**
 * Homepage banner slides.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * How many banner slots the Customizer offers.
 *
 * @return int
 */
function drbotax_banner_slot_count() {
	return 4;
}

/**
 * Theme photographs used when a slot has no Customizer image.
 *
 * @return array<int, array{file: string, width: int, height: int}>
 */
function drbotax_banner_default_files() {
	return array(
		1 => array(
			'file'   => 'banner-1.webp',
			'width'  => 1024,
			'height' => 590,
		),
		2 => array(
			'file'   => 'banner-2.webp',
			'width'  => 1024,
			'height' => 585,
		),
		3 => array(
			'file'   => 'banner-3.webp',
			'width'  => 1024,
			'height' => 585,
		),
	);
}

/**
 * Theme image used when a slot has no Customizer image.
 *
 * @param int $index Slot number, starting at 1.
 * @return string
 */
function drbotax_banner_default_image( $index ) {
	$files = drbotax_banner_default_files();

	if ( ! isset( $files[ $index ] ) ) {
		return '';
	}

	return get_template_directory_uri() . '/assets/images/' . $files[ $index ]['file'];
}

/**
 * Pixel size of a theme fallback photograph.
 *
 * @param int $index Slot number, starting at 1.
 * @return array{width: int, height: int}|null
 */
function drbotax_banner_default_size( $index ) {
	$files = drbotax_banner_default_files();

	if ( ! isset( $files[ $index ] ) ) {
		return null;
	}

	return array(
		'width'  => $files[ $index ]['width'],
		'height' => $files[ $index ]['height'],
	);
}

/**
 * One slide from a slot, or null when the slot has no image.
 *
 * Slots 1 through 3 fall back to theme photographs. Later slots stay empty.
 *
 * @param int $index Slot number, starting at 1.
 * @return array{desktop: string, mobile: string, alt: string, url: string, width: int, height: int}|null
 */
function drbotax_banner_slot_slide( $index ) {
	$image_id = absint( get_theme_mod( 'drbotax_banner_image_' . $index, 0 ) );
	$desktop  = '';
	$alt      = '';
	$width    = 1600;
	$height   = 1200;

	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		$image_url = wp_get_attachment_image_url( $image_id, 'full' );

		if ( is_string( $image_url ) ) {
			$desktop = $image_url;
		}

		$alt = trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) );

		$meta = wp_get_attachment_metadata( $image_id );

		if ( is_array( $meta ) ) {
			if ( ! empty( $meta['width'] ) ) {
				$width = absint( $meta['width'] );
			}

			if ( ! empty( $meta['height'] ) ) {
				$height = absint( $meta['height'] );
			}
		}
	}

	if ( '' === $desktop ) {
		$desktop = drbotax_banner_default_image( $index );
		$size    = drbotax_banner_default_size( $index );

		if ( is_array( $size ) ) {
			$width  = $size['width'];
			$height = $size['height'];
		}
	}

	if ( '' === $desktop ) {
		return null;
	}

	if ( '' === $alt ) {
		$alt = __( 'Banner', 'drbotax' );
	}

	$mobile_id = absint( get_theme_mod( 'drbotax_banner_image_mobile_' . $index, 0 ) );
	$mobile    = '';

	if ( $mobile_id && wp_attachment_is_image( $mobile_id ) ) {
		$mobile_url = wp_get_attachment_image_url( $mobile_id, 'large' );

		if ( is_string( $mobile_url ) ) {
			$mobile = $mobile_url;
		}
	}

	return array(
		'desktop' => $desktop,
		'mobile'  => $mobile,
		'alt'     => $alt,
		'url'     => esc_url_raw( (string) get_theme_mod( 'drbotax_banner_url_' . $index, '' ) ),
		'width'   => $width,
		'height'  => $height,
	);
}

/**
 * Slides for the homepage banner.
 *
 * Each filled slot keeps its own image. Empty slots are skipped.
 *
 * @return array<int, array{desktop: string, mobile: string, alt: string, url: string, width: int, height: int}>
 */
function drbotax_get_banner_slides() {
	$slides = array();
	$count  = drbotax_banner_slot_count();

	for ( $index = 1; $index <= $count; $index++ ) {
		$slide = drbotax_banner_slot_slide( $index );

		if ( null !== $slide ) {
			$slides[] = $slide;
		}
	}

	return $slides;
}

/**
 * Theme artwork used when an installment card has no Customizer image.
 *
 * @param string $setting_id Theme mod id.
 * @return string
 */
function drbotax_installment_promo_default_image( $setting_id ) {
	$files = array(
		'drbotax_promo_snapp_image'   => array(
			'file'   => 'promo-snapp.jpg',
			'width'  => 1024,
			'height' => 341,
		),
		'drbotax_promo_digipay_image' => array(
			'file'   => 'promo-digipay.jpg',
			'width'  => 739,
			'height' => 415,
		),
	);

	if ( ! isset( $files[ $setting_id ] ) ) {
		return '';
	}

	$file = $files[ $setting_id ];
	$path = get_template_directory() . '/assets/images/' . $file['file'];

	if ( ! is_readable( $path ) ) {
		return '';
	}

	return sprintf(
		'<img class="installment-promo__image" src="%1$s" alt="" width="%2$d" height="%3$d" loading="lazy" decoding="async" />',
		esc_url( get_template_directory_uri() . '/assets/images/' . $file['file'] ),
		(int) $file['width'],
		(int) $file['height']
	);
}

/**
 * Attachment markup for one installment card.
 *
 * A Customizer image replaces the theme artwork.
 *
 * @param string $setting_id Theme mod id.
 * @return string
 */
function drbotax_installment_promo_image( $setting_id ) {
	$image_id = absint( get_theme_mod( $setting_id, 0 ) );

	if ( ! $image_id || ! wp_attachment_is_image( $image_id ) ) {
		return drbotax_installment_promo_default_image( $setting_id );
	}

	$html = wp_get_attachment_image(
		$image_id,
		'large',
		false,
		array(
			'class' => 'installment-promo__image',
		)
	);

	return is_string( $html ) && '' !== $html ? $html : drbotax_installment_promo_default_image( $setting_id );
}

/**
 * The two installment cards beside the homepage slideshow.
 *
 * @return array<int, array{title: string, url: string, image: string}>
 */
function drbotax_get_installment_promos() {
	$definitions = array(
		array(
			'title' => 'promo_snapp_title',
			'url'   => 'promo_snapp_url',
			'image' => 'drbotax_promo_snapp_image',
		),
		array(
			'title' => 'promo_digipay_title',
			'url'   => 'promo_digipay_url',
			'image' => 'drbotax_promo_digipay_image',
		),
	);
	$promos      = array();

	foreach ( $definitions as $definition ) {
		$title = trim( (string) drbotax_mod( $definition['title'] ) );

		if ( '' === $title ) {
			continue;
		}

		$promos[] = array(
			'title' => $title,
			'url'   => esc_url_raw( (string) drbotax_mod( $definition['url'] ) ),
			'image' => drbotax_installment_promo_image( $definition['image'] ),
		);
	}

	return $promos;
}
