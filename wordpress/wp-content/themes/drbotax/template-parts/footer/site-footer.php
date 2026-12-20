<?php
/**
 * Site footer: consultant bar, logo, about text, menus, trust seals, and copyright.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_name       = drbotax_site_name();
$drbotax_about      = trim( (string) drbotax_mod( 'footer_about' ) );
$drbotax_seals      = drbotax_footer_seals();
$drbotax_social     = drbotax_social_links();
$drbotax_has_social = false;

foreach ( $drbotax_social as $drbotax_link ) {
	if ( '' !== esc_url( $drbotax_link['url'] ) ) {
		$drbotax_has_social = true;
		break;
	}
}
?>
<footer class="site-footer">
	<a class="site-footer__top" href="#top">
		<span class="icon-CaretUp" aria-hidden="true"></span>
		<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'drbotax' ); ?></span>
	</a>

	<div class="wrap site-footer__inner">
		<?php get_template_part( 'template-parts/footer/support' ); ?>

		<div class="site-footer__columns">
			<section class="site-footer__column site-footer__brand">
				<div class="site-footer__mark">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a class="site-footer__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<img
								class="site-footer__logo"
								src="<?php echo esc_url( drbotax_default_logo_url() ); ?>"
								alt="<?php echo esc_attr( $drbotax_name ); ?>"
								width="1024"
								height="460"
								loading="lazy"
								decoding="async"
							>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( '' !== $drbotax_about ) : ?>
					<p class="site-footer__about"><?php echo esc_html( $drbotax_about ); ?></p>
				<?php endif; ?>

				<?php if ( $drbotax_has_social ) : ?>
					<nav class="social-links" aria-label="<?php esc_attr_e( 'Social links', 'drbotax' ); ?>">
						<ul class="social-links__list">
							<?php foreach ( $drbotax_social as $drbotax_link ) : ?>
								<?php $drbotax_url = esc_url( $drbotax_link['url'] ); ?>
								<?php if ( '' === $drbotax_url ) : ?>
									<?php continue; ?>
								<?php endif; ?>
								<li>
									<a href="<?php echo esc_url( $drbotax_url ); ?>" rel="noopener noreferrer" target="_blank"><?php echo esc_html( $drbotax_link['label'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</section>

			<?php drbotax_footer_menu( 'footer', drbotax_mod( 'footer_quick_title' ) ); ?>
			<?php drbotax_footer_menu( 'footer_care', drbotax_mod( 'footer_care_title' ) ); ?>

			<section class="site-footer__column site-footer__seals">
				<h2 class="site-footer__heading"><?php esc_html_e( 'Site licenses', 'drbotax' ); ?></h2>
				<ul class="site-footer__seal-grid">
					<?php foreach ( $drbotax_seals as $drbotax_seal ) : ?>
						<li class="site-footer__seal">
							<img
								src="<?php echo esc_url( $drbotax_seal['src'] ); ?>"
								alt="<?php echo esc_attr( $drbotax_seal['alt'] ); ?>"
								width="<?php echo esc_attr( (string) $drbotax_seal['width'] ); ?>"
								height="<?php echo esc_attr( (string) $drbotax_seal['height'] ); ?>"
								loading="lazy"
								decoding="async"
							>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		</div>

		<p class="site-footer__copyright"><?php echo esc_html( drbotax_copyright_text() ); ?></p>
	</div>
</footer>
