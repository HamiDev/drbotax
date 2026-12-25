<?php
/**
 * Front-end styles.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'drbotax_enqueue_assets', 20 );
add_action( 'wp_head', 'drbotax_preload_fonts', 2 );

/**
 * Enqueue the compiled stylesheet after WooCommerce when it is present.
 */
function drbotax_enqueue_assets() {
	$path      = get_template_directory() . '/assets/css/main.css';
	$icons_path = get_template_directory() . '/assets/icons/style.css';
	$deps      = array();

	if ( wp_style_is( 'woocommerce-general', 'registered' ) ) {
		$deps[] = 'woocommerce-general';
	}

	wp_enqueue_style(
		'drbotax-icons',
		get_template_directory_uri() . '/assets/icons/style.css',
		array(),
		file_exists( $icons_path ) ? (string) filemtime( $icons_path ) : '0.1.0'
	);

	$deps[] = 'drbotax-icons';

	wp_enqueue_style(
		'drbotax-main',
		get_template_directory_uri() . '/assets/css/main.css',
		$deps,
		file_exists( $path ) ? (string) filemtime( $path ) : '0.1.0'
	);

	drbotax_enqueue_login_background();
	drbotax_enqueue_banner_scripts();
	drbotax_enqueue_testimonial_scripts();
	drbotax_enqueue_strip_banner_scripts();
	drbotax_enqueue_shop_scripts();
	drbotax_enqueue_product_scripts();
	drbotax_enqueue_empty_cart_scripts();
	drbotax_enqueue_post_scripts();

	$header_script = get_template_directory() . '/assets/js/header.js';
	$mega_script   = get_template_directory() . '/assets/js/mega-menu.js';

	wp_enqueue_script(
		'drbotax-header',
		get_template_directory_uri() . '/assets/js/header.js',
		array(),
		file_exists( $header_script ) ? (string) filemtime( $header_script ) : '0.1.0',
		true
	);

	wp_enqueue_script(
		'drbotax-mega-menu',
		get_template_directory_uri() . '/assets/js/mega-menu.js',
		array(),
		file_exists( $mega_script ) ? (string) filemtime( $mega_script ) : '0.1.0',
		true
	);
}

/**
 * Homepage offer countdown and banner slideshow. Loaded only on the front page.
 */
function drbotax_enqueue_banner_scripts() {
	if ( ! is_front_page() ) {
		return;
	}

	$offer_path = get_template_directory() . '/assets/js/today-offer.js';

	wp_enqueue_script(
		'drbotax-today-offer',
		get_template_directory_uri() . '/assets/js/today-offer.js',
		array(),
		file_exists( $offer_path ) ? (string) filemtime( $offer_path ) : '0.1.0',
		true
	);

	$slides        = function_exists( 'drbotax_get_banner_slides' ) ? drbotax_get_banner_slides() : array();
	$sale_products = function_exists( 'drbotax_get_sale_products' ) ? drbotax_get_sale_products() : array();
	$banner_slider = count( $slides ) > 1;
	$offer_slider  = count( $sale_products ) > 1;

	if ( $banner_slider || $offer_slider ) {
		drbotax_enqueue_keen_slider();
	}

	if ( $banner_slider ) {
		$banner_path = get_template_directory() . '/assets/js/banner.js';

		wp_enqueue_script(
			'drbotax-banner',
			get_template_directory_uri() . '/assets/js/banner.js',
			array( 'drbotax-keen-slider' ),
			file_exists( $banner_path ) ? (string) filemtime( $banner_path ) : '0.1.0',
			true
		);
	}

	if ( $offer_slider ) {
		$offer_path = get_template_directory() . '/assets/js/amazing-offer.js';

		wp_enqueue_script(
			'drbotax-amazing-offer',
			get_template_directory_uri() . '/assets/js/amazing-offer.js',
			array( 'drbotax-keen-slider' ),
			file_exists( $offer_path ) ? (string) filemtime( $offer_path ) : '0.1.0',
			true
		);
	}

	drbotax_enqueue_fresh_shelf_scripts();
}

