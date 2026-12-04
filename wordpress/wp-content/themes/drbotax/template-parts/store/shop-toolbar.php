<?php
/**
 * Catalog toolbar: result count, filter toggle, and ordering.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_active = function_exists( 'drbotax_shop_active_filters' ) ? drbotax_shop_active_filters() : array();
?>
<div class="shop-toolbar">
	<div class="shop-toolbar__meta">
		<?php woocommerce_result_count(); ?>
		<button
			type="button"
			class="shop-toolbar__filters-toggle button button--quiet"
			data-shop-filters-open
			aria-controls="drbotax-shop-filters"
			aria-expanded="false"
		>
			<span class="icon-FunnelSimple" aria-hidden="true"></span>
			<span><?php esc_html_e( 'Filters', 'drbotax' ); ?></span>
			<?php if ( ! empty( $drbotax_active ) ) : ?>
				<span class="shop-toolbar__filters-count"><?php echo esc_html( (string) count( $drbotax_active ) ); ?></span>
			<?php endif; ?>
		</button>
	</div>
	<div class="shop-toolbar__ordering">
		<?php woocommerce_catalog_ordering(); ?>
	</div>
</div>
