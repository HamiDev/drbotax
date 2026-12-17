<?php
/**
 * Shared defaults for theme mods and CSS tokens.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Visual defaults. Keys are theme-mod suffixes.
 *
 * @return array<string, string>
 */
function drbotax_get_defaults() {
	return array(
		'color_ink'       => '#241816',
		'color_paper'     => '#fffafb',
		'color_accent'    => '#c10262',
		'color_gold'      => '#a68456',
		'color_line'      => '#eadfd6',
		'color_surface'  => '#ffffff',
		'font_main'       => 'Arad',
		'font_size_base'  => '1.125rem',
		'button_radius'   => '2px',
		'content_width'   => '1440px',
		'product_columns' => '4',
		'space_unit'      => '0.5rem',
	);
}

/**
 * Allowed values for select controls, keyed by theme-mod suffix.
 *
 * @return array<string, string[]>
 */
function drbotax_choice_map() {
	return array(
		'font_size_base'  => array( '1rem', '1.0625rem', '1.125rem', '1.25rem' ),
		'button_radius'   => array( '0px', '2px', '4px', '999px' ),
		'content_width'   => array( '1120px', '1280px', '1440px', '1600px' ),
		'product_columns' => array( '2', '3', '4' ),
		'space_unit'      => array( '0.4rem', '0.5rem', '0.6rem' ),
	);
}

/**
 * Translated content defaults. Call this after the text domain can load.
 *
 * @return array<string, string>
 */
function drbotax_get_content_defaults() {
	return array(
		'featured_heading'         => __( 'Selected for you', 'drbotax' ),
		'banner_title_1'           => __( 'Color, in a quieter light', 'drbotax' ),
		'banner_text_1'            => __( 'Scent, shade, and care, side by side.', 'drbotax' ),
		'banner_title_2'           => __( 'Care, kept light', 'drbotax' ),
		'banner_text_2'            => __( 'Simple formulas for skin that wants less.', 'drbotax' ),
		'banner_title_3'           => __( 'Hair, kept calm', 'drbotax' ),
		'banner_text_3'            => __( 'Therapy for hair that wants to feel soft again.', 'drbotax' ),
		'login_title'              => '',
		'login_text'               => __( 'Sign in to continue to your account.', 'drbotax' ),
		'empty_cart_title'         => __( 'Your cart is empty', 'drbotax' ),
		'empty_cart_text'          => __( 'Browse the edit and bring something soft home.', 'drbotax' ),
		'empty_cart_button_label'  => __( 'Continue shopping', 'drbotax' ),
		'header_phone'             => '',
		'header_address'           => '',
		'promo_snapp_title'        => __( 'Pay in installments with Snapp Pay', 'drbotax' ),
		'promo_snapp_url'          => '',
		'promo_digipay_title'      => __( 'Pay in installments with DigiPay', 'drbotax' ),
		'promo_digipay_url'        => '',
		'footer_about'             => __( 'Scent, shade, and care, chosen for everyday use.', 'drbotax' ),
		'footer_quick_title'       => __( 'Quick access', 'drbotax' ),
		'footer_care_title'        => __( 'Customer care', 'drbotax' ),
		'footer_copyright'         => '',
		'social_instagram'         => '',
		'social_telegram'          => '',
		'social_whatsapp'          => '',
	);
}

/**
 * Read a theme mod with the matching default.
 *
 * @param string $key Theme-mod suffix.
 * @return string
 */
function drbotax_mod( $key ) {
	$visual = drbotax_get_defaults();

	if ( isset( $visual[ $key ] ) ) {
		return (string) get_theme_mod( 'drbotax_' . $key, $visual[ $key ] );
	}

	$content = drbotax_get_content_defaults();
	$default = isset( $content[ $key ] ) ? $content[ $key ] : '';

	return (string) get_theme_mod( 'drbotax_' . $key, $default );
}
