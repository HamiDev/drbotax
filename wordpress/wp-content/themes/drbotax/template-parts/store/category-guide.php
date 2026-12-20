<?php
/**
 * Longer category description under the product grid.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_guide = function_exists( 'drbotax_shop_category_guide' ) ? drbotax_shop_category_guide() : array();

if ( empty( $drbotax_guide['title'] ) || empty( $drbotax_guide['html'] ) ) {
	return;
}
?>
<section class="shop-guide" aria-labelledby="drbotax-shop-guide-title">
	<h2 class="shop-guide__title" id="drbotax-shop-guide-title"><?php echo esc_html( $drbotax_guide['title'] ); ?></h2>
	<div class="shop-guide__body">
		<?php echo wp_kses_post( wpautop( $drbotax_guide['html'] ) ); ?>
	</div>
</section>
