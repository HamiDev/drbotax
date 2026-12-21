<?php
/**
 * Homepage brand marquee.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_brands = function_exists( 'drbotax_get_home_brands' ) ? drbotax_get_home_brands() : array();

if ( empty( $drbotax_brands ) ) {
	return;
}

$drbotax_marquee   = count( $drbotax_brands ) > 1;
$drbotax_highlight = sprintf(
	'<span class="brand-strip__highlight">%s</span>',
	esc_html__( 'Brand highlight', 'drbotax' )
);
$drbotax_title     = wp_kses(
	sprintf(
		/* translators: %s: highlighted word in the brands heading, for example "Brands". */
		__( '%s cosmetics and hygiene', 'drbotax' ),
		$drbotax_highlight
	),
	array(
		'span' => array(
			'class' => true,
		),
	)
);
?>
<section
	class="brand-strip<?php echo $drbotax_marquee ? ' brand-strip--marquee' : ''; ?>"
	aria-labelledby="drbotax-brand-strip-title"
>
	<div class="wrap">
		<header class="brand-strip__header">
			<h2 class="brand-strip__title" id="drbotax-brand-strip-title"><?php echo $drbotax_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h2>
		</header>
	</div>

	<div class="brand-strip__viewport">
		<div class="brand-strip__track">
			<?php
			$drbotax_groups = $drbotax_marquee ? array( false, true ) : array( false );

			foreach ( $drbotax_groups as $drbotax_duplicate ) :
				?>
				<ul
					class="brand-strip__group"
					<?php echo $drbotax_duplicate ? ' aria-hidden="true"' : ''; ?>
				>
					<?php foreach ( $drbotax_brands as $drbotax_brand ) : ?>
						<?php
						get_template_part(
							'template-parts/home/brand-card',
							null,
							array(
								'brand'     => $drbotax_brand,
								'duplicate' => $drbotax_duplicate,
							)
						);
						?>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
	</div>
</section>
