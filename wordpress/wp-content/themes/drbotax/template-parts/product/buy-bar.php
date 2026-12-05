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
	<div class="product-purchase__price">
		<?php woocommerce_template_single_price(); ?>
	</div>
	<div class="product-purchase__cart">
		<?php woocommerce_template_single_add_to_cart(); ?>
	</div>
</div>
