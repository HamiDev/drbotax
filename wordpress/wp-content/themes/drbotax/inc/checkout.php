<?php
/**
 * Checkout order review.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_action( 'woocommerce_checkout_before_order_review_heading', 'drbotax_open_checkout_summary', PHP_INT_MAX );
add_action( 'woocommerce_checkout_after_order_review', 'drbotax_close_checkout_summary', 0 );
add_action( 'woocommerce_review_order_before_cart_contents', 'drbotax_enable_review_images' );
add_action( 'woocommerce_review_order_after_cart_contents', 'drbotax_disable_review_images' );

/**
 * Keep the order heading and WooCommerce's refreshable review in one panel.
 */
function drbotax_open_checkout_summary() {
	echo '<section class="checkout-summary" aria-labelledby="order_review_heading">';
}

/**
 * Close the order summary panel.
 */
function drbotax_close_checkout_summary() {
	echo '</section>';
}

/**
 * Add thumbnails while WooCommerce renders the order review line items.
 */
function drbotax_enable_review_images() {
	add_filter( 'woocommerce_cart_item_name', 'drbotax_review_product_image', 10, 2 );
}

/**
 * Stop decorating product names after the review line items render.
 */
function drbotax_disable_review_images() {
	remove_filter( 'woocommerce_cart_item_name', 'drbotax_review_product_image', 10 );
}

/**
 * Prepend a decorative thumbnail to the product name.
 *
 * @param string $name Product name markup.
 * @param array  $item Cart line item.
 * @return string
 */
function drbotax_review_product_image( $name, $item ) {
	$product = $item['data'] ?? null;
	if ( ! $product instanceof WC_Product ) {
		return $name;
	}

	$image = $product->get_image(
		'woocommerce_thumbnail',
		array(
			'class' => 'checkout-product-image',
			'alt'   => '',
		)
	);
	return $image . $name;
}
