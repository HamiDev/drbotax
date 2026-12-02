<?php
/**
 * Logo mark used on the account login card.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_name = drbotax_site_name();
?>
<div class="login-panel__brand">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<a class="login-panel__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img
				class="login-panel__logo"
				src="<?php echo esc_url( drbotax_default_logo_url() ); ?>"
				alt="<?php echo esc_attr( $drbotax_name ); ?>"
				width="1024"
				height="460"
				decoding="async"
			>
		</a>
	<?php endif; ?>
</div>
