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
 * Previous single-hero copy, used until slide 1 is saved in the Customizer.
 *
 * @param string $field eyebrow, title, text, button_label, or button_url.
 * @return string
 */
function drbotax_banner_legacy_value( $field ) {
	$field = sanitize_key( (string) $field );

	if ( 'title' === $field ) {
		$title = trim( (string) drbotax_mod( 'hero_title' ) );
		$line  = trim( (string) drbotax_mod( 'hero_title_line' ) );

		if ( '' !== $line ) {
			$title = '' !== $title ? $title . "\n" . $line : $line;
		}

		return $title;
	}

	$map = array(
		'eyebrow'      => 'hero_eyebrow',
		'text'         => 'hero_text',
		'button_label' => 'hero_button_label',
		'button_url'   => 'hero_button_url',
	);

	if ( ! isset( $map[ $field ] ) ) {
		return '';
	}

	return trim( (string) drbotax_mod( $map[ $field ] ) );
}

/**
 * Saved or fallback copy for one banner field.
 *
 * Slide 1 still reads the previous single-hero settings until the new
 * Customizer fields are saved.
 *
 * @param int    $index Slot number, starting at 1.
 * @param string $field eyebrow, title, text, button_label, or button_url.
 * @return string
 */
function drbotax_banner_slide_value( $index, $field ) {
	$index = absint( $index );
	$field = sanitize_key( (string) $field );
	$key   = 'drbotax_hero_slide_' . $field . '_' . $index;
	$mods  = get_theme_mods();

	if ( is_array( $mods ) && array_key_exists( $key, $mods ) ) {
		return trim( (string) $mods[ $key ] );
	}

	if ( 1 !== $index ) {
		return '';
	}

	return drbotax_banner_legacy_value( $field );
}

/**
 * Button destination for one slide. An empty setting opens the shop.
 *
 * @param string $url Saved URL.
 * @return string
 */
function drbotax_banner_slide_url( $url ) {
	$url = trim( (string) $url );

	if ( '' !== $url ) {
		return $url;
	}

	return drbotax_shop_url();
}

/**
 * Attachment data for one Customizer banner image.
 *
 * @param int $image_id Attachment id.
 * @return array{id: int, url: string, alt: string, width: int, height: int}|null
 */
