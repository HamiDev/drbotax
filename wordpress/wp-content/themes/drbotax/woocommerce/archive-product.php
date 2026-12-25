<?php
/**
 * Product archives: shop, categories, tags, and attributes.
 *
 * @package Drbotax
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

$drbotax_show_catalog_meta = is_product_category() || ( is_shop() && ! is_search() );
$drbotax_header_args       = $drbotax_show_catalog_meta ? array( 'product_count' => (int) wc_get_loop_prop( 'total', 0 ) ) : array();

get_header( 'shop' );
?>
<main id="main" class="site-main site-main--shop">
	<?php get_template_part( 'template-parts/store/shop-header', null, $drbotax_header_args ); ?>

	<div class="wrap shop">
		<?php if ( $drbotax_show_catalog_meta ) : ?>
			<?php
			$drbotax_category = is_product_category() ? get_queried_object() : null;
			get_template_part( 'template-parts/product/breadcrumbs', null, array( 'items' => drbotax_catalog_breadcrumb_items( $drbotax_category ) ) );
			?>
		<?php endif; ?>

		<?php if ( function_exists( 'woocommerce_output_all_notices' ) ) : ?>
			<div class="shop__notices">
				<?php woocommerce_output_all_notices(); ?>
			</div>
		<?php endif; ?>

		<div class="shop-layout">
			<div class="shop-layout__products">
				<?php get_template_part( 'template-parts/store/shop-intro' ); ?>

				<?php $drbotax_show_product_loop = woocommerce_product_loop(); ?>
				<?php if ( $drbotax_show_product_loop ) : ?>
					<?php get_template_part( 'template-parts/store/shop-toolbar' ); ?>
				<?php endif; ?>

				<?php if ( $drbotax_show_product_loop ) : ?>
					<?php
					woocommerce_product_loop_start();

					if ( wc_get_loop_prop( 'total' ) ) {
						while ( have_posts() ) {
							the_post();
							do_action( 'woocommerce_shop_loop' );
							wc_get_template_part( 'content', 'product' );
						}
					}

					woocommerce_product_loop_end();

					do_action( 'woocommerce_after_shop_loop' );
					?>
				<?php else : ?>
					<?php do_action( 'woocommerce_no_products_found' ); ?>
				<?php endif; ?>
			</div>

			<aside id="drbotax-shop-filter-sidebar" class="shop-layout__filters" aria-label="<?php esc_attr_e( 'Product filters', 'drbotax' ); ?>" tabindex="-1">
				<?php
				get_template_part(
					'template-parts/store/filters',
					null,
					array(
						'context' => 'aside',
					)
				);
				?>
			</aside>
		</div>

		<?php get_template_part( 'template-parts/store/category-guide' ); ?>
	</div>

	<?php get_template_part( 'template-parts/store/filters-drawer' ); ?>
</main>
<?php
get_footer( 'shop' );
