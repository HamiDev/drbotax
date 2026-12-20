<?php
/**
 * Homepage amazing-offer section: countdown and discounted products.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}

$drbotax_products = function_exists( 'drbotax_get_sale_products' ) ? drbotax_get_sale_products() : array();

if ( empty( $drbotax_products ) ) {
	return;
}

$drbotax_eyebrow  = trim( (string) drbotax_mod( 'amazing_eyebrow' ) );
$drbotax_heading  = trim( (string) drbotax_mod( 'amazing_heading' ) );
$drbotax_text     = trim( (string) drbotax_mod( 'amazing_text' ) );
$drbotax_label    = trim( (string) drbotax_mod( 'amazing_link_label' ) );
$drbotax_url      = function_exists( 'drbotax_amazing_offer_url' ) ? drbotax_amazing_offer_url() : drbotax_shop_url();
$drbotax_deadline = function_exists( 'drbotax_daily_offer_deadline' ) ? drbotax_daily_offer_deadline()->format( DateTimeInterface::ATOM ) : '';
$drbotax_clock    = function_exists( 'drbotax_daily_offer_clock' ) ? drbotax_daily_offer_clock() : '';
$drbotax_parts    = preg_split( '/:/', $drbotax_clock );
$drbotax_hours    = isset( $drbotax_parts[0] ) ? $drbotax_parts[0] : '00';
$drbotax_minutes  = isset( $drbotax_parts[1] ) ? $drbotax_parts[1] : '00';
$drbotax_seconds  = isset( $drbotax_parts[2] ) ? $drbotax_parts[2] : '00';
$drbotax_slider   = count( $drbotax_products ) > 1;
$drbotax_prev     = is_rtl() ? 'icon-ArrowRight' : 'icon-ArrowLeft';
$drbotax_next     = is_rtl() ? 'icon-ArrowLeft' : 'icon-ArrowRight';
$drbotax_arrow    = is_rtl() ? 'icon-ArrowLeft' : 'icon-ArrowRight';
?>
<section class="amazing-offer" aria-labelledby="drbotax-amazing-offer-title"<?php echo $drbotax_slider ? ' data-amazing-offer' : ''; ?>>
	<div class="wrap">
		<div class="amazing-offer__panel">
			<div class="amazing-offer__intro">
				<?php if ( '' !== $drbotax_eyebrow ) : ?>
					<p class="amazing-offer__eyebrow"><?php echo esc_html( $drbotax_eyebrow ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $drbotax_heading ) : ?>
					<h2 class="amazing-offer__title" id="drbotax-amazing-offer-title"><?php echo nl2br( esc_html( $drbotax_heading ), false ); ?></h2>
				<?php else : ?>
					<h2 class="screen-reader-text" id="drbotax-amazing-offer-title"><?php esc_html_e( 'Amazing offer', 'drbotax' ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $drbotax_text ) : ?>
					<p class="amazing-offer__text"><?php echo esc_html( $drbotax_text ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $drbotax_deadline ) : ?>
					<div
						class="amazing-offer__timer"
						data-offer-end="<?php echo esc_attr( $drbotax_deadline ); ?>"
					>
						<p class="screen-reader-text"><?php esc_html_e( 'Time left today', 'drbotax' ); ?></p>
						<div class="amazing-offer__unit">
							<span class="amazing-offer__value" data-offer-hours><?php echo esc_html( $drbotax_hours ); ?></span>
							<span class="amazing-offer__label"><?php esc_html_e( 'Hours', 'drbotax' ); ?></span>
						</div>
						<div class="amazing-offer__unit">
							<span class="amazing-offer__value" data-offer-minutes><?php echo esc_html( $drbotax_minutes ); ?></span>
							<span class="amazing-offer__label"><?php esc_html_e( 'Minutes', 'drbotax' ); ?></span>
						</div>
						<div class="amazing-offer__unit">
							<span class="amazing-offer__value" data-offer-seconds><?php echo esc_html( $drbotax_seconds ); ?></span>
							<span class="amazing-offer__label"><?php esc_html_e( 'Seconds', 'drbotax' ); ?></span>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $drbotax_label ) : ?>
					<a class="amazing-offer__more" href="<?php echo esc_url( $drbotax_url ); ?>">
						<span><?php echo esc_html( $drbotax_label ); ?></span>
						<span class="<?php echo esc_attr( $drbotax_arrow ); ?>" aria-hidden="true"></span>
					</a>
				<?php endif; ?>
			</div>

			<div class="amazing-offer__stage">
				<?php if ( $drbotax_slider ) : ?>
					<div class="amazing-offer__nav">
						<button
							type="button"
							class="amazing-offer__shift"
							data-amazing-offer-prev
							aria-label="<?php esc_attr_e( 'Previous discounted products', 'drbotax' ); ?>"
						>
							<span class="<?php echo esc_attr( $drbotax_prev ); ?>" aria-hidden="true"></span>
						</button>
						<button
							type="button"
							class="amazing-offer__shift"
							data-amazing-offer-next
							aria-label="<?php esc_attr_e( 'Next discounted products', 'drbotax' ); ?>"
						>
							<span class="<?php echo esc_attr( $drbotax_next ); ?>" aria-hidden="true"></span>
						</button>
					</div>
				<?php endif; ?>

				<ul
					class="amazing-offer__track<?php echo $drbotax_slider ? ' keen-slider' : ''; ?>"
					<?php echo $drbotax_slider ? ' data-amazing-offer-track' : ''; ?>
				>
					<?php foreach ( $drbotax_products as $drbotax_product ) : ?>
						<li class="amazing-offer__slide<?php echo $drbotax_slider ? ' keen-slider__slide' : ''; ?>">
							<?php
							get_template_part(
								'template-parts/product/offer-card',
								null,
								array(
									'product' => $drbotax_product,
								)
							);
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
