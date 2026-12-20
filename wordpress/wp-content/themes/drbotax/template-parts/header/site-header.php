<?php
/**
 * Site header: brand, search, account, cart, and category menu.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_name        = drbotax_site_name();
$drbotax_tagline     = trim( (string) drbotax_mod( 'header_tagline' ) );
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

$drbotax_cart_count   = drbotax_cart_count();
$drbotax_links        = function_exists( 'drbotax_get_header_category_links' ) ? drbotax_get_header_category_links() : array();
$drbotax_offers_label = trim( (string) drbotax_mod( 'header_offers_label' ) );
$drbotax_offers_url   = function_exists( 'drbotax_header_offers_url' ) ? drbotax_header_offers_url() : drbotax_shop_url();
?>
<header class="site-header">
	<div class="site-header__shell">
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
				<?php if ( '' !== $drbotax_tagline ) : ?>
					<p class="site-header__tagline"><?php echo esc_html( $drbotax_tagline ); ?></p>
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
						<span class="site-header__cart-label"><?php esc_html_e( 'Cart', 'drbotax' ); ?></span>
						<span class="site-header__count"><?php echo esc_html( (string) $drbotax_cart_count ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<nav class="site-header__nav" aria-label="<?php esc_attr_e( 'Primary', 'drbotax' ); ?>">
		<div class="site-header__shell">
			<div class="site-header__nav-bar">
			<div class="site-header__nav-links">
				<button
					class="site-header__categories"
					type="button"
					aria-expanded="false"
					aria-controls="drbotax-header-mega"
					aria-haspopup="true"
				>
					<span class="icon-List" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Categories', 'drbotax' ); ?></span>
				</button>
				<?php if ( ! empty( $drbotax_links ) ) : ?>
					<span class="site-header__nav-rule" aria-hidden="true"></span>
					<ul class="site-header__cats">
						<?php foreach ( $drbotax_links as $drbotax_link ) : ?>
							<li>
								<a href="<?php echo esc_url( $drbotax_link['url'] ); ?>"><?php echo esc_html( $drbotax_link['label'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $drbotax_offers_label ) : ?>
				<a class="site-header__offers" href="<?php echo esc_url( $drbotax_offers_url ); ?>">
					<span class="icon-Fire" aria-hidden="true"></span>
					<span><?php echo esc_html( $drbotax_offers_label ); ?></span>
				</a>
			<?php endif; ?>
			</div>
			<div class="site-header__mega" id="drbotax-header-mega" hidden>
			<?php
			get_template_part(
				'template-parts/header/mega-menu',
				null,
				array(
					'id_prefix' => 'drbotax-header',
				)
			);
			?>
			</div>
		</div>
	</nav>
</header>
