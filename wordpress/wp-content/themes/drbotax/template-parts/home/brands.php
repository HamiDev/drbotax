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

$drbotax_marquee = count( $drbotax_brands ) > 1;
?>
<section
	class="brand-strip<?php echo $drbotax_marquee ? ' brand-strip--marquee' : ''; ?>"
	aria-labelledby="drbotax-brand-strip-title"
>
	<h2 class="screen-reader-text" id="drbotax-brand-strip-title"><?php esc_html_e( 'Brands', 'drbotax' ); ?></h2>

	<div class="brand-strip__viewport">
		<div class="brand-strip__track">
			<?php
			$drbotax_groups = $drbotax_marquee ? array( false, true ) : array( false );

			foreach ( $drbotax_groups as $drbotax_duplicate ) :
				?>
				<ul
					class="brand-strip__group"
					<?php echo $drbotax_duplicate ? ' aria-hidden="true" inert' : ''; ?>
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
