<?php
/**
 * Homepage hero: banner slideshow, today's offer, and the routine card.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_slides = function_exists( 'drbotax_get_banner_slides' ) ? drbotax_get_banner_slides() : array();
$drbotax_count  = count( $drbotax_slides );
$drbotax_slider = $drbotax_count > 1;

if ( $drbotax_count < 1 ) {
	return;
}
?>
<section class="home-hero" aria-label="<?php esc_attr_e( 'Banner', 'drbotax' ); ?>">
	<div class="wrap home-hero__layout">
		<div class="home-hero__banner"<?php echo $drbotax_slider ? ' data-banner' : ''; ?>>
			<div
				class="home-hero__track<?php echo $drbotax_slider ? ' keen-slider' : ''; ?>"
				<?php echo $drbotax_slider ? ' data-banner-track' : ''; ?>
			>
				<?php foreach ( $drbotax_slides as $drbotax_index => $drbotax_slide ) : ?>
					<?php
					get_template_part(
						'template-parts/home/banner-slide',
						null,
						array(
							'slide'    => $drbotax_slide,
							'is_first' => 0 === (int) $drbotax_index,
							'slider'   => $drbotax_slider,
						)
					);
					?>
				<?php endforeach; ?>
			</div>
			<?php if ( $drbotax_slider ) : ?>
				<div class="home-hero__dots">
					<?php foreach ( $drbotax_slides as $drbotax_index => $drbotax_slide ) : ?>
						<?php
						$drbotax_dot_label = sprintf(
							/* translators: %d: slide number. */
							__( 'Show slide %d', 'drbotax' ),
							(int) $drbotax_index + 1
						);
						?>
						<button
							type="button"
							class="home-hero__dot<?php echo 0 === (int) $drbotax_index ? ' is-active' : ''; ?>"
							data-banner-dot="<?php echo esc_attr( (string) $drbotax_index ); ?>"
							aria-label="<?php echo esc_attr( $drbotax_dot_label ); ?>"
							<?php echo 0 === (int) $drbotax_index ? ' aria-current="true"' : ''; ?>
						></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<div class="home-hero__aside">
			<?php get_template_part( 'template-parts/home/today-offer' ); ?>
			<?php get_template_part( 'template-parts/home/routine' ); ?>
		</div>
	</div>
</section>
