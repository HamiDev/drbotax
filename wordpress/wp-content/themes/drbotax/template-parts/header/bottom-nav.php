<?php
/**
 * Mobile bottom navigation.
 *
 * The raised logo is home. Shop opens the category mega menu.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_logged_in   = is_user_logged_in();
$drbotax_account_url = '';
$drbotax_cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
$drbotax_cart_count  = drbotax_cart_count();
$drbotax_support_url = drbotax_support_url();
$drbotax_home_label  = __( 'Home', 'drbotax' );

if ( function_exists( 'wc_get_page_permalink' ) ) {
	$drbotax_account = wc_get_page_permalink( 'myaccount' );
	if ( is_string( $drbotax_account ) && '' !== $drbotax_account ) {
		$drbotax_account_url = $drbotax_account;
	}
}

if ( '' === $drbotax_account_url ) {
	$drbotax_account_url = $drbotax_logged_in ? home_url( '/' ) : wp_login_url();
}

if ( ! is_string( $drbotax_support_url ) ) {
	$drbotax_support_url = '';
}

$drbotax_shop_current = ! is_front_page() && (
	( function_exists( 'is_shop' ) && is_shop() )
	|| ( function_exists( 'is_product' ) && is_product() )
	|| ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() )
);
$drbotax_cart_current    = function_exists( 'is_cart' ) && is_cart();
$drbotax_account_current = function_exists( 'is_account_page' ) && is_account_page();
$drbotax_logo_id         = (int) get_theme_mod( 'custom_logo' );
?>
<nav class="bottom-nav" aria-label="<?php esc_attr_e( 'Menu', 'drbotax' ); ?>">
	<input type="checkbox" id="drbotax-bottom-shop" class="bottom-nav__toggle" autocomplete="off">

	<label class="bottom-nav__backdrop" for="drbotax-bottom-shop" aria-hidden="true"></label>

	<div class="bottom-nav__sheet" id="drbotax-bottom-sheet" aria-hidden="true">
		<?php
		get_template_part(
			'template-parts/header/mega-menu',
			null,
			array(
				'id_prefix' => 'drbotax-tabbar',
			)
		);
		?>
	</div>

	<div class="bottom-nav__bar">
		<div class="bottom-nav__surface" aria-hidden="true">
			<svg class="bottom-nav__notch" viewBox="0 0 134.16 400" preserveAspectRatio="xMidYMin slice" focusable="false">
				<path fill="currentColor" d="M0 0A20 20 0 0 1 19.17 14.29A50 50 0 0 0 114.99 14.29A20 20 0 0 1 134.16 0V400H0Z" />
			</svg>
		</div>

		<label
			class="bottom-nav__item bottom-nav__item--shop<?php echo $drbotax_shop_current ? ' is-current' : ''; ?>"
			for="drbotax-bottom-shop"
			aria-controls="drbotax-bottom-sheet"
			aria-expanded="false"
			<?php echo $drbotax_shop_current ? 'aria-current="page"' : ''; ?>
		>
			<span class="bottom-nav__glyph">
				<span class="bottom-nav__icon icon-Storefront" aria-hidden="true"></span>
			</span>
			<span class="bottom-nav__label"><?php esc_html_e( 'Shop', 'drbotax' ); ?></span>
		</label>

		<?php if ( is_string( $drbotax_cart_url ) && '' !== $drbotax_cart_url ) : ?>
			<a
				class="bottom-nav__item bottom-nav__item--cart<?php echo $drbotax_cart_current ? ' is-current' : ''; ?>"
				href="<?php echo esc_url( $drbotax_cart_url ); ?>"
				aria-label="<?php echo esc_attr( drbotax_cart_label() ); ?>"
				<?php echo $drbotax_cart_current ? 'aria-current="page"' : ''; ?>
			>
				<span class="bottom-nav__glyph">
					<span class="bottom-nav__icon icon-ShoppingCart" aria-hidden="true"></span>
					<?php if ( $drbotax_cart_count > 0 ) : ?>
						<span class="bottom-nav__count"><?php echo esc_html( (string) $drbotax_cart_count ); ?></span>
					<?php endif; ?>
				</span>
				<span class="bottom-nav__label"><?php esc_html_e( 'Cart', 'drbotax' ); ?></span>
			</a>
		<?php else : ?>
			<span class="bottom-nav__item bottom-nav__item--cart">
				<span class="bottom-nav__glyph">
					<span class="bottom-nav__icon icon-ShoppingCart" aria-hidden="true"></span>
				</span>
				<span class="bottom-nav__label"><?php esc_html_e( 'Cart', 'drbotax' ); ?></span>
			</span>
		<?php endif; ?>

		<a
			class="bottom-nav__logo<?php echo is_front_page() ? ' is-current' : ''; ?>"
			href="<?php echo esc_url( home_url( '/' ) ); ?>"
			rel="home"
			aria-label="<?php echo esc_attr( $drbotax_home_label ); ?>"
			<?php echo is_front_page() ? 'aria-current="page"' : ''; ?>
		>
			<?php if ( $drbotax_logo_id ) : ?>
				<?php
				echo wp_get_attachment_image(
					$drbotax_logo_id,
					'full',
					false,
					array(
						'class' => 'bottom-nav__logo-img',
						'alt'   => '',
					)
				);
				?>
			<?php else : ?>
				<img
					class="bottom-nav__logo-img"
					src="<?php echo esc_url( drbotax_default_logo_url() ); ?>"
					alt=""
					width="1024"
					height="460"
					decoding="async"
				>
			<?php endif; ?>
		</a>

		<a
			class="bottom-nav__item bottom-nav__item--account<?php echo $drbotax_account_current ? ' is-current' : ''; ?>"
			href="<?php echo esc_url( $drbotax_account_url ); ?>"
			<?php echo $drbotax_account_current ? 'aria-current="page"' : ''; ?>
		>
			<span class="bottom-nav__glyph">
				<span class="bottom-nav__icon icon-User" aria-hidden="true"></span>
			</span>
			<span class="bottom-nav__label"><?php esc_html_e( 'Account', 'drbotax' ); ?></span>
		</a>

		<?php if ( '' !== $drbotax_support_url ) : ?>
			<a class="bottom-nav__item bottom-nav__item--support" href="<?php echo esc_url( $drbotax_support_url ); ?>">
				<span class="bottom-nav__glyph">
					<span class="bottom-nav__icon icon-Headset" aria-hidden="true"></span>
				</span>
				<span class="bottom-nav__label"><?php esc_html_e( 'Support', 'drbotax' ); ?></span>
			</a>
		<?php else : ?>
			<span class="bottom-nav__item bottom-nav__item--support">
				<span class="bottom-nav__glyph">
					<span class="bottom-nav__icon icon-Headset" aria-hidden="true"></span>
				</span>
				<span class="bottom-nav__label"><?php esc_html_e( 'Support', 'drbotax' ); ?></span>
			</span>
		<?php endif; ?>
	</div>
</nav>
