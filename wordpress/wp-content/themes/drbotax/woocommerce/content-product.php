<?php
/**
 * Product in the catalog loop.
 *
 * @package Drbotax
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
?>
<li>
	<?php
	get_template_part(
		'template-parts/product/card',
		null,
		array(
			'product' => $product,
		)
	);
	?>
</li>
