<?php
/**
 * Small readers for landing-page templates.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'nav_menu_item_title', 'drbotax_primary_menu_item_icon', 10, 4 );

/**
 * Default full logo URL when no Customizer logo is set.
 *
 * @return string
 */
function drbotax_default_logo_url() {
	return get_template_directory_uri() . '/assets/images/DrBotax-logo-full.png';
}

/**
 * Digits for a tel: link. Persian and Arabic numerals are normalized.
 *
 * @param string $phone Display phone.
 * @return string
 */
function drbotax_tel_href( $phone ) {
	$phone = strtr(
		(string) $phone,
		array(
			'۰' => '0',
			'۱' => '1',
			'۲' => '2',
			'۳' => '3',
			'۴' => '4',
			'۵' => '5',
			'۶' => '6',
			'۷' => '7',
			'۸' => '8',
			'۹' => '9',
			'٠' => '0',
			'١' => '1',
			'٢' => '2',
			'٣' => '3',
			'٤' => '4',
			'٥' => '5',
			'٦' => '6',
			'٧' => '7',
			'٨' => '8',
			'٩' => '9',
		)
	);

	$digits = preg_replace( '/[^\d+]/', '', $phone );

	return is_string( $digits ) ? $digits : '';
}

/**
 * Whether the current view is the logged-out account login screen.
 *
 * @return bool
 */
function drbotax_is_account_login() {
	return function_exists( 'is_account_page' ) && is_account_page() && ! is_user_logged_in();
}

/**
 * Whether the current view is the logged-in My Account area.
 *
 * @return bool
 */
function drbotax_is_account() {
	return function_exists( 'is_account_page' ) && is_account_page() && is_user_logged_in();
}

/**
 * Whether a My Account nav item is the current page.
 *
 * WooCommerce misses the dashboard item when the account page is reached
 * via a plain `pagename` query (no pretty permalinks).
 *
 * @param string $endpoint Account endpoint key.
 * @return bool
 */
