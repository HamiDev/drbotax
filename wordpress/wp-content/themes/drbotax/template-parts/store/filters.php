<?php
/**
 * Product filter panel (aside or drawer body).
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_args      = isset( $args ) && is_array( $args ) ? $args : array();
$drbotax_context   = isset( $drbotax_args['context'] ) ? (string) $drbotax_args['context'] : 'aside';
$drbotax_id_suffix = 'aside' === $drbotax_context ? 'aside' : 'drawer';

$drbotax_categories   = function_exists( 'drbotax_shop_filter_categories' ) ? drbotax_shop_filter_categories() : array();
$drbotax_attributes   = function_exists( 'drbotax_shop_filter_attributes' ) ? drbotax_shop_filter_attributes() : array();
$drbotax_price        = function_exists( 'drbotax_shop_price_range' ) ? drbotax_shop_price_range() : array();
$drbotax_active       = function_exists( 'drbotax_shop_active_filters' ) ? drbotax_shop_active_filters() : array();
$drbotax_clear_url    = function_exists( 'drbotax_shop_clear_filters_url' ) ? drbotax_shop_clear_filters_url() : '';
$drbotax_current      = get_queried_object();
$drbotax_show_price   = isset( $drbotax_price['max'] ) && (float) $drbotax_price['max'] > 0;
$drbotax_price_action = $drbotax_clear_url ? remove_query_arg( array( 'orderby', 's', 'min_price', 'max_price', 'paged' ), $drbotax_clear_url ) : '';
$drbotax_price_min    = isset( $drbotax_price['min'] ) ? (float) $drbotax_price['min'] : 0;
$drbotax_price_max    = isset( $drbotax_price['max'] ) ? (float) $drbotax_price['max'] : 0;
$drbotax_price_step   = isset( $drbotax_price['step'] ) ? (float) $drbotax_price['step'] : 10;
$drbotax_current_min  = isset( $drbotax_price['current_min'] ) ? (float) $drbotax_price['current_min'] : $drbotax_price_min;
$drbotax_current_max  = isset( $drbotax_price['current_max'] ) ? (float) $drbotax_price['current_max'] : $drbotax_price_max;

if ( $drbotax_show_price && $drbotax_price_max <= $drbotax_price_min ) {
	$drbotax_price_max = $drbotax_price_min + $drbotax_price_step;
}
?>
<div class="shop-filters shop-filters--<?php echo esc_attr( $drbotax_context ); ?>">
	<?php if ( ! empty( $drbotax_active ) ) : ?>
		<div class="shop-filters__active shop-filters__panel">
			<ul class="shop-filters__chips">
				<?php foreach ( $drbotax_active as $drbotax_chip ) : ?>
					<li>
						<a class="shop-filters__chip" href="<?php echo esc_url( $drbotax_chip['url'] ); ?>">
							<span><?php echo esc_html( $drbotax_chip['label'] ); ?></span>
							<span class="icon-X" aria-hidden="true"></span>
							<span class="screen-reader-text"><?php esc_html_e( 'Remove filter', 'drbotax' ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $drbotax_clear_url ) : ?>
				<a class="shop-filters__clear button button--quiet" href="<?php echo esc_url( $drbotax_clear_url ); ?>">
					<?php esc_html_e( 'Clear all', 'drbotax' ); ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $drbotax_categories ) ) : ?>
		<section class="shop-filters__group shop-filters__panel" aria-labelledby="drbotax-filter-cats-<?php echo esc_attr( $drbotax_id_suffix ); ?>">
			<h3 class="shop-filters__heading" id="drbotax-filter-cats-<?php echo esc_attr( $drbotax_id_suffix ); ?>">
				<?php esc_html_e( 'Product categories', 'drbotax' ); ?>
			</h3>
			<?php
			get_template_part(
				'template-parts/store/filter-categories',
				null,
				array(
					'nodes'   => $drbotax_categories,
					'current' => $drbotax_current,
				)
			);
			?>
		</section>
	<?php endif; ?>

	<?php foreach ( $drbotax_attributes as $drbotax_group ) : ?>
		<section class="shop-filters__group shop-filters__panel" aria-labelledby="drbotax-filter-<?php echo esc_attr( $drbotax_group['slug'] . '-' . $drbotax_id_suffix ); ?>">
			<h3 class="shop-filters__heading" id="drbotax-filter-<?php echo esc_attr( $drbotax_group['slug'] . '-' . $drbotax_id_suffix ); ?>">
				<?php echo esc_html( $drbotax_group['label'] ); ?>
			</h3>
			<ul class="shop-filters__list">
				<?php foreach ( $drbotax_group['terms'] as $drbotax_term ) : ?>
					<?php
					$drbotax_link = drbotax_shop_attribute_filter_link( $drbotax_group['taxonomy'], $drbotax_term, 'or' );
					?>
					<li>
						<a
							class="shop-filters__option<?php echo $drbotax_link['active'] ? ' is-active' : ''; ?>"
							href="<?php echo esc_url( $drbotax_link['url'] ); ?>"
							rel="nofollow"
							<?php echo $drbotax_link['active'] ? ' aria-current="true"' : ''; ?>
						>
							<span class="shop-filters__check" aria-hidden="true"></span>
							<span class="shop-filters__option-label"><?php echo esc_html( $drbotax_term->name ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endforeach; ?>

	<?php if ( $drbotax_show_price ) : ?>
		<section class="shop-filters__group shop-filters__panel" aria-labelledby="drbotax-filter-price-<?php echo esc_attr( $drbotax_id_suffix ); ?>">
			<h3 class="shop-filters__heading" id="drbotax-filter-price-<?php echo esc_attr( $drbotax_id_suffix ); ?>">
				<?php esc_html_e( 'Filter by price', 'drbotax' ); ?>
			</h3>
			<form
				class="shop-filters__price"
				method="get"
				action="<?php echo esc_url( $drbotax_price_action ); ?>"
				data-price-filter
				data-currency="<?php echo esc_attr( get_woocommerce_currency_symbol() ); ?>"
			>
				<div
					class="shop-filters__range"
					style="<?php echo esc_attr( '--range-min: 0%; --range-max: 100%;' ); ?>"
				>
					<div class="shop-filters__range-track" aria-hidden="true">
						<span class="shop-filters__range-fill"></span>
					</div>
					<label class="shop-filters__range-control">
						<span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'drbotax' ); ?></span>
						<input
							type="range"
							class="shop-filters__range-input shop-filters__range-input--min"
							min="<?php echo esc_attr( (string) $drbotax_price_min ); ?>"
							max="<?php echo esc_attr( (string) $drbotax_price_max ); ?>"
							step="<?php echo esc_attr( (string) $drbotax_price_step ); ?>"
							value="<?php echo esc_attr( (string) $drbotax_current_min ); ?>"
							data-price-min-range
						>
					</label>
					<label class="shop-filters__range-control">
						<span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'drbotax' ); ?></span>
						<input
							type="range"
							class="shop-filters__range-input shop-filters__range-input--max"
							min="<?php echo esc_attr( (string) $drbotax_price_min ); ?>"
							max="<?php echo esc_attr( (string) $drbotax_price_max ); ?>"
							step="<?php echo esc_attr( (string) $drbotax_price_step ); ?>"
							value="<?php echo esc_attr( (string) $drbotax_current_max ); ?>"
							data-price-max-range
						>
					</label>
				</div>
				<p
					class="shop-filters__range-label"
					data-price-label
					data-template="<?php echo esc_attr__( 'Price: %1$s – %2$s', 'drbotax' ); ?>"
				>
					<?php
					printf(
						/* translators: 1: min price, 2: max price. */
						esc_html__( 'Price: %1$s – %2$s', 'drbotax' ),
						esc_html( (string) $drbotax_current_min ),
						esc_html( (string) $drbotax_current_max )
					);
					?>
				</p>
				<input type="hidden" name="min_price" value="<?php echo esc_attr( (string) $drbotax_current_min ); ?>" data-price-min>
				<input type="hidden" name="max_price" value="<?php echo esc_attr( (string) $drbotax_current_max ); ?>" data-price-max>
				<?php
				if ( function_exists( 'wc_query_string_form_fields' ) ) {
					wc_query_string_form_fields( null, array( 'min_price', 'max_price', 'submit', 'paged', 'product-page' ), '', true );
				}
				?>
				<button type="submit" class="button shop-filters__price-submit">
					<?php esc_html_e( 'Filter', 'drbotax' ); ?>
				</button>
			</form>
		</section>
	<?php endif; ?>

	<?php if ( empty( $drbotax_categories ) && empty( $drbotax_attributes ) && ! $drbotax_show_price ) : ?>
		<p class="shop-filters__empty shop-filters__panel"><?php esc_html_e( 'No filters are available yet.', 'drbotax' ); ?></p>
	<?php endif; ?>
</div>
