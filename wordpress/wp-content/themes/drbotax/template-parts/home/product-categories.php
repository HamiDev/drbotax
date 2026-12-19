<?php
/**
 * Product category grid for the landing page.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_categories = drbotax_get_home_product_categories();

if ( empty( $drbotax_categories ) ) {
	return;
}

$drbotax_shop_url   = drbotax_shop_url();
$drbotax_arrow_icon = is_rtl() ? 'icon-ArrowLeft' : 'icon-ArrowRight';
$drbotax_highlight  = sprintf(
	'<span class="home-categories__highlight">%s</span>',
	esc_html__( 'popular', 'drbotax' )
);
$drbotax_title      = wp_kses(
	sprintf(
		/* translators: %s: highlighted word in the categories heading, for example "popular". */
		__( 'Shop %s categories', 'drbotax' ),
		$drbotax_highlight
	),
	array(
		'span' => array(
			'class' => true,
		),
	)
);
?>
<section class="home-categories" aria-labelledby="drbotax-home-categories-title">
	<div class="wrap">
		<div class="home-categories__frame">
			<header class="home-categories__header">
				<div class="home-categories__intro">
					<h2 class="home-categories__title" id="drbotax-home-categories-title"><?php echo $drbotax_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h2>
					<p class="home-categories__lead"><?php esc_html_e( 'A quick pick of beauty, hygiene, and care products', 'drbotax' ); ?></p>
				</div>
				<a class="home-categories__more" href="<?php echo esc_url( $drbotax_shop_url ); ?>">
					<span><?php esc_html_e( 'All products', 'drbotax' ); ?></span>
					<span class="<?php echo esc_attr( $drbotax_arrow_icon ); ?>" aria-hidden="true"></span>
				</a>
			</header>
			<div class="home-categories__list" role="list">
				<?php foreach ( $drbotax_categories as $drbotax_node ) : ?>
					<?php
					$drbotax_term         = $drbotax_node['term'];
					$drbotax_category_url = get_term_link( $drbotax_term );

					if ( is_wp_error( $drbotax_category_url ) ) {
						continue;
					}

					$drbotax_image_id = ! empty( $drbotax_node['home_image_id'] )
						? (int) $drbotax_node['home_image_id']
						: ( ! empty( $drbotax_node['thumbnail_id'] ) ? (int) $drbotax_node['thumbnail_id'] : 0 );

					$drbotax_thumbnail = '';

					if ( $drbotax_image_id > 0 ) {
						$drbotax_thumbnail = wp_get_attachment_image(
							$drbotax_image_id,
							'medium_large',
							false,
							array(
								'class'    => 'home-categories__image',
								'alt'      => '',
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						);
					}
					?>
					<div class="home-categories__item" role="listitem">
						<a class="home-categories__card" href="<?php echo esc_url( $drbotax_category_url ); ?>">
							<span class="home-categories__media" aria-hidden="true">
								<?php if ( is_string( $drbotax_thumbnail ) && '' !== $drbotax_thumbnail ) : ?>
									<?php echo $drbotax_thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
								<?php else : ?>
									<span class="home-categories__placeholder icon-SquaresFour"></span>
								<?php endif; ?>
							</span>
							<span class="home-categories__caption">
								<span class="home-categories__name"><?php echo esc_html( $drbotax_term->name ); ?></span>
								<span class="home-categories__go <?php echo esc_attr( $drbotax_arrow_icon ); ?>" aria-hidden="true"></span>
							</span>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
