<?php
/**
 * Sticky shop navigation and product search.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_arrow = is_rtl() ? 'icon-ArrowRight' : 'icon-ArrowLeft';
?>
<header class="shop-header">
	<div class="wrap shop-header__row">
		<a class="shop-header__control" href="<?php echo esc_url( drbotax_shop_header_back_url() ); ?>" aria-label="<?php esc_attr_e( 'Back', 'drbotax' ); ?>">
			<span class="<?php echo esc_attr( $drbotax_arrow ); ?>" aria-hidden="true"></span>
		</a>
		<?php if ( ! empty( $args['show_logo'] ) ) : ?>
			<div class="shop-header__brand">
				<?php get_template_part( 'template-parts/header/logo' ); ?>
			</div>
		<?php else : ?>
			<h1 class="shop-header__title">
				<span class="shop-header__title-name"><?php echo esc_html( drbotax_shop_header_title() ); ?></span>
				<?php if ( isset( $args['product_count'] ) ) : ?>
					<bdi class="shop-header__count">(<?php echo esc_html( sprintf( _n( '%s item', '%s items', $args['product_count'], 'drbotax' ), number_format_i18n( $args['product_count'] ) ) ); ?>)</bdi>
				<?php endif; ?>
			</h1>
		<?php endif; ?>
		<details class="shop-header__search">
			<summary class="shop-header__control">
				<span class="icon-MagnifyingGlass" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Search products', 'drbotax' ); ?></span>
			</summary>
			<?php drbotax_shop_header_search_form(); ?>
		</details>
	</div>
</header>
