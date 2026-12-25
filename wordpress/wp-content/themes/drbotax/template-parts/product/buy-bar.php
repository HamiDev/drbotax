<?php
/**
 * Price and add-to-cart controls (sticky on desktop, fixed on mobile).
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}
?>
<div class="product-purchase product-buy-bar">
	<?php
	$price_in_form = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	if ( $price_in_form ) {
		add_action( 'woocommerce_before_add_to_cart_quantity', 'drbotax_product_buy_bar_price' );
	} else {
		drbotax_product_buy_bar_price();
	}
	?>
	<div class="product-purchase__cart">
		<?php woocommerce_template_single_add_to_cart(); ?>
	</div>
	<?php
	if ( $price_in_form ) {
		remove_action( 'woocommerce_before_add_to_cart_quantity', 'drbotax_product_buy_bar_price' );
	}
	?>
</div>
