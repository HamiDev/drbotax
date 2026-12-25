<?php
/**
 * Cart block presentation.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'render_block_woocommerce/empty-cart-block', 'drbotax_render_empty_cart_block' );
add_filter( 'render_block_woocommerce/product-new', 'drbotax_hide_empty_cart_product_block' );
add_filter( 'render_block_woocommerce/product-collection', 'drbotax_hide_empty_cart_product_block' );
add_filter( 'render_block_core/spacer', 'drbotax_hide_empty_cart_spacer' );
add_filter( 'render_block_core/heading', 'drbotax_hide_empty_cart_new_heading' );
add_filter( 'gettext_woocommerce', 'drbotax_translate_empty_cart_heading', 20, 2 );

/**
 * Translate the Cart block empty heading when WooCommerce leaves it in English.
 *
 * Persian WooCommerce replaces the official language pack with one that omits
 * “Your cart is empty”, so the block pattern would otherwise stay untranslated.
 *
 * @param string $translation Translated text.
 * @param string $text        Original text.
 * @return string
 */
function drbotax_translate_empty_cart_heading( $translation, $text ) {
	if ( $translation !== $text || 'Your cart is empty' !== $text ) {
		return $translation;
	}

	return __( 'Your cart is empty', 'drbotax' );
}

/**
 * Theme empty-cart illustration and newest-product shelf.
 *
 * The Cart block replaces woocommerce/cart/cart-empty.php, so the classic
 * empty-cart template never renders on the block cart page.
 *
 * @param string $content Rendered empty-cart block.
 * @return string
 */
function drbotax_render_empty_cart_block( $content ) {
	$content = drbotax_prepend_empty_cart_image( $content );

	return drbotax_append_empty_cart_fresh_shelf( $content );
}

/**
 * Place the theme illustration inside the Cart block empty state.
 *
 * @param string $content Rendered empty-cart block.
 * @return string
 */
function drbotax_prepend_empty_cart_image( $content ) {
	if ( ! is_string( $content ) || false !== strpos( $content, 'empty-cart__image' ) ) {
		return $content;
	}

	ob_start();
	get_template_part( 'template-parts/cart/empty-image' );
	$image = (string) ob_get_clean();

	if ( '' === trim( $image ) ) {
		return $content;
	}

	$marker = 'wp-block-woocommerce-empty-cart-block';
	$pos    = strpos( $content, $marker );

	if ( false === $pos ) {
		return $image . $content;
	}

	$close = strpos( $content, '>', $pos );

	if ( false === $close ) {
		return $image . $content;
	}

	return substr( $content, 0, $close + 1 ) . $image . substr( $content, $close + 1 );
}

/**
 * Replace the default new-products grid with the homepage fresh shelf.
 *
 * @param string $content Rendered empty-cart block.
 * @return string
 */
function drbotax_append_empty_cart_fresh_shelf( $content ) {
	if ( ! is_string( $content ) || false !== strpos( $content, 'fresh-shelf' ) ) {
		return $content;
	}

	$shelf = drbotax_empty_cart_fresh_shelf_html();

	if ( '' === trim( $shelf ) ) {
		return $content;
	}

	$close = strrpos( $content, '</div>' );

	if ( false === $close ) {
		return $content . $shelf;
	}

	return substr( $content, 0, $close ) . $shelf . substr( $content, $close );
}

/**
 * Newest-product shelf markup for the empty cart.
 *
 * The cart page already wraps content, so the shelf skips its own wrap.
 *
 * @return string
 */
function drbotax_empty_cart_fresh_shelf_html() {
	ob_start();
	get_template_part(
		'template-parts/home/fresh',
		null,
		array(
			'wrap' => false,
		)
	);

	return (string) ob_get_clean();
}

/**
 * Drop WooCommerce product grids from the empty cart.
 *
 * @param string $content Rendered block.
 * @return string
 */
function drbotax_hide_empty_cart_product_block( $content ) {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return '';
	}

	return $content;
}

/**
 * Drop the empty-cart spacer that sat above the default product grid.
 *
 * @param string $content Rendered block.
 * @return string
 */
function drbotax_hide_empty_cart_spacer( $content ) {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return '';
	}

	return $content;
}

/**
 * Drop the default “New in store” heading; the fresh shelf owns that title.
 *
 * @param string $content Rendered block.
 * @return string
 */
function drbotax_hide_empty_cart_new_heading( $content ) {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return $content;
	}

	if ( is_string( $content ) && false !== strpos( $content, 'wc-block-cart__empty-cart__title' ) ) {
		return $content;
	}

	return '';
}
