<?php
/**
 * One product in a grid.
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

if ( $drbotax_simple ) {
	$drbotax_action_url   = $drbotax_product->add_to_cart_url();
	$drbotax_action_label = $drbotax_product->add_to_cart_text();
} else {
	$drbotax_action_url   = $drbotax_permalink;
	$drbotax_action_label = sprintf(
		/* translators: %s: product name. */
		__( 'View %s', 'drbotax' ),
		$drbotax_name
	);
}

$drbotax_price    = $drbotax_product->get_price_html();
$drbotax_sku      = trim( (string) $drbotax_product->get_sku() );
$drbotax_rating   = (float) $drbotax_product->get_average_rating();
$drbotax_reviews  = (int) $drbotax_product->get_review_count();
$drbotax_image_id = $drbotax_product->get_image_id();
$drbotax_image    = '';

if ( $drbotax_image_id ) {
	$drbotax_image = wp_get_attachment_image(
		$drbotax_image_id,
		'large',
		false,
		array(
			'class'    => 'product-card__image',
			'alt'      => $drbotax_name,
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
}

if ( ! is_string( $drbotax_image ) || '' === $drbotax_image ) {
	$drbotax_image = $drbotax_product->get_image(
		'large',
		array(
			'class'    => 'product-card__image',
			'alt'      => $drbotax_name,
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
}
?>
<article <?php wc_product_class( 'product-card', $drbotax_product ); ?>>
	<a class="product-card__media" href="<?php echo esc_url( $drbotax_permalink ); ?>">
		<?php echo $drbotax_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() / WC_Product::get_image(). ?>
	</a>
	<div class="product-card__body">
		<h3 class="product-card__title">
			<a href="<?php echo esc_url( $drbotax_permalink ); ?>"><?php echo esc_html( $drbotax_name ); ?></a>
		</h3>
		<?php if ( '' !== $drbotax_sku ) : ?>
			<p class="screen-reader-text">
				<?php
				printf(
					/* translators: %s: product SKU. */
					esc_html__( 'SKU: %s', 'drbotax' ),
					esc_html( $drbotax_sku )
				);
				?>
			</p>
		<?php endif; ?>
		<div class="product-card__meta">
			<div class="product-card__meta-text">
				<?php if ( $drbotax_price ) : ?>
					<?php
					$drbotax_price_tags = wp_kses_allowed_html( 'post' ) + array( 'bdi' => array( 'dir' => true ) );
					?>
					<p class="product-card__price"><?php echo wp_kses( $drbotax_price, $drbotax_price_tags ); ?></p>
				<?php endif; ?>
				<div
					class="product-card__rating"
					role="img"
					aria-label="<?php
					echo esc_attr(
						$drbotax_reviews > 0
							? sprintf(
								/* translators: 1: average rating, 2: number of reviews. */
								__( 'Rated %1$s out of 5 from %2$s reviews', 'drbotax' ),
								wc_format_decimal( $drbotax_rating, 1 ),
								(string) $drbotax_reviews
							)
							: __( 'No reviews yet', 'drbotax' )
					);
					?>"
				>
					<?php for ( $drbotax_star = 1; $drbotax_star <= 5; $drbotax_star++ ) : ?>
						<span
							class="icon-Star product-card__star<?php echo $drbotax_rating >= ( $drbotax_star - 0.5 ) ? ' is-filled' : ''; ?>"
							aria-hidden="true"
						></span>
					<?php endfor; ?>
				</div>
			</div>
			<a
				class="product-card__cart"
				href="<?php echo esc_url( $drbotax_action_url ); ?>"
				aria-label="<?php echo esc_attr( $drbotax_action_label ); ?>"
			>
				<span class="icon-ShoppingCartSimple" aria-hidden="true"></span>
			</a>
		</div>
	</div>
</article>
