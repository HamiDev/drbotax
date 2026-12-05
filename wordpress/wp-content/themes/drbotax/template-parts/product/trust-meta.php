<?php
/**
 * Brand and authenticity lines on the product summary.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$drbotax_brands = array();

if ( taxonomy_exists( 'product_brand' ) ) {
	$drbotax_terms = get_the_terms( $product->get_id(), 'product_brand' );

	if ( is_array( $drbotax_terms ) && ! is_wp_error( $drbotax_terms ) ) {
		foreach ( $drbotax_terms as $drbotax_term ) {
			if ( $drbotax_term instanceof WP_Term ) {
				$drbotax_brands[] = $drbotax_term;
			}
		}
	}
}
?>
<ul class="product-trust">
	<?php if ( ! empty( $drbotax_brands ) ) : ?>
		<li class="product-trust__item">
			<span class="icon-Storefront product-trust__icon" aria-hidden="true"></span>
			<span class="product-trust__label"><?php esc_html_e( 'Brand', 'drbotax' ); ?></span>
			<span class="product-trust__value">
				<?php
				$drbotax_brand_links = array();

				foreach ( $drbotax_brands as $drbotax_brand ) {
					$drbotax_link = get_term_link( $drbotax_brand );

					if ( is_wp_error( $drbotax_link ) ) {
						$drbotax_brand_links[] = esc_html( $drbotax_brand->name );
						continue;
					}

					$drbotax_brand_links[] = sprintf(
						'<a href="%1$s">%2$s</a>',
						esc_url( $drbotax_link ),
						esc_html( $drbotax_brand->name )
					);
				}

				echo wp_kses_post( implode( ', ', $drbotax_brand_links ) );
				?>
			</span>
		</li>
	<?php endif; ?>
	<li class="product-trust__item product-trust__item--guarantee">
		<span class="icon-SealCheck product-trust__icon" aria-hidden="true"></span>
		<span class="product-trust__value">
			<?php esc_html_e( 'Product authenticity guarantee', 'drbotax' ); ?>
		</span>
	</li>
</ul>
