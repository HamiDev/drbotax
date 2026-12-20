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
		'amazing_eyebrow'          => __( 'Limited discounts', 'drbotax' ),
		'amazing_heading'          => __( 'Amazing', 'drbotax' ) . "\n" . __( 'offer', 'drbotax' ),
		'amazing_text'             => __( 'Daily discounts on bestselling beauty brands.', 'drbotax' ),
		'amazing_link_label'       => __( 'View all', 'drbotax' ),
		'amazing_url'              => '',
		'login_title'              => '',
		'login_text'               => __( 'Sign in to continue to your account.', 'drbotax' ),
		'empty_cart_title'         => __( 'Your cart is empty', 'drbotax' ),
		'empty_cart_text'          => __( 'Browse the edit and bring something soft home.', 'drbotax' ),
		'empty_cart_button_label'  => __( 'Continue shopping', 'drbotax' ),
		'header_phone'             => '',
		'header_address'           => '',
		'header_announcement'      => __( 'Free shipping on orders over 1,000,000 tomans', 'drbotax' ),
		'header_guarantee'         => __( 'Authenticity guarantee on every product', 'drbotax' ),
		'header_tagline'           => __( 'Online beauty and personal care shop', 'drbotax' ),
		'header_phone_label'       => __( 'Skin and hair advice', 'drbotax' ),
		'header_offers_label'      => __( 'Amazing offers', 'drbotax' ),
		'header_offers_url'        => '',
		'hero_eyebrow'             => __( 'A specialist skin-care routine', 'drbotax' ),
		'hero_title'               => __( 'Radiant skin,', 'drbotax' ),
		'hero_title_line'          => __( 'with original serums', 'drbotax' ),
		'hero_text'                => __( 'Original skin-care and beauty brands, with fast delivery across the country.', 'drbotax' ),
		'hero_button_label'        => __( 'View and buy', 'drbotax' ),
		'hero_button_url'          => '',
		'hero_slide_eyebrow_1'     => __( 'A specialist skin-care routine', 'drbotax' ),
		'hero_slide_title_1'       => __( 'Radiant skin,', 'drbotax' ) . "\n" . __( 'with original serums', 'drbotax' ),
		'hero_slide_text_1'        => __( 'Original skin-care and beauty brands, with fast delivery across the country.', 'drbotax' ),
		'hero_slide_button_label_1' => __( 'View and buy', 'drbotax' ),
		'hero_slide_button_url_1'  => '',
		'routine_title'            => __( 'Daily routine set', 'drbotax' ),
		'routine_text'             => __( 'A simple set of cleanser, moisturizer, and sunscreen.', 'drbotax' ),
		'routine_link_label'       => __( 'View the sets', 'drbotax' ),
		'routine_url'              => '',
		'promo_snapp_title'        => __( 'Pay in installments with Snapp Pay', 'drbotax' ),
		'promo_snapp_url'          => '',
		'promo_digipay_title'      => __( 'Pay in installments with DigiPay', 'drbotax' ),
		'promo_digipay_url'        => '',
		'footer_about'             => __( 'Scent, shade, and care, chosen for everyday use.', 'drbotax' ),
		'footer_quick_title'       => __( 'Quick access', 'drbotax' ),
		'footer_care_title'        => __( 'Customer care', 'drbotax' ),
		'footer_copyright'         => '',
		'footer_consult_label'     => __( 'Specialist skin and hair advice', 'drbotax' ),
		'footer_contact_url'       => '',
		'footer_orders_url'        => '',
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
