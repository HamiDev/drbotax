<?php
/**
 * Slideshow of the newest products.
 *
 * @package Drbotax
 *
 * @var array $args {
 *     @type bool $wrap Whether to wrap the shelf in the page content width. Default true.
 * }
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}

$drbotax_products = function_exists( 'drbotax_get_fresh_products' ) ? drbotax_get_fresh_products() : array();

if ( empty( $drbotax_products ) ) {
	return;
}

$drbotax_args = isset( $args ) && is_array( $args ) ? $args : array();
$drbotax_wrap = ! array_key_exists( 'wrap', $drbotax_args ) || ! empty( $drbotax_args['wrap'] );

$drbotax_slider    = count( $drbotax_products ) > 1;
$drbotax_prev      = is_rtl() ? 'icon-ArrowRight' : 'icon-ArrowLeft';
$drbotax_next      = is_rtl() ? 'icon-ArrowLeft' : 'icon-ArrowRight';
$drbotax_highlight = sprintf(
	'<span class="fresh-shelf__highlight">%s</span>',
	esc_html__( 'Fresh', 'drbotax' )
);
$drbotax_title     = wp_kses(
	sprintf(
		/* translators: %s: highlighted word in the newest-products heading, for example "Fresh". */
		__( '%s on the shelf', 'drbotax' ),
		$drbotax_highlight
	),
	array(
		'span' => array(
			'class' => true,
		),
	)
);
?>
<section class="fresh-shelf" aria-labelledby="drbotax-fresh-shelf-title"<?php echo $drbotax_slider ? ' data-fresh-shelf' : ''; ?>>
	<?php if ( $drbotax_wrap ) : ?>
		<div class="wrap">
	<?php endif; ?>
		<header class="fresh-shelf__header">
			<h2 class="fresh-shelf__title" id="drbotax-fresh-shelf-title"><?php echo $drbotax_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h2>

			<?php if ( $drbotax_slider ) : ?>
				<div class="fresh-shelf__nav">
					<button
						type="button"
						class="fresh-shelf__shift"
						data-fresh-shelf-prev
						aria-label="<?php esc_attr_e( 'Previous new products', 'drbotax' ); ?>"
					>
						<span class="<?php echo esc_attr( $drbotax_prev ); ?>" aria-hidden="true"></span>
					</button>
					<button
						type="button"
						class="fresh-shelf__shift"
						data-fresh-shelf-next
						aria-label="<?php esc_attr_e( 'Next new products', 'drbotax' ); ?>"
					>
						<span class="<?php echo esc_attr( $drbotax_next ); ?>" aria-hidden="true"></span>
					</button>
				</div>
			<?php endif; ?>
		</header>

		<ul
			class="fresh-shelf__track<?php echo $drbotax_slider ? ' keen-slider' : ''; ?>"
			<?php echo $drbotax_slider ? ' data-fresh-shelf-track' : ''; ?>
		>
			<?php foreach ( $drbotax_products as $drbotax_product ) : ?>
				<li class="fresh-shelf__slide<?php echo $drbotax_slider ? ' keen-slider__slide' : ''; ?>">
					<?php
					get_template_part(
						'template-parts/product/fresh-card',
						null,
						array(
							'product' => $drbotax_product,
						)
					);
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php if ( $drbotax_wrap ) : ?>
		</div>
	<?php endif; ?>
</section>
