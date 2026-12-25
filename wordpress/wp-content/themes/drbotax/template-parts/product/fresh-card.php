<?php
/**
 * Compact product card for a newly added product.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_args    = isset( $args ) && is_array( $args ) ? $args : array();
$drbotax_product = isset( $drbotax_args['product'] ) ? $drbotax_args['product'] : null;

if ( ! class_exists( 'WC_Product' ) || ! $drbotax_product instanceof WC_Product ) {
	return;
}

$drbotax_permalink = $drbotax_product->get_permalink();
$drbotax_name      = $drbotax_product->get_name();
$drbotax_brand     = function_exists( 'drbotax_product_brand_name' ) ? drbotax_product_brand_name( $drbotax_product ) : '';
$drbotax_simple    = $drbotax_product->is_type( 'simple' ) && $drbotax_product->is_purchasable() && $drbotax_product->is_in_stock();
$drbotax_amount    = (float) $drbotax_product->get_price();

if ( '' === $drbotax_brand && function_exists( 'drbotax_product_primary_category' ) ) {
	$drbotax_category = drbotax_product_primary_category( $drbotax_product->get_id() );

	if ( $drbotax_category instanceof WP_Term ) {
		$drbotax_brand = $drbotax_category->name;
	}
}

$drbotax_image_id = $drbotax_product->get_image_id();
$drbotax_image    = '';

if ( $drbotax_simple ) {
	$drbotax_action_url   = $drbotax_product->add_to_cart_url();
	$drbotax_action_label = sprintf(
		/* translators: %s: product name. */
		__( 'Add %s to cart', 'drbotax' ),
		$drbotax_name
	);
	$drbotax_action_text  = __( 'Add +', 'drbotax' );
} else {
	$drbotax_action_url   = $drbotax_permalink;
	$drbotax_action_label = sprintf(
		/* translators: %s: product name. */
		__( 'View %s', 'drbotax' ),
		$drbotax_name
	);
	$drbotax_action_text  = __( 'View', 'drbotax' );
}

if ( $drbotax_image_id ) {
	$drbotax_image = wp_get_attachment_image(
		$drbotax_image_id,
		'woocommerce_thumbnail',
		false,
		array(
			'class'    => 'fresh-card__image',
			'alt'      => $drbotax_name,
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
}

if ( ! is_string( $drbotax_image ) || '' === $drbotax_image ) {
	$drbotax_image = $drbotax_product->get_image(
		'woocommerce_thumbnail',
		array(
			'class'    => 'fresh-card__image',
			'alt'      => $drbotax_name,
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
}
?>
<article <?php wc_product_class( 'fresh-card', $drbotax_product ); ?>>
	<div class="fresh-card__top">
		<p class="fresh-card__badge"><?php esc_html_e( 'New', 'drbotax' ); ?></p>
		<?php if ( '' !== $drbotax_brand ) : ?>
			<p class="fresh-card__brand"><?php echo esc_html( $drbotax_brand ); ?></p>
		<?php endif; ?>
	</div>

	<a class="fresh-card__media" href="<?php echo esc_url( $drbotax_permalink ); ?>">
		<?php echo $drbotax_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() / WC_Product::get_image(). ?>
	</a>

	<h3 class="fresh-card__name">
		<a href="<?php echo esc_url( $drbotax_permalink ); ?>"><?php echo esc_html( $drbotax_name ); ?></a>
	</h3>

	<div class="fresh-card__buy">
		<?php if ( $drbotax_amount > 0 ) : ?>
			<?php
			$drbotax_price_tags = wp_kses_allowed_html( 'post' ) + array( 'bdi' => array( 'dir' => true ) );
			?>
			<p class="fresh-card__price"><?php echo wp_kses( wc_price( $drbotax_amount ), $drbotax_price_tags ); ?></p>
		<?php endif; ?>
		<a
			class="fresh-card__cart"
			href="<?php echo esc_url( $drbotax_action_url ); ?>"
			aria-label="<?php echo esc_attr( $drbotax_action_label ); ?>"
		>
			<?php echo esc_html( $drbotax_action_text ); ?>
		</a>
	</div>
</article>
