<?php
/**
 * One installment promo beside the homepage slideshow.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_promo = array();

if ( isset( $args ) && is_array( $args ) && isset( $args['promo'] ) && is_array( $args['promo'] ) ) {
	$drbotax_promo = $args['promo'];
}

$drbotax_title = isset( $drbotax_promo['title'] ) ? (string) $drbotax_promo['title'] : '';
$drbotax_url   = isset( $drbotax_promo['url'] ) ? (string) $drbotax_promo['url'] : '';
$drbotax_image = isset( $drbotax_promo['image'] ) ? (string) $drbotax_promo['image'] : '';

if ( '' === $drbotax_title ) {
	return;
}

$drbotax_class = 'installment-promo';
if ( '' !== $drbotax_image ) {
	$drbotax_class .= ' installment-promo--media';
}
?>
<?php if ( '' !== $drbotax_url ) : ?>
	<a class="<?php echo esc_attr( $drbotax_class ); ?>" href="<?php echo esc_url( $drbotax_url ); ?>">
<?php else : ?>
	<div class="<?php echo esc_attr( $drbotax_class ); ?>">
<?php endif; ?>
	<?php if ( '' !== $drbotax_image ) : ?>
		<h2 class="screen-reader-text"><?php echo esc_html( $drbotax_title ); ?></h2>
		<span class="installment-promo__media">
			<?php echo $drbotax_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in drbotax_installment_promo_image(). ?>
		</span>
	<?php else : ?>
		<div class="installment-promo__copy">
			<h2 class="installment-promo__title"><?php echo esc_html( $drbotax_title ); ?></h2>
			<?php if ( '' !== $drbotax_url ) : ?>
				<span class="installment-promo__button">
					<?php esc_html_e( 'View', 'drbotax' ); ?>
					<span class="<?php echo esc_attr( is_rtl() ? 'icon-ArrowLeft' : 'icon-ArrowRight' ); ?>" aria-hidden="true"></span>
				</span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
<?php if ( '' !== $drbotax_url ) : ?>
	</a>
<?php else : ?>
	</div>
<?php endif; ?>
