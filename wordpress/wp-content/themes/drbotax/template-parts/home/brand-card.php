<?php
/**
 * One brand in the homepage marquee.
 *
 * @package Drbotax
 *
 * @var array $args {
 *     @type array $brand     Brand data from drbotax_get_home_brands().
 *     @type bool  $duplicate Whether this card is the looping clone.
 * }
 */

defined( 'ABSPATH' ) || exit;

$drbotax_brand     = isset( $args['brand'] ) && is_array( $args['brand'] ) ? $args['brand'] : array();
$drbotax_duplicate = ! empty( $args['duplicate'] );

if ( empty( $drbotax_brand['name'] ) || empty( $drbotax_brand['url'] ) ) {
	return;
}

$drbotax_logo = '';

if ( ! empty( $drbotax_brand['logo_id'] ) ) {
	$drbotax_logo = wp_get_attachment_image(
		(int) $drbotax_brand['logo_id'],
		'medium',
		false,
		array(
			'class'     => 'brand-strip__logo',
			'alt'       => '',
			'loading'   => 'lazy',
			'decoding'  => 'async',
			'draggable' => 'false',
		)
	);
}

$drbotax_has_logo = is_string( $drbotax_logo ) && '' !== $drbotax_logo;
?>
<li class="brand-strip__slide">
	<a
		class="brand-strip__item"
		href="<?php echo esc_url( $drbotax_brand['url'] ); ?>"
		aria-label="<?php echo esc_attr( $drbotax_brand['name'] ); ?>"
		<?php echo $drbotax_duplicate ? ' tabindex="-1"' : ''; ?>
	>
		<?php if ( $drbotax_has_logo ) : ?>
			<?php echo $drbotax_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
		<?php else : ?>
			<span class="brand-strip__name"><?php echo esc_html( $drbotax_brand['name'] ); ?></span>
		<?php endif; ?>
	</a>
</li>
