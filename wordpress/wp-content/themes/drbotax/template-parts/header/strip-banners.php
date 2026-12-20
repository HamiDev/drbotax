<?php
/**
 * Full-width strip banners above the header.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'drbotax_should_show_strip_banners' ) || ! drbotax_should_show_strip_banners() ) {
	return;
}

$drbotax_banners  = drbotax_get_strip_banners();
$drbotax_count    = count( $drbotax_banners );
$drbotax_slider   = $drbotax_count > 1;
$drbotax_duration = drbotax_strip_banner_duration() * 1000;
$drbotax_class    = 'strip-banners';

if ( $drbotax_slider ) {
	$drbotax_class .= ' strip-banners--slider';
}
?>
<aside
	class="<?php echo esc_attr( $drbotax_class ); ?>"
	<?php echo $drbotax_slider ? ' data-strip-banners data-duration="' . esc_attr( (string) $drbotax_duration ) . '"' : ''; ?>
	aria-label="<?php esc_attr_e( 'Promotional banners', 'drbotax' ); ?>"
>
	<div class="strip-banners__track">
		<?php foreach ( $drbotax_banners as $drbotax_index => $drbotax_banner ) : ?>
			<?php
			$drbotax_is_first = 0 === (int) $drbotax_index;
			$drbotax_slide    = 'strip-banners__slide';
			$drbotax_link     = isset( $drbotax_banner['link'] ) ? (string) $drbotax_banner['link'] : '';
			$drbotax_width    = ! empty( $drbotax_banner['width'] ) ? absint( $drbotax_banner['width'] ) : 0;
			$drbotax_height   = ! empty( $drbotax_banner['height'] ) ? absint( $drbotax_banner['height'] ) : 0;

			if ( $drbotax_is_first ) {
				$drbotax_slide .= ' is-current';
			}
			?>
			<div
				class="<?php echo esc_attr( $drbotax_slide ); ?>"
				<?php echo $drbotax_slider && ! $drbotax_is_first ? ' aria-hidden="true"' : ''; ?>
			>
				<?php if ( '' !== $drbotax_link ) : ?>
					<a class="strip-banners__link" href="<?php echo esc_url( $drbotax_link ); ?>">
				<?php endif; ?>
					<img
						class="strip-banners__image"
						src="<?php echo esc_url( $drbotax_banner['url'] ); ?>"
						alt="<?php echo esc_attr( $drbotax_banner['alt'] ); ?>"
						<?php echo $drbotax_width ? ' width="' . esc_attr( (string) $drbotax_width ) . '"' : ''; ?>
						<?php echo $drbotax_height ? ' height="' . esc_attr( (string) $drbotax_height ) . '"' : ''; ?>
						loading="<?php echo $drbotax_is_first ? 'eager' : 'lazy'; ?>"
						decoding="async"
					/>
				<?php if ( '' !== $drbotax_link ) : ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( $drbotax_slider ) : ?>
		<button
			type="button"
			class="strip-banners__pause screen-reader-text"
			data-strip-banners-pause
			data-label-pause="<?php esc_attr_e( 'Pause banners', 'drbotax' ); ?>"
			data-label-play="<?php esc_attr_e( 'Play banners', 'drbotax' ); ?>"
		>
			<span data-strip-banners-pause-label><?php esc_html_e( 'Pause banners', 'drbotax' ); ?></span>
		</button>
	<?php endif; ?>
</aside>
