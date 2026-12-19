<?php
/**
 * One homepage banner slide.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_args     = isset( $args ) && is_array( $args ) ? $args : array();
$drbotax_slide    = isset( $drbotax_args['slide'] ) && is_array( $drbotax_args['slide'] ) ? $drbotax_args['slide'] : array();
$drbotax_is_first = ! empty( $drbotax_args['is_first'] );
$drbotax_slider   = ! empty( $drbotax_args['slider'] );

if ( empty( $drbotax_slide ) ) {
	return;
}

$drbotax_eyebrow = isset( $drbotax_slide['eyebrow'] ) ? trim( (string) $drbotax_slide['eyebrow'] ) : '';
$drbotax_title   = isset( $drbotax_slide['title'] ) ? trim( (string) $drbotax_slide['title'] ) : '';
$drbotax_text    = isset( $drbotax_slide['text'] ) ? trim( (string) $drbotax_slide['text'] ) : '';
$drbotax_label   = isset( $drbotax_slide['button_label'] ) ? trim( (string) $drbotax_slide['button_label'] ) : '';
$drbotax_url     = isset( $drbotax_slide['button_url'] ) ? (string) $drbotax_slide['button_url'] : '';
$drbotax_image   = isset( $drbotax_slide['image_id'] ) ? absint( $drbotax_slide['image_id'] ) : 0;
$drbotax_alt     = isset( $drbotax_slide['alt'] ) ? (string) $drbotax_slide['alt'] : '';
$drbotax_arrow   = is_rtl() ? 'icon-ArrowLeft' : 'icon-ArrowRight';
$drbotax_heading = $drbotax_is_first ? 'h1' : 'p';
$drbotax_class   = 'home-hero__slide';

if ( $drbotax_slider ) {
	$drbotax_class .= ' keen-slider__slide';
}

if ( $drbotax_is_first ) {
	$drbotax_class .= ' is-current';
}

$drbotax_content_class = 'home-hero__content';

if ( ! $drbotax_image ) {
	$drbotax_content_class .= ' home-hero__content--copy-only';
}
?>
<article
	class="<?php echo esc_attr( $drbotax_class ); ?>"
	<?php echo $drbotax_slider && ! $drbotax_is_first ? ' aria-hidden="true"' : ''; ?>
>
	<div class="<?php echo esc_attr( $drbotax_content_class ); ?>">
		<div class="home-hero__copy">
			<?php if ( '' !== $drbotax_eyebrow ) : ?>
				<p class="home-hero__eyebrow"><?php echo esc_html( $drbotax_eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $drbotax_title ) : ?>
				<<?php echo esc_attr( $drbotax_heading ); ?> class="home-hero__title">
					<?php echo nl2br( esc_html( $drbotax_title ), false ); ?>
				</<?php echo esc_attr( $drbotax_heading ); ?>>
			<?php endif; ?>
			<?php if ( '' !== $drbotax_text ) : ?>
				<p class="home-hero__text"><?php echo nl2br( esc_html( $drbotax_text ), false ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $drbotax_label && '' !== $drbotax_url ) : ?>
				<p class="home-hero__actions">
					<a class="home-hero__cta" href="<?php echo esc_url( $drbotax_url ); ?>">
						<span><?php echo esc_html( $drbotax_label ); ?></span>
						<span class="<?php echo esc_attr( $drbotax_arrow ); ?>" aria-hidden="true"></span>
					</a>
				</p>
			<?php endif; ?>
		</div>
		<?php if ( $drbotax_image ) : ?>
			<?php if ( '' !== $drbotax_label && '' !== $drbotax_url ) : ?>
				<a class="home-hero__visual" href="<?php echo esc_url( $drbotax_url ); ?>" aria-label="<?php echo esc_attr( $drbotax_label ); ?>">
			<?php else : ?>
				<div class="home-hero__visual">
			<?php endif; ?>
				<?php
				echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
					$drbotax_image,
					'large',
					false,
					array(
						'class'         => 'home-hero__photo',
						'alt'           => $drbotax_alt,
						'loading'       => $drbotax_is_first ? 'eager' : 'lazy',
						'fetchpriority' => $drbotax_is_first ? 'high' : 'low',
						'decoding'      => 'async',
					)
				);
				?>
			<?php if ( '' !== $drbotax_label && '' !== $drbotax_url ) : ?>
				</a>
			<?php else : ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</article>