/**
 * Keen Slider vendor, shared by homepage and empty-cart slideshows.
 */
function drbotax_enqueue_keen_slider() {
	if ( wp_script_is( 'drbotax-keen-slider', 'enqueued' ) ) {
		return;
	}

	$keen_path = get_template_directory() . '/assets/js/vendor/keen-slider.min.js';

	wp_enqueue_script(
		'drbotax-keen-slider',
		get_template_directory_uri() . '/assets/js/vendor/keen-slider.min.js',
		array(),
		file_exists( $keen_path ) ? (string) filemtime( $keen_path ) : '0.1.0',
		true
	);
}

/**
 * Newest-products slideshow. Loaded on the front page and the empty cart.
 */
function drbotax_enqueue_fresh_shelf_scripts() {
	$fresh_products = function_exists( 'drbotax_get_fresh_products' ) ? drbotax_get_fresh_products() : array();

	if ( count( $fresh_products ) < 2 ) {
		return;
	}

	drbotax_enqueue_keen_slider();

	$fresh_path = get_template_directory() . '/assets/js/fresh-shelf.js';

	wp_enqueue_script(
		'drbotax-fresh-shelf',
		get_template_directory_uri() . '/assets/js/fresh-shelf.js',
		array( 'drbotax-keen-slider' ),
		file_exists( $fresh_path ) ? (string) filemtime( $fresh_path ) : '0.1.0',
		true
	);
}

/**
 * Fresh-shelf slideshow on the cart page, including the empty state.
 */
function drbotax_enqueue_empty_cart_scripts() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}

	drbotax_enqueue_fresh_shelf_scripts();

	$empty_path = get_template_directory() . '/assets/js/cart-empty.js';

	wp_enqueue_script(
		'drbotax-cart-empty',
		get_template_directory_uri() . '/assets/js/cart-empty.js',
		array(),
		file_exists( $empty_path ) ? (string) filemtime( $empty_path ) : '0.1.0',
		true
	);
}

/**
 * Testimonials slideshow. Loaded only on the front page when two or more quotes exist.
 */
function drbotax_enqueue_testimonial_scripts() {
	if ( ! is_front_page() ) {
		return;
	}

	$items = function_exists( 'drbotax_get_testimonials' ) ? drbotax_get_testimonials() : array();

	if ( count( $items ) < 2 ) {
		return;
	}

	$path = get_template_directory() . '/assets/js/testimonials.js';

	wp_enqueue_script(
		'drbotax-testimonials',
		get_template_directory_uri() . '/assets/js/testimonials.js',
		array(),
		file_exists( $path ) ? (string) filemtime( $path ) : '0.1.0',
		true
	);
}

/**
 * Strip banner rotation. Loaded only when more than one banner is visible.
 */
function drbotax_enqueue_strip_banner_scripts() {
	if ( ! function_exists( 'drbotax_should_show_strip_banners' ) || ! drbotax_should_show_strip_banners() ) {
		return;
	}

	if ( count( drbotax_get_strip_banners() ) < 2 ) {
		return;
	}

	$path = get_template_directory() . '/assets/js/strip-banners.js';

	wp_enqueue_script(
		'drbotax-strip-banners',
		get_template_directory_uri() . '/assets/js/strip-banners.js',
		array(),
		file_exists( $path ) ? (string) filemtime( $path ) : '0.1.0',
		true
	);
}

/**
 * Interactive assets for the single product page.
 */
