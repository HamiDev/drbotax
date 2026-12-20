<?php
/**
 * Homepage testimonials slideshow.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_items = function_exists( 'drbotax_get_testimonials' ) ? drbotax_get_testimonials() : array();

if ( empty( $drbotax_items ) ) {
	return;
}

$drbotax_heading = function_exists( 'drbotax_testimonials_heading' ) ? drbotax_testimonials_heading() : '';
$drbotax_count   = count( $drbotax_items );
$drbotax_slider  = $drbotax_count > 1;
$drbotax_prev    = is_rtl() ? 'icon-ArrowRight' : 'icon-ArrowLeft';
$drbotax_next    = is_rtl() ? 'icon-ArrowLeft' : 'icon-ArrowRight';
$drbotax_title   = '' !== $drbotax_heading ? $drbotax_heading : __( 'Customer reviews', 'drbotax' );
?>
<section
	class="testimonials"
	aria-labelledby="drbotax-testimonials-title"
	<?php echo $drbotax_slider ? ' data-testimonials' : ''; ?>
>
	<div class="wrap">
		<header class="testimonials__header">
			<?php if ( '' !== $drbotax_heading ) : ?>
				<h2 class="testimonials__title" id="drbotax-testimonials-title"><?php echo esc_html( $drbotax_heading ); ?></h2>
			<?php else : ?>
				<h2 class="screen-reader-text" id="drbotax-testimonials-title"><?php echo esc_html( $drbotax_title ); ?></h2>
			<?php endif; ?>

			<?php if ( $drbotax_slider ) : ?>
				<div class="testimonials__nav">
					<button
						type="button"
						class="testimonials__shift"
						data-testimonials-prev
						aria-label="<?php esc_attr_e( 'Previous testimonial', 'drbotax' ); ?>"
					>
						<span class="<?php echo esc_attr( $drbotax_prev ); ?>" aria-hidden="true"></span>
					</button>
					<button
						type="button"
						class="testimonials__shift"
						data-testimonials-next
						aria-label="<?php esc_attr_e( 'Next testimonial', 'drbotax' ); ?>"
					>
						<span class="<?php echo esc_attr( $drbotax_next ); ?>" aria-hidden="true"></span>
					</button>
				</div>
			<?php endif; ?>
		</header>

		<div class="testimonials__stage" data-testimonials-stage>
			<?php foreach ( $drbotax_items as $drbotax_index => $drbotax_item ) : ?>
				<?php
				$drbotax_active = 0 === (int) $drbotax_index;
				$drbotax_state  = '';

				if ( $drbotax_slider ) {
					if ( $drbotax_active ) {
						$drbotax_state = ' is-active';
					} elseif ( 1 === (int) $drbotax_index ) {
						$drbotax_state = ' is-next';
					} elseif ( (int) $drbotax_index === $drbotax_count - 1 && $drbotax_count > 2 ) {
						$drbotax_state = ' is-prev';
					}
				}
				?>
				<figure
					class="testimonials__card<?php echo esc_attr( $drbotax_state ); ?>"
					data-testimonials-card
					<?php echo $drbotax_slider && ! $drbotax_active ? ' aria-hidden="true"' : ''; ?>
				>
					<span class="testimonials__quote-icon icon-Quotes" aria-hidden="true"></span>
					<blockquote class="testimonials__quote">
						<p><?php echo esc_html( $drbotax_item['quote'] ); ?></p>
					</blockquote>
					<?php if ( '' !== $drbotax_item['name'] ) : ?>
						<figcaption class="testimonials__name"><?php echo esc_html( $drbotax_item['name'] ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endforeach; ?>
		</div>

		<?php if ( $drbotax_slider ) : ?>
			<p class="screen-reader-text" aria-live="polite" data-testimonials-live></p>
		<?php endif; ?>
	</div>
</section>
