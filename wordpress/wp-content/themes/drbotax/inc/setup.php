<?php
/**
 * Theme supports and menu locations.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'drbotax_setup' );
add_action( 'wp', 'drbotax_cart_hooks' );
add_filter( 'body_class', 'drbotax_body_class' );
add_filter( 'woocommerce_account_menu_item_classes', 'drbotax_account_menu_item_classes', 10, 2 );

/**
 * Register supports, menus, and the text domain.
 */
function drbotax_setup() {
	load_theme_textdomain( 'drbotax', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'     => __( 'Primary', 'drbotax' ),
			'mega'        => __( 'Mega menu categories', 'drbotax' ),
			'footer'      => __( 'Quick access', 'drbotax' ),
			'footer_care' => __( 'Customer care', 'drbotax' ),
		)
	);

	$GLOBALS['content_width'] = 1440;
}

/**
 * WooCommerce cart template hooks that only apply on the cart view.
 */
function drbotax_cart_hooks() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}

	remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
}

/**
 * Mark the storefront so theme styles can win over plugin styles.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function drbotax_body_class( $classes ) {
	$classes[] = 'drbotax';

	if ( drbotax_is_account_login() ) {
		$classes[] = 'drbotax-account-login';
	}

	if ( drbotax_is_account() ) {
		$classes[] = 'drbotax-account';
	}

	if ( drbotax_is_cart_empty() ) {
		$classes[] = 'drbotax-cart-empty';
	}

	if ( is_singular( 'post' ) ) {
		$classes[] = 'drbotax-post';
	}

	return $classes;
}

/**
 * Ensure the current My Account nav item gets the active class.
 *
 * @param string[] $classes  Menu item classes.
 * @param string   $endpoint Account endpoint key.
 * @return string[]
 */
function drbotax_account_menu_item_classes( $classes, $endpoint ) {
	if ( ! is_array( $classes ) ) {
		$classes = array();
	}

	if ( drbotax_is_current_account_menu_item( $endpoint ) && ! in_array( 'is-active', $classes, true ) ) {
		$classes[] = 'is-active';
	}

	return $classes;
}

/**
 * Shop link shown until a primary menu is assigned.
 */
function drbotax_primary_menu_fallback() {
	$shop_url = home_url( '/' );
	$about_url = function_exists( 'drbotax_get_about_page_url' ) ? drbotax_get_about_page_url() : home_url( '/about-us/' );

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop = wc_get_page_permalink( 'shop' );
		if ( is_string( $shop ) && '' !== $shop ) {
			$shop_url = $shop;
		}
	}

	echo '<ul id="primary-menu" class="primary-menu">';
	printf(
		'<li class="menu-item"><a href="%1$s">%2$s</a></li>',
		esc_url( $shop_url ),
		esc_html__( 'Shop', 'drbotax' )
	);
	printf(
		'<li class="menu-item"><a href="%1$s">%2$s</a></li>',
		esc_url( $about_url ),
		esc_html( function_exists( 'drbotax_about_page_title' ) ? drbotax_about_page_title() : 'درباره ما' )
	);
	echo '</ul>';
}
