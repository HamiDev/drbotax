<?php
/**
 * Visible catalog and product breadcrumb trail.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_crumbs = $args['items'] ?? drbotax_product_breadcrumb_items();

if ( empty( $drbotax_crumbs ) ) {
	return;
}

$drbotax_count        = count( $drbotax_crumbs );
$drbotax_mark_current = ! isset( $args['mark_last_current'] ) || (bool) $args['mark_last_current'];
?>
<nav class="product-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'drbotax' ); ?>">
	<ol class="product-breadcrumbs__list">
		<?php foreach ( $drbotax_crumbs as $drbotax_index => $drbotax_crumb ) : ?>
			<?php
			$drbotax_name = isset( $drbotax_crumb['name'] ) ? (string) $drbotax_crumb['name'] : '';
			$drbotax_url  = isset( $drbotax_crumb['url'] ) ? (string) $drbotax_crumb['url'] : '';
			$drbotax_last = $drbotax_mark_current && ( $drbotax_index === $drbotax_count - 1 );

			if ( '' === $drbotax_name ) {
				continue;
			}
			?>
			<li class="product-breadcrumbs__item">
				<?php if ( ! $drbotax_last && '' !== $drbotax_url ) : ?>
					<a class="product-breadcrumbs__link" href="<?php echo esc_url( $drbotax_url ); ?>">
						<?php echo esc_html( $drbotax_name ); ?>
					</a>
				<?php else : ?>
					<span class="product-breadcrumbs__current"<?php echo $drbotax_last ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $drbotax_name ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $drbotax_index < $drbotax_count - 1 ) : ?>
					<span class="product-breadcrumbs__separator icon-CaretDown-1" aria-hidden="true"></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