function drbotax_enqueue_product_scripts() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	$qty_path     = get_template_directory() . '/assets/js/product-quantity.js';
	$thumbs_path  = get_template_directory() . '/assets/js/product-gallery-thumbs.js';
	$buy_bar_path = get_template_directory() . '/assets/js/product-buy-bar.js';

	wp_enqueue_script(
		'drbotax-product-buy-bar',
		get_template_directory_uri() . '/assets/js/product-buy-bar.js',
		array( 'jquery' ),
		(string) filemtime( $buy_bar_path ),
		true
	);

	wp_enqueue_script(
		'drbotax-product-quantity',
		get_template_directory_uri() . '/assets/js/product-quantity.js',
		array(),
		file_exists( $qty_path ) ? (string) filemtime( $qty_path ) : '0.1.0',
		true
	);

	wp_enqueue_script(
		'drbotax-product-gallery-thumbs',
		get_template_directory_uri() . '/assets/js/product-gallery-thumbs.js',
		array( 'jquery' ),
		file_exists( $thumbs_path ) ? (string) filemtime( $thumbs_path ) : '0.1.0',
		true
	);

	wp_localize_script(
		'drbotax-product-gallery-thumbs',
		'drbotaxProductGallery',
		array(
			'prev' => __( 'Previous thumbnails', 'drbotax' ),
			'next' => __( 'Next thumbnails', 'drbotax' ),
		)
	);
}

/**
 * Filter drawer controls on shop and product taxonomy archives.
 */
function drbotax_enqueue_shop_scripts() {
	if ( ! function_exists( 'drbotax_is_shop_catalog' ) || ! drbotax_is_shop_catalog() ) {
		return;
	}

	$drawer_path   = get_template_directory() . '/assets/js/filter-drawer.js';
	$price_path    = get_template_directory() . '/assets/js/price-filter.js';
	$category_path = get_template_directory() . '/assets/js/category-filter.js';
	$guide_path    = get_template_directory() . '/assets/js/category-guide.js';

	wp_enqueue_script(
		'drbotax-filter-drawer',
		get_template_directory_uri() . '/assets/js/filter-drawer.js',
		array(),
		file_exists( $drawer_path ) ? (string) filemtime( $drawer_path ) : '0.1.0',
		true
	);

	wp_enqueue_script(
		'drbotax-price-filter',
		get_template_directory_uri() . '/assets/js/price-filter.js',
		array(),
		file_exists( $price_path ) ? (string) filemtime( $price_path ) : '0.1.0',
		true
	);

	wp_enqueue_script(
		'drbotax-category-filter',
		get_template_directory_uri() . '/assets/js/category-filter.js',
		array(),
		file_exists( $category_path ) ? (string) filemtime( $category_path ) : '0.1.0',
		true
	);

	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		wp_enqueue_script(
			'drbotax-category-guide',
			get_template_directory_uri() . '/assets/js/category-guide.js',
			array(),
			file_exists( $guide_path ) ? (string) filemtime( $guide_path ) : '0.1.0',
			true
		);
	}
}

/**
 * Full-page login background for the logged-out account view.
 */
function drbotax_enqueue_login_background() {
	if ( ! drbotax_is_account_login() ) {
		return;
	}

	if ( ! wp_style_is( 'drbotax-main', 'enqueued' ) ) {
		return;
	}

	$url = esc_url_raw( drbotax_login_image_url() );
	if ( '' === $url ) {
		return;
	}

	wp_add_inline_style(
		'drbotax-main',
		'body.drbotax-account-login{--login-bg-image:url("' . esc_url( $url ) . '")}'
	);
}

/**
 * Share control on single journal articles.
 */
function drbotax_enqueue_post_scripts() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$path = get_template_directory() . '/assets/js/post-share.js';

	wp_enqueue_script(
		'drbotax-post-share',
		get_template_directory_uri() . '/assets/js/post-share.js',
		array(),
		file_exists( $path ) ? (string) filemtime( $path ) : '0.1.0',
		true
	);

	wp_localize_script(
		'drbotax-post-share',
		'drbotaxPostShare',
		array(
			'share'  => __( 'Share article', 'drbotax' ),
			'copied' => __( 'Link copied', 'drbotax' ),
			'failed' => __( 'Could not share this article', 'drbotax' ),
		)
	);
}

/**
 * Preload Arad Farsi Digits, the variable face used for all text.
 */
function drbotax_preload_fonts() {
	$files = array(
		'/assets/fonts/arad/AradFDVF.woff2',
	);

	foreach ( $files as $file ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . $file )
		);
	}
}