function drbotax_banner_slide_image( $image_id ) {
	$image_id = absint( $image_id );

	if ( ! $image_id || ! wp_attachment_is_image( $image_id ) ) {
		return null;
	}

	$image_url = wp_get_attachment_image_url( $image_id, 'full' );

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
 * One slide from a slot, or null when a later slot is empty.
 *
 * Slide 1 always returns, using the previous hero copy when needed.
 *
 * @param int $index Slot number, starting at 1.
 * @return array{eyebrow: string, title: string, text: string, button_label: string, button_url: string, image_id: int, desktop: string, alt: string, width: int, height: int}|null
 */
function drbotax_banner_slot_slide( $index ) {
	$index        = absint( $index );
	$eyebrow      = drbotax_banner_slide_value( $index, 'eyebrow' );
	$title        = drbotax_banner_slide_value( $index, 'title' );
	$text         = drbotax_banner_slide_value( $index, 'text' );
	$button_label = drbotax_banner_slide_value( $index, 'button_label' );
	$button_url   = drbotax_banner_slide_url( drbotax_banner_slide_value( $index, 'button_url' ) );
	$image        = drbotax_banner_slide_image( absint( get_theme_mod( 'drbotax_banner_image_' . $index, 0 ) ) );
	$has_copy     = '' !== $eyebrow || '' !== $title || '' !== $text || '' !== $button_label;
	$has_image    = is_array( $image );

	if ( 1 !== $index && ! $has_copy && ! $has_image ) {
		return null;
	}

	if ( 1 === $index && '' === $title ) {
		$title = drbotax_site_name();
	}

	$alt = '';

	if ( $has_image ) {
		$alt = $image['alt'];

		if ( '' === $alt ) {
			$alt = '' !== $title ? $title : __( 'Banner', 'drbotax' );
		}
	}

	return array(
		'eyebrow'      => $eyebrow,
		'title'        => $title,
		'text'         => $text,
		'button_label' => $button_label,
		'button_url'   => $button_url,
		'image_id'     => $has_image ? $image['id'] : 0,
		'desktop'      => $has_image ? $image['url'] : '',
		'alt'          => $alt,
		'width'        => $has_image ? $image['width'] : 0,
		'height'       => $has_image ? $image['height'] : 0,
	);
}

/**
 * Slides for the homepage banner.
 *
 * Each filled slot keeps its own copy and image. Empty slots are skipped.
 *
 * @return array<int, array{eyebrow: string, title: string, text: string, button_label: string, button_url: string, image_id: int, desktop: string, alt: string, width: int, height: int}>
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

/**
 * End of the current site day.
 *
 * @return DateTimeImmutable
 */
function drbotax_daily_offer_deadline() {
	$now = new DateTimeImmutable( 'now', wp_timezone() );

	return $now->setTime( 23, 59, 59 );
}

/**
 * Hours, minutes, and seconds left in the site day.
 *
 * @return string
 */
function drbotax_daily_offer_clock() {
	$diff    = max( 0, drbotax_daily_offer_deadline()->getTimestamp() - time() );
	$hours   = (int) floor( $diff / HOUR_IN_SECONDS );
	$minutes = (int) floor( ( $diff % HOUR_IN_SECONDS ) / MINUTE_IN_SECONDS );
	$seconds = (int) ( $diff % MINUTE_IN_SECONDS );

	return sprintf( '%02d:%02d:%02d', $hours, $minutes, $seconds );
}

/**
 * Published, in-stock product IDs for homepage picks.
 *
 * @return int[]
 */
function drbotax_in_stock_product_ids() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$ids = wc_get_products(
		array(
			'status'       => 'publish',
			'limit'        => 40,
			'return'       => 'ids',
			'stock_status' => 'instock',
			'orderby'      => 'date',
			'order'        => 'DESC',
		)
	);

	if ( ! is_array( $ids ) ) {
		return array();
	}

	return array_values( array_filter( array_map( 'absint', $ids ) ) );
}

/**
 * Stable index for one calendar day.
 *
 * @param int[]  $ids  Product IDs.
 * @param string $salt Distinguishes two picks on the same day.
 * @return int
 */
function drbotax_daily_product_id( array $ids, $salt ) {
	$ids = array_values( array_filter( array_map( 'absint', $ids ) ) );

	if ( empty( $ids ) ) {
		return 0;
	}

	$seed = abs( (int) crc32( wp_date( 'Y-m-d' ) . '|' . (string) $salt ) );

	return $ids[ $seed % count( $ids ) ];
}

/**
 * One in-stock product chosen for the current day.
 *
 * The choice stays put until midnight so the offer and its countdown match.
 *
 * @return WC_Product|null
 */
function drbotax_get_daily_offer_product() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return null;
	}

	$day        = wp_date( 'Y-m-d' );
	$transient  = 'drbotax_daily_offer_' . $day;
	$cached_id  = absint( get_transient( $transient ) );
	$cached     = $cached_id ? wc_get_product( $cached_id ) : null;

	if ( $cached instanceof WC_Product && 'publish' === $cached->get_status() && $cached->is_in_stock() ) {
		return $cached;
	}

	$product_id = drbotax_daily_product_id( drbotax_in_stock_product_ids(), 'offer' );

	if ( ! $product_id ) {
		delete_transient( $transient );
		return null;
	}

	$ttl = max( MINUTE_IN_SECONDS, drbotax_daily_offer_deadline()->getTimestamp() - time() );
	set_transient( $transient, $product_id, $ttl );

	$product = wc_get_product( $product_id );

	return $product instanceof WC_Product ? $product : null;
}
