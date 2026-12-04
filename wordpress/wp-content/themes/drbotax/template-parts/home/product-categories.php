<?php
/**
 * Product category carousel for the landing page.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_heading    = trim( (string) drbotax_mod( 'categories_heading' ) );
$drbotax_categories = drbotax_get_home_product_categories();
$drbotax_carousel   = count( $drbotax_categories ) > 4;
$drbotax_slider     = 'home-categories__slider';

if ( $drbotax_carousel ) {
	$drbotax_slider .= ' home-categories__slider--carousel';
} else {
	$drbotax_slider .= ' home-categories__slider--static';
}

if ( empty( $drbotax_categories ) ) {
	return;
}
?>
<section class="home-categories" aria-label="<?php esc_attr_e( 'Product categories', 'drbotax' ); ?>">
	<div class="wrap">
		<?php if ( '' !== $drbotax_heading ) : ?>
			<header class="home-categories__header">
				<h2 class="section__title"><?php echo esc_html( $drbotax_heading ); ?></h2>
			</header>
		<?php endif; ?>

		<div class="home-categories__frame">
			<div class="<?php echo esc_attr( $drbotax_slider ); ?>" role="list">
				<?php foreach ( $drbotax_categories as $drbotax_node ) : ?>
					<?php
					$drbotax_term         = $drbotax_node['term'];
					$drbotax_category_url = get_term_link( $drbotax_term );

					if ( is_wp_error( $drbotax_category_url ) ) {
						continue;
					}

					$drbotax_thumbnail = '';

					if ( ! empty( $drbotax_node['thumbnail_id'] ) ) {
						$drbotax_thumbnail = wp_get_attachment_image(
							(int) $drbotax_node['thumbnail_id'],
							'medium',
							false,
							array(
								'class'    => 'home-categories__image',
								'alt'      => $drbotax_term->name,
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						);
					}
					?>
					<div class="home-categories__slide" role="listitem">
						<a class="home-categories__card" href="<?php echo esc_url( $drbotax_category_url ); ?>">
							<span class="home-categories__media" aria-hidden="true">
								<?php if ( is_string( $drbotax_thumbnail ) && '' !== $drbotax_thumbnail ) : ?>
									<?php echo $drbotax_thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
								<?php else : ?>
									<span class="home-categories__placeholder icon-SquaresFour"></span>
								<?php endif; ?>
							</span>
							<span class="home-categories__name"><?php echo esc_html( $drbotax_term->name ); ?></span>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
