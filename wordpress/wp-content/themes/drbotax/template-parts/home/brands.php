<?php
/**
 * Homepage brand slideshow.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_brands = function_exists( 'drbotax_get_home_brands' ) ? drbotax_get_home_brands() : array();

if ( empty( $drbotax_brands ) ) {
	return;
}

$drbotax_slider = count( $drbotax_brands ) > 1;
?>
<section
	class="brand-strip"
	aria-labelledby="drbotax-brand-strip-title"
	<?php echo $drbotax_slider ? ' data-brand-strip' : ''; ?>
>
	<div class="wrap">
		<h2 class="screen-reader-text" id="drbotax-brand-strip-title"><?php esc_html_e( 'Brands', 'drbotax' ); ?></h2>

		<ul
			class="brand-strip__track<?php echo $drbotax_slider ? ' keen-slider' : ''; ?>"
			<?php echo $drbotax_slider ? ' data-brand-strip-track' : ''; ?>
		>
			<?php foreach ( $drbotax_brands as $drbotax_brand ) : ?>
				<?php
				$drbotax_logo = '';

				if ( $drbotax_brand['logo_id'] > 0 ) {
					$drbotax_logo = wp_get_attachment_image(
						$drbotax_brand['logo_id'],
						'medium',
						false,
						array(
							'class'    => 'brand-strip__logo',
							'alt'      => $drbotax_brand['name'],
							'loading'  => 'lazy',
							'decoding' => 'async',
						)
					);
				}

				$drbotax_has_logo = is_string( $drbotax_logo ) && '' !== $drbotax_logo;
				?>
				<li
					class="brand-strip__slide<?php echo $drbotax_slider ? ' keen-slider__slide' : ''; ?>"
					<?php echo $drbotax_slider ? ' data-brand-slide' : ''; ?>
				>
					<a class="brand-strip__item" href="<?php echo esc_url( $drbotax_brand['url'] ); ?>">
						<?php if ( $drbotax_has_logo ) : ?>
							<?php echo $drbotax_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
						<?php else : ?>
							<span class="brand-strip__name"><?php echo esc_html( $drbotax_brand['name'] ); ?></span>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
