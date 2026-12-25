<?php
/**
 * Site logo link with the theme fallback.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;
?>
<?php if ( has_custom_logo() ) : ?>
	<?php the_custom_logo(); ?>
<?php else : ?>
	<a class="site-header__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<img
			class="site-header__logo"
			src="<?php echo esc_url( drbotax_default_logo_url() ); ?>"
			alt="<?php echo esc_attr( drbotax_site_name() ); ?>"
			width="1024"
			height="460"
			loading="eager"
			decoding="async"
		>
	</a>
<?php endif; ?>
