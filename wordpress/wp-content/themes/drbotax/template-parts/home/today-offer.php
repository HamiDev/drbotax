<?php
/**
 * One product chosen for today, beside the homepage banner.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_product = function_exists( 'drbotax_get_daily_offer_product' ) ? drbotax_get_daily_offer_product() : null;

if ( ! $drbotax_product instanceof WC_Product ) {
	return;
}

$drbotax_name      = $drbotax_product->get_name();
$drbotax_permalink = $drbotax_product->get_permalink();
$drbotax_simple    = $drbotax_product->is_type( 'simple' ) && $drbotax_product->is_purchasable() && $drbotax_product->is_in_stock();
$drbotax_image_id  = $drbotax_product->get_image_id();
$drbotax_image     = '';
$drbotax_deadline  = function_exists( 'drbotax_daily_offer_deadline' ) ? drbotax_daily_offer_deadline()->format( DateTimeInterface::ATOM ) : '';
$drbotax_clock     = function_exists( 'drbotax_daily_offer_clock' ) ? drbotax_daily_offer_clock() : '';

if ( $drbotax_simple ) {
	$drbotax_action_url   = $drbotax_product->add_to_cart_url();
	$drbotax_action_label = __( 'Add to cart +', 'drbotax' );
} else {
	$drbotax_action_url   = $drbotax_permalink;
	$drbotax_action_label = $drbotax_product->add_to_cart_text();
}

if ( $drbotax_image_id ) {
	$drbotax_image = wp_get_attachment_image(
		$drbotax_image_id,
		'woocommerce_thumbnail',
		false,
		array(
			'class'    => 'today-offer__image',
			'alt'      => '',
			'loading'  => 'eager',
			'decoding' => 'async',
		)
	);
}
?>
<section class="today-offer" aria-labelledby="drbotax-today-offer-title">
	<div class="today-offer__head">
		<h2 class="today-offer__label" id="drbotax-today-offer-title"><?php esc_html_e( "Today's offer", 'drbotax' ); ?></h2>
		<?php if ( '' !== $drbotax_clock ) : ?>
			<p class="today-offer__timer" data-today-offer-end="<?php echo esc_attr( $drbotax_deadline ); ?>">
				<span class="screen-reader-text"><?php esc_html_e( 'Time left today', 'drbotax' ); ?></span>
				<span data-today-offer-clock><?php echo esc_html( $drbotax_clock ); ?></span>
			</p>
		<?php endif; ?>
	</div>
	<div class="today-offer__product">
		<?php if ( is_string( $drbotax_permalink ) && '' !== $drbotax_permalink ) : ?>
			<a class="today-offer__media" href="<?php echo esc_url( $drbotax_permalink ); ?>">
		<?php else : ?>
			<div class="today-offer__media">
		<?php endif; ?>
			<?php if ( is_string( $drbotax_image ) && '' !== $drbotax_image ) : ?>
				<?php echo $drbotax_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
			<?php else : ?>
				<span class="today-offer__mark icon-Drop" aria-hidden="true"></span>
			<?php endif; ?>
		<?php if ( is_string( $drbotax_permalink ) && '' !== $drbotax_permalink ) : ?>
			</a>
		<?php else : ?>
			</div>
		<?php endif; ?>
		<div class="today-offer__copy">
			<h3 class="today-offer__name">
				<?php if ( is_string( $drbotax_permalink ) && '' !== $drbotax_permalink ) : ?>
					<a href="<?php echo esc_url( $drbotax_permalink ); ?>"><?php echo esc_html( $drbotax_name ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $drbotax_name ); ?>
				<?php endif; ?>
			</h3>
			<?php if ( $drbotax_product->get_price_html() ) : ?>
				<p class="today-offer__price"><?php echo wp_kses_post( $drbotax_product->get_price_html() ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( is_string( $drbotax_action_url ) && '' !== $drbotax_action_url ) : ?>
		<a class="today-offer__add" href="<?php echo esc_url( $drbotax_action_url ); ?>">
			<?php echo esc_html( $drbotax_action_label ); ?>
		</a>
	<?php endif; ?>
</section>
