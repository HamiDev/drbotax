<?php
/**
 * Expandable category description under the product grid.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_guide = function_exists( 'drbotax_shop_category_guide' ) ? drbotax_shop_category_guide() : array();

if ( empty( $drbotax_guide['title'] ) || empty( $drbotax_guide['html'] ) ) {
	return;
}
?>
<section class="shop-guide" data-category-guide aria-labelledby="drbotax-shop-guide-title">
	<h2 class="shop-guide__title" id="drbotax-shop-guide-title"><?php echo esc_html( $drbotax_guide['title'] ); ?></h2>
	<div class="shop-guide__panel" id="drbotax-shop-guide-panel">
		<div class="shop-guide__body">
			<?php echo wp_kses_post( wpautop( $drbotax_guide['html'] ) ); ?>
		</div>
	</div>
	<button
		type="button"
		class="shop-guide__toggle"
		data-category-guide-toggle
		data-label-expand="<?php echo esc_attr__( 'Show full description', 'drbotax' ); ?>"
		data-label-collapse="<?php echo esc_attr__( 'Show less description', 'drbotax' ); ?>"
		aria-expanded="false"
		aria-controls="drbotax-shop-guide-panel"
		hidden
	>
		<span class="screen-reader-text" data-category-guide-label><?php esc_html_e( 'Show full description', 'drbotax' ); ?></span>
		<span class="icon-CaretDown shop-guide__arrow" aria-hidden="true"></span>
	</button>
</section>