function drbotax_is_current_account_menu_item( $endpoint ) {
	$endpoint = sanitize_key( (string) $endpoint );

	if ( function_exists( 'wc_is_current_account_menu_item' ) && wc_is_current_account_menu_item( $endpoint ) ) {
		return true;
	}

	if ( 'dashboard' !== $endpoint || ! function_exists( 'is_account_page' ) || ! is_account_page() ) {
		return false;
	}

	global $wp;

	$menu_items = function_exists( 'wc_get_account_menu_items' ) ? wc_get_account_menu_items() : array();
	unset( $menu_items['dashboard'] );

	foreach ( array_keys( $menu_items ) as $item ) {
		if ( isset( $wp->query_vars[ $item ] ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Prepend a Phosphor icon to Primary menu item titles.
 *
 * Set CSS class `drbotax-icon-{GlyphName}` on the menu item
 * (Appearance → Menus → Screen Options → CSS Classes).
 *
 * @param string   $title The menu item title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  Menu args.
 * @param int      $depth Depth.
 * @return string
 */
function drbotax_primary_menu_item_icon( $title, $item, $args, $depth ) {
	unset( $depth );

	$location = isset( $args->theme_location ) ? (string) $args->theme_location : '';

	if ( 'primary' !== $location || ! $item instanceof WP_Post ) {
		return $title;
	}

	$classes = is_array( $item->classes ) ? $item->classes : array();
	$icon    = '';

	foreach ( $classes as $class ) {
		if ( ! is_string( $class ) || 0 !== strpos( $class, 'drbotax-icon-' ) ) {
			continue;
		}

		$stem = substr( $class, strlen( 'drbotax-icon-' ) );
		$stem = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $stem );

		if ( is_string( $stem ) && '' !== $stem ) {
			$icon = $stem;
			break;
		}
	}

	if ( '' === $icon ) {
		return $title;
	}

	return sprintf(
		'<span class="icon-%1$s" aria-hidden="true"></span>%2$s',
		esc_attr( $icon ),
		$title
	);
}

/**
 * Icon class stem for a My Account menu endpoint.
 *
 * @param string $endpoint Account endpoint key.
 * @return string Phosphor icon name without the icon- prefix.
 */
function drbotax_account_menu_icon( $endpoint ) {
	$icons = array(
		'dashboard'         => 'SquaresFour',
		'orders'            => 'Package',
		'downloads'         => 'Download',
		'edit-address'      => 'MapPin',
		'payment-methods'   => 'CreditCard',
		'edit-account'      => 'User',
		'customer-logout'   => 'SignOut',
	);

	$endpoint = sanitize_key( (string) $endpoint );

	return isset( $icons[ $endpoint ] ) ? $icons[ $endpoint ] : 'SquaresFour';
}

/**
 * Quick links shown on the account dashboard.
 *
 * @return array<int, array{endpoint: string, icon: string, title: string, text: string, url: string}>
 */
function drbotax_account_dashboard_links() {
	if ( ! function_exists( 'wc_get_account_menu_items' ) ) {
		return array();
	}

	$menu     = wc_get_account_menu_items();
	$shipping = function_exists( 'wc_shipping_enabled' ) && wc_shipping_enabled();

	$cards = array(
		array(
			'endpoint' => 'orders',
			'icon'     => 'Package',
			'title'    => isset( $menu['orders'] ) ? $menu['orders'] : __( 'Orders', 'drbotax' ),
			'text'     => __( 'View and track recent orders', 'drbotax' ),
			'url'      => wc_get_account_endpoint_url( 'orders' ),
		),
		array(
			'endpoint' => 'edit-address',
			'icon'     => 'MapPin',
			'title'    => isset( $menu['edit-address'] ) ? $menu['edit-address'] : __( 'Addresses', 'drbotax' ),
			'text'     => $shipping
				? __( 'Manage shipping and billing addresses', 'drbotax' )
				: __( 'Manage your billing address', 'drbotax' ),
			'url'      => wc_get_account_endpoint_url( 'edit-address' ),
		),
		array(
			'endpoint' => 'edit-account',
			'icon'     => 'User',
			'title'    => isset( $menu['edit-account'] ) ? $menu['edit-account'] : __( 'Account details', 'drbotax' ),
			'text'     => __( 'Update profile and password', 'drbotax' ),
			'url'      => wc_get_account_endpoint_url( 'edit-account' ),
		),
	);

	return $cards;
}

/**
 * Login page background image URL.
 *
 * @return string
 */
function drbotax_login_image_url() {
	$image_id = absint( get_theme_mod( 'drbotax_login_image', 0 ) );

	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		$url = wp_get_attachment_image_url( $image_id, 'full' );
		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	return get_template_directory_uri() . '/assets/images/login-visual.jpg';
}

/**
 * Site name with a stable fallback for empty blog names.
 *
 * @return string
 */
function drbotax_site_name() {
	$name = get_bloginfo( 'name' );

	return '' !== $name ? $name : 'Drbotax';
}

/**
 * Login panel heading. Empty Customizer title welcomes by site name.
 *
 * @return string
 */
function drbotax_login_title() {
	$title = trim( (string) drbotax_mod( 'login_title' ) );

	if ( '' !== $title ) {
		return $title;
	}

	return sprintf(
		/* translators: %s: site name. */
		__( 'Welcome to %s', 'drbotax' ),
		drbotax_site_name()
	);
}

/**
 * Footer copyright line.
 *
 * @return string
 */
function drbotax_copyright_text() {
	$custom = trim( (string) get_theme_mod( 'drbotax_footer_copyright', '' ) );

	if ( '' !== $custom ) {
		return $custom;
	}

	return sprintf(
		/* translators: 1: year, 2: site name. */
		__( '© %1$s %2$s', 'drbotax' ),
		wp_date( 'Y' ),
		get_bloginfo( 'name' )
	);
}

/**
 * One footer menu column: heading, then the assigned menu.
 *
 * @param string $location Theme location.
 * @param string $title    Visible heading. Empty hides the heading.
 */
function drbotax_footer_menu( $location, $title ) {
	$location = sanitize_key( (string) $location );
	$title    = trim( (string) $title );
	$has_menu = has_nav_menu( $location );

	if ( ! $has_menu && '' === $title ) {
		return;
	}

	$label = $title;

	if ( '' === $label ) {
		$label = 'footer_care' === $location
			? __( 'Customer care', 'drbotax' )
			: __( 'Quick access', 'drbotax' );
	}

	echo '<section class="site-footer__column">';

	if ( '' !== $title ) {
		printf(
			'<h2 class="site-footer__heading">%s</h2>',
			esc_html( $title )
		);
	}

	if ( $has_menu ) {
		printf(
			'<nav class="footer-nav" aria-label="%s">',
			esc_attr( $label )
		);

		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'menu_id'        => 'footer-menu-' . $location,
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);

		echo '</nav>';
	} else {
		$fallback_links = function_exists( 'drbotax_footer_fallback_links' ) ? drbotax_footer_fallback_links( $location ) : array();

		if ( ! empty( $fallback_links ) ) {
			printf(
				'<nav class="footer-nav" aria-label="%s">',
				esc_attr( $label )
			);

			echo '<ul class="footer-menu">';

			foreach ( $fallback_links as $link ) {
				if ( empty( $link['url'] ) || empty( $link['title'] ) ) {
					continue;
				}

				printf(
					'<li class="menu-item"><a href="%1$s">%2$s</a></li>',
					esc_url( $link['url'] ),
					esc_html( $link['title'] )
				);
			}

			echo '</ul>';
			echo '</nav>';
		}
	}

	echo '</section>';
}

/**
 * Trust seals shown in the last footer column.
 *
 * @return array<int, array{src: string, alt: string, width: int, height: int}>
 */
function drbotax_footer_seals() {
	$base = get_template_directory_uri() . '/assets/images/seals/';

	return array(
		array(
			'src'    => $base . 'enamad.png',
			'alt'    => __( 'eNamad', 'drbotax' ),
			'width'  => 125,
			'height' => 136,
		),
		array(
			'src'    => $base . 'torob.png',
			'alt'    => __( 'Torob', 'drbotax' ),
			'width'  => 992,
			'height' => 1075,
		),
		array(
			'src'    => $base . 'samandehi.png',
			'alt'    => __( 'Samandehi', 'drbotax' ),
			'width'  => 200,
			'height' => 300,
		),
		array(
			'src'    => $base . 'certificate.png',
			'alt'    => __( 'Business certificate', 'drbotax' ),
			'width'  => 240,
			'height' => 360,
		),
	);
}

/**
 * Social profiles with empty URLs removed by the template.
 *
 * @return array<int, array{label: string, url: string}>
 */
function drbotax_social_links() {
	return array(
		array(
			'label' => __( 'Instagram', 'drbotax' ),
			'url'   => (string) get_theme_mod( 'drbotax_social_instagram', '' ),
		),
		array(
			'label' => __( 'Telegram', 'drbotax' ),
			'url'   => (string) get_theme_mod( 'drbotax_social_telegram', '' ),
		),
		array(
			'label' => __( 'WhatsApp', 'drbotax' ),
			'url'   => (string) get_theme_mod( 'drbotax_social_whatsapp', '' ),
		),
	);
}

/**
 * Visible shade, size, and related traits for a product card.
 *
 * @param WC_Product $product Product.
 * @return string[]
 */
function drbotax_product_visible_traits( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return array();
	}

	$traits = array();

	if ( $product->is_type( 'variation' ) ) {
		foreach ( $product->get_variation_attributes() as $attribute_key => $attribute_value ) {
			$value = is_string( $attribute_value ) ? trim( $attribute_value ) : '';

			if ( '' === $value ) {
				continue;
			}

			$traits[] = sprintf(
				/* translators: 1: attribute label, 2: attribute value. */
				__( '%1$s: %2$s', 'drbotax' ),
				wc_attribute_label( str_replace( 'attribute_', '', (string) $attribute_key ) ),
				$value
			);
		}

		return $traits;
	}

	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute instanceof WC_Product_Attribute || ! $attribute->get_visible() ) {
			continue;
		}

		$label   = wc_attribute_label( $attribute->get_name() );
		$values  = array();
		$options = $attribute->get_options();

		if ( $attribute->is_taxonomy() ) {
			$terms = wc_get_product_terms(
				$product->get_id(),
				$attribute->get_name(),
				array(
					'fields' => 'names',
				)
			);

			if ( is_array( $terms ) ) {
				$values = $terms;
			}
		} elseif ( is_array( $options ) ) {
			$values = array_map( 'strval', $options );
		}

		$values = array_values(
			array_filter(
				array_map( 'trim', $values ),
				static function ( $value ) {
					return '' !== $value;
				}
			)
		);

		if ( empty( $values ) || count( $values ) > 3 ) {
			continue;
		}

		$traits[] = sprintf(
			/* translators: 1: attribute label, 2: attribute value list. */
			__( '%1$s: %2$s', 'drbotax' ),
			$label,
			implode( ', ', $values )
		);
	}

	return $traits;
}

