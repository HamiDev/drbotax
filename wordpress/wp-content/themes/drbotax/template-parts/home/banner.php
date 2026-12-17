<?php
/**
 * Homepage banner: picture slideshow and installment cards.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_slides = drbotax_get_banner_slides();
$drbotax_promos = drbotax_get_installment_promos();

if ( empty( $drbotax_slides ) && empty( $drbotax_promos ) ) {
	return;
}

$drbotax_multiple  = count( $drbotax_slides ) > 1;
$drbotax_rtl       = is_rtl();
$drbotax_prev_icon = $drbotax_rtl ? 'icon-ArrowRight' : 'icon-ArrowLeft';
$drbotax_next_icon = $drbotax_rtl ? 'icon-ArrowLeft' : 'icon-ArrowRight';
$drbotax_split     = ! empty( $drbotax_slides ) && ! empty( $drbotax_promos );
$drbotax_shop_url  = home_url( '/' );

if ( function_exists( 'wc_get_page_permalink' ) ) {
	$drbotax_shop = wc_get_page_permalink( 'shop' );
	if ( is_string( $drbotax_shop ) && '' !== $drbotax_shop ) {
		$drbotax_shop_url = $drbotax_shop;
	}
}
?>
<section
	class="banner"
	<?php if ( ! empty( $drbotax_slides ) ) : ?>
		aria-roledescription="carousel"
	<?php endif; ?>
	aria-label="<?php esc_attr_e( 'Banner', 'drbotax' ); ?>"
>
	<?php if ( ! empty( $drbotax_slides ) && '' === $drbotax_slides[0]['title'] ) : ?>
		<h1 class="screen-reader-text"><?php echo esc_html( drbotax_site_name() ); ?></h1>
	<?php endif; ?>
	<div class="wrap banner__wrap">
		<?php
		$drbotax_layout_class = 'banner__layout';
		if ( $drbotax_split ) {
			$drbotax_layout_class .= ' banner__layout--split';
		}
		?>
		<div class="<?php echo esc_attr( $drbotax_layout_class ); ?>">
			<?php if ( ! empty( $drbotax_slides ) ) : ?>
				<div class="banner__main">
					<div class="banner__frame">
						<div class="banner__slider keen-slider" data-banner>
							<?php foreach ( $drbotax_slides as $drbotax_index => $drbotax_slide ) : ?>
								<?php
								$drbotax_side        = 'left' === $drbotax_slide['side'] ? 'left' : 'right';
								$drbotax_slide_class = 'banner__slide banner__slide--' . $drbotax_side . ' keen-slider__slide';
								if ( 0 === $drbotax_index ) {
									$drbotax_slide_class .= ' is-current';
								}
								?>
								<div class="<?php echo esc_attr( $drbotax_slide_class ); ?>"<?php echo 0 === $drbotax_index ? '' : ' aria-hidden="true"'; ?>>
									<picture class="banner__picture">
										<?php if ( '' !== $drbotax_slide['mobile'] ) : ?>
											<source media="(max-width: 39.99rem)" srcset="<?php echo esc_url( $drbotax_slide['mobile'] ); ?>">
										<?php endif; ?>
										<img
											class="banner__image"
											src="<?php echo esc_url( $drbotax_slide['desktop'] ); ?>"
											alt="<?php echo esc_attr( $drbotax_slide['alt'] ); ?>"
											width="<?php echo esc_attr( (string) $drbotax_slide['width'] ); ?>"
											height="<?php echo esc_attr( (string) $drbotax_slide['height'] ); ?>"
											<?php if ( 0 === $drbotax_index ) : ?>
												loading="eager"
												fetchpriority="high"
											<?php else : ?>
												loading="lazy"
											<?php endif; ?>
											decoding="async"
										>
									</picture>
									<div class="banner__copy">
										<?php if ( '' !== $drbotax_slide['text'] ) : ?>
											<p class="banner__text"><?php echo esc_html( $drbotax_slide['text'] ); ?></p>
										<?php endif; ?>
										<?php if ( '' !== $drbotax_slide['title'] ) : ?>
											<?php if ( 0 === $drbotax_index ) : ?>
												<h1 class="banner__title"><?php echo esc_html( $drbotax_slide['title'] ); ?></h1>
											<?php else : ?>
												<p class="banner__title"><?php echo esc_html( $drbotax_slide['title'] ); ?></p>
											<?php endif; ?>
										<?php endif; ?>
										<?php
										$drbotax_slide_url = '' !== $drbotax_slide['url'] ? $drbotax_slide['url'] : $drbotax_shop_url;
										?>
										<a class="banner__button" href="<?php echo esc_url( $drbotax_slide_url ); ?>">
											<?php esc_html_e( 'Shop now', 'drbotax' ); ?>
											<span class="<?php echo esc_attr( $drbotax_next_icon ); ?>" aria-hidden="true"></span>
										</a>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<?php if ( $drbotax_multiple ) : ?>
							<button class="banner__arrow banner__arrow--prev" type="button" data-banner-prev aria-label="<?php esc_attr_e( 'Previous', 'drbotax' ); ?>">
								<span class="<?php echo esc_attr( $drbotax_prev_icon ); ?>" aria-hidden="true"></span>
							</button>
							<button class="banner__arrow banner__arrow--next" type="button" data-banner-next aria-label="<?php esc_attr_e( 'Next', 'drbotax' ); ?>">
								<span class="<?php echo esc_attr( $drbotax_next_icon ); ?>" aria-hidden="true"></span>
							</button>
							<div class="banner__dots">
								<?php foreach ( $drbotax_slides as $drbotax_index => $drbotax_slide ) : ?>
									<button
										class="banner__dot<?php echo 0 === $drbotax_index ? ' is-active' : ''; ?>"
										type="button"
										data-banner-dot="<?php echo esc_attr( (string) $drbotax_index ); ?>"
										aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number. */ __( 'Go to slide %d', 'drbotax' ), $drbotax_index + 1 ) ); ?>"
										<?php echo 0 === $drbotax_index ? 'aria-current="true"' : ''; ?>
									></button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $drbotax_promos ) ) : ?>
				<div class="banner__promos">
					<?php foreach ( $drbotax_promos as $drbotax_promo ) : ?>
						<?php
						get_template_part(
							'template-parts/home/installment-promo',
							null,
							array(
								'promo' => $drbotax_promo,
							)
						);
						?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
