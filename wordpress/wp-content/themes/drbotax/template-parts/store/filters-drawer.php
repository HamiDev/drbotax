<?php
/**
 * Mobile filter drawer shell.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;
?>
<div
	class="shop-filters-drawer"
	id="drbotax-shop-filters"
	hidden
	aria-hidden="true"
>
	<div class="shop-filters-drawer__overlay" data-shop-filters-close tabindex="-1"></div>
	<div
		class="shop-filters-drawer__panel"
		role="dialog"
		aria-modal="true"
		aria-labelledby="drbotax-shop-filters-title"
		tabindex="-1"
	>
		<header class="shop-filters-drawer__header">
			<h2 class="shop-filters-drawer__title" id="drbotax-shop-filters-title">
				<?php esc_html_e( 'Filters', 'drbotax' ); ?>
			</h2>
			<button
				type="button"
				class="shop-filters-drawer__close"
				data-shop-filters-close
				aria-label="<?php esc_attr_e( 'Close filters', 'drbotax' ); ?>"
			>
				<span class="icon-X" aria-hidden="true"></span>
			</button>
		</header>
		<div class="shop-filters-drawer__body">
			<?php
			get_template_part(
				'template-parts/store/filters',
				null,
				array(
					'context' => 'drawer',
				)
			);
			?>
		</div>
	</div>
</div>
