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
 * Theme image used when a slot has no Customizer image.
 *
 * @param int $index Slot number, starting at 1.
 * @return string
 */
function drbotax_banner_default_image( $index ) {
	$files = array(
		1 => 'banner-1.webp',
		2 => 'banner-2.webp',
		3 => 'banner-3.webp',
	);

	if ( ! isset( $files[ $index ] ) ) {
		return '';
	}

	return get_template_directory_uri() . '/assets/images/' . $files[ $index ];
}

/**
 * Default side for a slot. Right and left follow the photograph, not the writing direction.
 *
 * @param int $index Slot number, starting at 1.
 * @return string
 */
function drbotax_banner_side_default( $index ) {
	return 2 === (int) $index ? 'left' : 'right';
}

/**
 * Keep a banner text side of right or left.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function drbotax_sanitize_banner_side( $value ) {
	$value = sanitize_text_field( (string) $value );

	return in_array( $value, array( 'right', 'left' ), true ) ? $value : 'right';
}

/**
 * Text side for one slot.
 *
 * @param int $index Slot number, starting at 1.
 * @return string
 */
function drbotax_banner_side( $index ) {
	$default = drbotax_banner_side_default( $index );
	$value   = sanitize_text_field( (string) get_theme_mod( 'drbotax_banner_side_' . $index, $default ) );

	return in_array( $value, array( 'right', 'left' ), true ) ? $value : $default;
}

/**
 * One slide from a slot, or null when the slot has no image.
 *
 * Slots 1 through 3 fall back to theme photographs. Later slots stay empty.
 *
 * @param int $index Slot number, starting at 1.
 * @return array{desktop: string, mobile: string, alt: string, url: string, title: string, text: string, side: string, width: int, height: int}|null
 */
function drbotax_banner_slot_slide( $index ) {
	$image_id = absint( get_theme_mod( 'drbotax_banner_image_' . $index, 0 ) );
	$desktop  = '';
	$alt      = '';
	$width    = 1600;
	$height   = 1200;
	$title    = trim( (string) drbotax_mod( 'banner_title_' . $index ) );
	$text     = trim( (string) drbotax_mod( 'banner_text_' . $index ) );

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
	}

	if ( '' === $desktop ) {
		return null;
	}

	if ( '' === $alt ) {
		$alt = '' !== $title ? $title : __( 'Banner', 'drbotax' );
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
		'title'   => $title,
		'text'    => $text,
		'side'    => drbotax_banner_side( $index ),
		'width'   => $width,
		'height'  => $height,
	);
}

/**
 * Slides for the homepage banner.
 *
 * Each filled slot keeps its own image. Empty slots are skipped.
 *
 * @return array<int, array{desktop: string, mobile: string, alt: string, url: string, title: string, text: string, side: string, width: int, height: int}>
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
