<?php
/**
 * Site header: utility notes, brand, search, account actions, and navigation.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_shipping    = trim( (string) drbotax_mod( 'header_announcement' ) );
$drbotax_support     = trim( (string) drbotax_mod( 'header_support' ) );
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

$drbotax_account_label = $drbotax_logged_in
	? __( 'Account', 'drbotax' )
	: __( 'Log in', 'drbotax' );
$drbotax_cart_count    = drbotax_cart_count();
?>
<header class="site-header">
	<?php if ( '' !== $drbotax_shipping || '' !== $drbotax_support ) : ?>
		<div class="site-header__announcement">
			<div class="wrap site-header__utility">
				<?php if ( '' !== $drbotax_shipping ) : ?>
					<p class="site-header__utility-note">
						<span class="icon-Truck" aria-hidden="true"></span>
						<span><?php echo esc_html( $drbotax_shipping ); ?></span>
					</p>
				<?php endif; ?>
				<?php if ( '' !== $drbotax_support ) : ?>
					<p class="site-header__utility-note site-header__utility-note--end">
						<span class="icon-Headset" aria-hidden="true"></span>
						<span><?php echo esc_html( $drbotax_support ); ?></span>
					</p>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<div class="wrap site-header__bar">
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
				class="site-header__account"
				href="<?php echo esc_url( $drbotax_account_url ); ?>"
				aria-label="<?php echo esc_attr( $drbotax_account_label ); ?>"
			>
				<span class="icon-User" aria-hidden="true"></span>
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
		</div>
	</div>

	<nav class="wrap site-header__nav primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'drbotax' ); ?>">
		<input type="checkbox" id="drbotax-primary-nav" class="primary-nav__checkbox" autocomplete="off">
		<label class="primary-nav__toggle" for="drbotax-primary-nav"><?php esc_html_e( 'Menu', 'drbotax' ); ?></label>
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
</header>
