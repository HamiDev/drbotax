<?php
/**
 * Product description band with accent header.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$drbotax_description = $product->get_description();

if ( ! is_string( $drbotax_description ) || '' === trim( $drbotax_description ) ) {
	return;
}
?>
<section class="product-description" aria-labelledby="product-description-title">
	<header class="product-description__header">
		<h2 id="product-description-title" class="product-description__title">
			<?php echo esc_html( $product->get_name() ); ?>
		</h2>
	</header>
	<div class="product-description__body">
		<?php echo wp_kses_post( wpautop( do_shortcode( $drbotax_description ) ) ); ?>
	</div>
</section>