/**
 * Featured products, then the latest published products.
 *
 * @return WC_Product[]
 */
function drbotax_get_featured_products() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$featured = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => 4,
			'featured' => true,
			'orderby'  => 'menu_order',
			'order'    => 'ASC',
		)
	);

	if ( ! empty( $featured ) ) {
		return $featured;
	}

	return wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 4,
			'orderby' => 'date',
			'order'   => 'DESC',
		)
	);
}

/**
 * Whether the cart page is showing with no items.
 *
 * @return bool
 */
function drbotax_is_cart_empty() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return false;
	}

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return true;
	}

	return WC()->cart->is_empty();
}

/**
 * Empty cart illustration URL.
 *
 * @return string
 */
function drbotax_empty_cart_image_url() {
	$image_id = absint( get_theme_mod( 'drbotax_empty_cart_image', 0 ) );

	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		$url = wp_get_attachment_image_url( $image_id, 'full' );
		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	return get_template_directory_uri() . '/assets/images/empty-cart.png';
}

/**
 * Shop page URL, or the home URL when the shop page is missing.
 *
 * @return string
 */
function drbotax_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop = wc_get_page_permalink( 'shop' );

		if ( is_string( $shop ) && '' !== $shop ) {
			return $shop;
		}
	}

	return home_url( '/' );
}

