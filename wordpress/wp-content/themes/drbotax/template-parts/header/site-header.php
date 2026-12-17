<?php
/**
 * Site header: brand, search, account, cart, contact, and desktop menu.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_phone       = trim( (string) drbotax_mod( 'header_phone' ) );
$drbotax_address     = trim( (string) drbotax_mod( 'header_address' ) );
$drbotax_tel         = drbotax_tel_href( $drbotax_phone );
$drbotax_name        = drbotax_site_name();
$drbotax_logged_in   = is_user_logged_in();
$drbotax_account_url = '';

if ( function_exists( 'wc_get_page_permalink' ) ) {
	$drbotax_account = wc_get_page_permalink( 'myaccount' );
	if ( is_string( $drbotax_account ) && '' !== $drbotax_account ) {
		$drbotax_account_url = $drbotax_account;
	}
}

if ( '' === $drbotax_account_url ) {
	$drbotax_account_url = $drbotax_logged_in ? home_url( '/' ) : wp_login_url();
}

$drbotax_account_label = __( 'Log in / Register', 'drbotax' );

if ( $drbotax_logged_in ) {
	$drbotax_user          = wp_get_current_user();
	$drbotax_display_name  = $drbotax_user instanceof WP_User ? trim( (string) $drbotax_user->display_name ) : '';
	$drbotax_account_label = '' !== $drbotax_display_name
		? $drbotax_display_name
		: __( 'Account', 'drbotax' );
}

$drbotax_cart_count = drbotax_cart_count();
?>
<header class="site-header">
	<div class="site-header__shell">
		<?php if ( '' !== $drbotax_phone || '' !== $drbotax_address ) : ?>
			<div class="site-header__utility">
				<?php if ( '' !== $drbotax_phone ) : ?>
					<p class="site-header__utility-note">
						<span class="icon-Phone" aria-hidden="true"></span>
						<?php if ( '' !== $drbotax_tel ) : ?>
							<a href="<?php echo esc_url( 'tel:' . $drbotax_tel ); ?>"><?php echo esc_html( $drbotax_phone ); ?></a>
						<?php else : ?>
							<span><?php echo esc_html( $drbotax_phone ); ?></span>
						<?php endif; ?>
					</p>
				<?php endif; ?>
				<?php if ( '' !== $drbotax_address ) : ?>
					<p class="site-header__utility-note">
						<span class="icon-MapPin" aria-hidden="true"></span>
						<span><?php echo esc_html( $drbotax_address ); ?></span>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="site-header__row">
			<div class="site-header__brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="site-header__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<img
							class="site-header__logo"
							src="<?php echo esc_url( drbotax_default_logo_url() ); ?>"
							alt="<?php echo esc_attr( $drbotax_name ); ?>"
							width="1024"
							height="460"
							loading="eager"
							decoding="async"
						>
					</a>
				<?php endif; ?>
			</div>

			<?php get_template_part( 'template-parts/header/search' ); ?>

			<div class="site-header__actions">
				<a
					class="site-header__account<?php echo $drbotax_logged_in ? '' : ' site-header__account--guest'; ?>"
					href="<?php echo esc_url( $drbotax_account_url ); ?>"
				>
					<span class="icon-User" aria-hidden="true"></span>
					<span class="site-header__account-label"><?php echo esc_html( $drbotax_account_label ); ?></span>
				</a>
				<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
					<a
						class="site-header__cart"
						href="<?php echo esc_url( wc_get_cart_url() ); ?>"
						aria-label="<?php echo esc_attr( drbotax_cart_label() ); ?>"
					>
						<span class="icon-ShoppingCart" aria-hidden="true"></span>
						<?php if ( $drbotax_cart_count > 0 ) : ?>
							<span class="site-header__count"><?php echo esc_html( (string) $drbotax_cart_count ); ?></span>
						<?php endif; ?>
					</a>
				<?php endif; ?>
				<?php if ( '' !== $drbotax_phone ) : ?>
					<?php if ( '' !== $drbotax_tel ) : ?>
						<a class="site-header__contact" href="<?php echo esc_url( 'tel:' . $drbotax_tel ); ?>">
							<span class="icon-Phone" aria-hidden="true"></span>
							<span class="site-header__contact-label"><?php esc_html_e( 'Contact', 'drbotax' ); ?></span>
						</a>
					<?php else : ?>
						<span class="site-header__contact">
							<span class="icon-Phone" aria-hidden="true"></span>
							<span class="site-header__contact-label"><?php echo esc_html( $drbotax_phone ); ?></span>
						</span>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>

		<nav class="site-header__nav primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'drbotax' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-menu',
					'menu_id'        => 'primary-menu',
					'fallback_cb'    => 'drbotax_primary_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>
	</div>
</header>
