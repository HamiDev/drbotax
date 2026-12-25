<?php
/**
 * Compact product card for a discounted offer.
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
$drbotax_simple    = $drbotax_product->is_type( 'simple' ) && $drbotax_product->is_purchasable() && $drbotax_product->is_in_stock();
$drbotax_offer     = function_exists( 'drbotax_product_sale_offer' ) ? drbotax_product_sale_offer( $drbotax_product ) : array(
	'percent' => 0,
	'regular' => 0,
	'current' => (float) $drbotax_product->get_price(),
);
$drbotax_image_id  = $drbotax_product->get_image_id();
$drbotax_image     = '';

$drbotax_price_tags = wp_kses_allowed_html( 'post' ) + array( 'bdi' => array( 'dir' => true ) );

if ( $drbotax_simple ) {
	$drbotax_action_url   = $drbotax_product->add_to_cart_url();
	$drbotax_action_label = sprintf(
		/* translators: %s: product name. */
		__( 'Add %s to cart', 'drbotax' ),
		$drbotax_name
	);
} else {
	$drbotax_action_url   = $drbotax_permalink;
	$drbotax_action_label = sprintf(
		/* translators: %s: product name. */
		__( 'View %s', 'drbotax' ),
		$drbotax_name
	);
}

if ( $drbotax_image_id ) {
	$drbotax_image = wp_get_attachment_image(
		$drbotax_image_id,
		'woocommerce_thumbnail',
		false,
		array(
			'class'    => 'offer-card__image',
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
			'class'    => 'offer-card__image',
			'alt'      => $drbotax_name,
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
}
?>
<article <?php wc_product_class( 'offer-card', $drbotax_product ); ?>>
	<?php if ( ! empty( $drbotax_offer['percent'] ) ) : ?>
		<p class="offer-card__badge">
			<span class="screen-reader-text">
				<?php
				printf(
					/* translators: %s: discount percentage. */
					esc_html__( '%s percent off', 'drbotax' ),
					esc_html( (string) $drbotax_offer['percent'] )
				);
				?>
			</span>
			<span aria-hidden="true"><?php echo esc_html( (string) $drbotax_offer['percent'] ); ?>%</span>
		</p>
	<?php endif; ?>

	<a class="offer-card__media" href="<?php echo esc_url( $drbotax_permalink ); ?>">
		<?php echo $drbotax_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() / WC_Product::get_image(). ?>
	</a>

	<h3 class="offer-card__name">
		<a href="<?php echo esc_url( $drbotax_permalink ); ?>"><?php echo esc_html( $drbotax_name ); ?></a>
	</h3>

	<?php if ( ! empty( $drbotax_offer['regular'] ) && ! empty( $drbotax_offer['percent'] ) ) : ?>
		<p class="offer-card__was">
			<span class="screen-reader-text"><?php esc_html_e( 'Original price', 'drbotax' ); ?></span>
			<?php echo wp_kses( wc_price( $drbotax_offer['regular'] ), $drbotax_price_tags ); ?>
		</p>
	<?php endif; ?>

	<div class="offer-card__buy">
		<?php if ( (float) $drbotax_offer['current'] > 0 ) : ?>
			<p class="offer-card__now">
				<span class="screen-reader-text"><?php esc_html_e( 'Sale price', 'drbotax' ); ?></span>
				<?php echo wp_kses( wc_price( $drbotax_offer['current'] ), $drbotax_price_tags ); ?>
			</p>
		<?php endif; ?>
		<a
			class="offer-card__cart"
			href="<?php echo esc_url( $drbotax_action_url ); ?>"
			aria-label="<?php echo esc_attr( $drbotax_action_label ); ?>"
		>
			<span class="icon-Plus" aria-hidden="true"></span>
		</a>
	</div>
</article>