/**
 * Theme-mod URL, or the shop when the setting is empty.
 *
 * @param string $key Theme-mod suffix.
 * @return string
 */
function drbotax_mod_url_or_shop( $key ) {
	$url = trim( (string) drbotax_mod( $key ) );

	if ( '' !== $url ) {
		return $url;
	}

	return drbotax_shop_url();
}

/**
 * Shop destination for the empty cart CTA.
 *
 * @return string
 */
function drbotax_empty_cart_shop_url() {
	$url = '';

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop = wc_get_page_permalink( 'shop' );
		if ( is_string( $shop ) && '' !== $shop ) {
			$url = $shop;
		}
	}

	/**
	 * Filter "Return To Shop" redirect URL.
	 *
	 * @since 4.6.0
	 * @param string $default_url Default URL.
	 */
	return (string) apply_filters( 'woocommerce_return_to_shop_redirect', $url ? $url : home_url( '/' ) );
}

/**
 * Number of items currently in the cart.
 *
 * @return int
 */
function drbotax_cart_count() {
	if ( ! function_exists( 'WC' ) ) {
		return 0;
	}

	$cart = WC()->cart;

	if ( ! $cart ) {
		return 0;
	}

	return absint( $cart->get_cart_contents_count() );
}

/**
 * Accessible name for the cart link.
 *
 * @return string
 */
function drbotax_cart_label() {
	$count = drbotax_cart_count();

	return sprintf(
		/* translators: %d: number of items in the cart. */
		_n( 'Cart, %d item', 'Cart, %d items', $count, 'drbotax' ),
		$count
	);
}

/**
 * Phone number used for consultant contact.
 *
 * @return string
 */
function drbotax_consultant_phone() {
	return trim( (string) drbotax_mod( 'header_phone' ) );
}

/**
 * Label shown above the consultant phone.
 *
 * @return string
 */
function drbotax_consultant_label() {
	$label = trim( (string) drbotax_mod( 'footer_consult_label' ) );

	if ( '' !== $label ) {
		return $label;
	}

	$header_label = trim( (string) drbotax_mod( 'header_phone_label' ) );

	if ( '' !== $header_label ) {
		return $header_label;
	}

	return __( 'Specialist skin and hair advice', 'drbotax' );
}

/**
 * Contact and support destination for the footer and mobile support item.
 *
 * @return string
 */
function drbotax_footer_contact_url() {
	$custom = trim( (string) drbotax_mod( 'footer_contact_url' ) );

	if ( '' !== $custom ) {
		return $custom;
	}

	$tel = drbotax_tel_href( drbotax_consultant_phone() );

	if ( '' !== $tel ) {
		return 'tel:' . $tel;
	}

	return trim( (string) get_theme_mod( 'drbotax_social_whatsapp', '' ) );
}

/**
 * Track-order destination.
 *
 * @return string
 */
function drbotax_footer_orders_url() {
	$custom = trim( (string) drbotax_mod( 'footer_orders_url' ) );

	if ( '' !== $custom ) {
		return $custom;
	}

	if ( function_exists( 'wc_get_account_endpoint_url' ) ) {
		return (string) wc_get_account_endpoint_url( 'orders' );
	}

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$account = wc_get_page_permalink( 'myaccount' );

		if ( is_string( $account ) ) {
			return $account;
		}
	}

	return '';
}

/**
 * Destination for the mobile support item.
 *
 * @return string
 */
function drbotax_support_url() {
	return drbotax_footer_contact_url();
}

/**
 * Heading for the fallback archive, search, and posts views.
 */
function drbotax_archive_heading() {
	if ( is_search() ) {
		printf(
			/* translators: %s: search query. */
			esc_html__( 'Search: %s', 'drbotax' ),
			esc_html( get_search_query() )
		);
		return;
	}

	if ( is_archive() ) {
		echo wp_kses_post( get_the_archive_title() );
		return;
	}

	esc_html_e( 'Journal', 'drbotax' );
}
