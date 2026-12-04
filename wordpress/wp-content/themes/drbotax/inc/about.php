<?php
/**
 * About page creation and menu links.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'drbotax_maybe_create_about_page', 20 );
add_filter( 'wp_nav_menu_objects', 'drbotax_append_about_menu_item', 10, 2 );

/**
 * About page title.
 *
 * @return string
 */
function drbotax_about_page_title() {
	return 'درباره ما';
}

/**
 * About page slug.
 *
 * @return string
 */
function drbotax_about_page_slug() {
	return 'about-us';
}

/**
 * About page content.
 *
 * @return string
 */
function drbotax_about_page_content() {
	return implode(
		"\n\n",
		array(
			'<!-- wp:paragraph {"className":"about-page__lead"} -->',
			'<p class="about-page__lead">در Drbotax باور داریم روتین زیبایی وقتی ارزشمند است که انتخاب آن ساده، آگاهانه و متناسب با نیاز واقعی شما باشد. به همین دلیل مجموعه ما با تمرکز بر محصولات آرایشی، مراقبت پوست و مراقبت مو شکل گرفته تا هر خرید، دقیق و مطمئن باشد.</p>',
			'<!-- /wp:paragraph -->',
			'<!-- wp:columns {"className":"about-page__highlights"} -->',
			'<div class="wp-block-columns about-page__highlights"><!-- wp:column -->',
			'<div class="wp-block-column"><!-- wp:heading {"level":2} -->',
			'<h2>انتخاب با دقت</h2>',
			'<!-- /wp:heading -->',
			'<!-- wp:paragraph -->',
			'<p>محصولات فروشگاه بر اساس کیفیت فرمول، کاربرد روزمره، اصالت برند و تجربه مصرف انتخاب می‌شوند تا میان گزینه‌های زیاد، انتخاب برای شما روشن‌تر باشد.</p>',
			'<!-- /wp:paragraph --></div>',
			'<!-- /wp:column -->',
			'<!-- wp:column -->',
			'<div class="wp-block-column"><!-- wp:heading {"level":2} -->',
			'<h2>خرید آرام و شفاف</h2>',
			'<!-- /wp:heading -->',
			'<!-- wp:paragraph -->',
			'<p>ما تلاش می‌کنیم اطلاعات هر محصول، از کاربرد و بافت تا قیمت و موجودی، واضح و قابل مقایسه باشد تا مسیر انتخاب تا سفارش کوتاه و بدون ابهام بماند.</p>',
			'<!-- /wp:paragraph --></div>',
			'<!-- /wp:column -->',
			'<!-- wp:column -->',
			'<div class="wp-block-column"><!-- wp:heading {"level":2} -->',
			'<h2>همراهی پس از خرید</h2>',
			'<!-- /wp:heading -->',
			'<!-- wp:paragraph -->',
			'<p>پشتیبانی فروشگاه برای پاسخ‌گویی درباره سفارش، موجودی و انتخاب بهتر در کنار شماست تا تجربه خرید فقط به ثبت سفارش محدود نشود.</p>',
			'<!-- /wp:paragraph --></div>',
			'<!-- /wp:column --></div>',
			'<!-- /wp:columns -->',
			'<!-- wp:group {"className":"about-page__section"} -->',
			'<div class="wp-block-group about-page__section"><!-- wp:heading {"level":2} -->',
			'<h2>فلسفه ما در انتخاب محصولات</h2>',
			'<!-- /wp:heading -->',
			'<!-- wp:paragraph -->',
			'<p>در فروش آنلاین محصولات زیبایی، اعتماد از جزئیات ساخته می‌شود. ما سعی کرده‌ایم مجموعه‌ای فراهم کنیم که در آن محصولات مراقبتی و آرایشی با نگاه کاربردی کنار هم قرار بگیرند؛ محصولاتی که بتوانند در استفاده روزانه جای خود را پیدا کنند، نه فقط در ویترین انتخاب‌ها.</p>',
			'<!-- /wp:paragraph -->',
			'<!-- wp:paragraph -->',
			'<p>برای ما مهم است که هر محصول، توضیح روشن، تصویر مناسب و جایگاه مشخصی در روتین شما داشته باشد. به همین خاطر تمرکزمان بر ارائه تجربه‌ای است که در آن کیفیت، سادگی و حس خوب خرید همزمان حفظ شود.</p>',
			'<!-- /wp:paragraph --></div>',
			'<!-- /wp:group -->',
			'<!-- wp:group {"className":"about-page__section"} -->',
			'<div class="wp-block-group about-page__section"><!-- wp:heading {"level":2} -->',
			'<h2>چه چیزهایی برای ما مهم است</h2>',
			'<!-- /wp:heading -->',
			'<!-- wp:list {"className":"about-page__list"} -->',
			'<ul class="about-page__list"><li>ارائه محصولات زیبایی و مراقبتی با اطلاعات روشن و کاربردی</li><li>حفظ تنوعی متعادل برای نیازهای مختلف پوست، مو و آرایش روزانه</li><li>توجه به اصالت، کیفیت ارائه و تجربه مطمئن خرید آنلاین</li><li>پشتیبانی پاسخ‌گو برای همراهی در مسیر انتخاب و سفارش</li></ul>',
			'<!-- /wp:list --></div>',
			'<!-- /wp:group -->',
			'<!-- wp:group {"className":"about-page__section about-page__section--accent"} -->',
			'<div class="wp-block-group about-page__section about-page__section--accent"><!-- wp:heading {"level":2} -->',
			'<h2>تعهد ما به تجربه شما</h2>',
			'<!-- /wp:heading -->',
			'<!-- wp:paragraph -->',
			'<p>هدف ما این است که Drbotax برای شما فقط یک فروشگاه نباشد، بلکه مرجعی خوش‌سلیقه و قابل اعتماد برای انتخاب محصولات آرایشی و بهداشتی باشد. ما با دقت روی کیفیت ارائه، نظم سفارش‌ها و تجربه آرام خرید کار می‌کنیم تا هر بار بازگشت به فروشگاه، آشنا و رضایت‌بخش باشد.</p>',
			'<!-- /wp:paragraph --></div>',
			'<!-- /wp:group -->',
		)
	);
}

/**
 * About page ID.
 *
 * @return int
 */
function drbotax_get_about_page_id() {
	$page = get_page_by_path( drbotax_about_page_slug(), OBJECT, 'page' );

	return $page instanceof WP_Post ? (int) $page->ID : 0;
}

/**
 * About page URL.
 *
 * @return string
 */
function drbotax_get_about_page_url() {
	$page_id = drbotax_get_about_page_id();

	if ( $page_id > 0 ) {
		$url = get_permalink( $page_id );

		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	return home_url( '/' . drbotax_about_page_slug() . '/' );
}

/**
 * Ensure the About page exists and uses the dedicated template.
 */
function drbotax_maybe_create_about_page() {
	$page_id = drbotax_get_about_page_id();

	if ( $page_id > 0 ) {
		if ( 'page-about-us.php' !== get_page_template_slug( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-about-us.php' );
		}

		return;
	}

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => drbotax_about_page_title(),
			'post_name'    => drbotax_about_page_slug(),
			'post_content' => drbotax_about_page_content(),
		),
		true
	);

	if ( is_wp_error( $page_id ) || ! $page_id ) {
		return;
	}

	update_post_meta( $page_id, '_wp_page_template', 'page-about-us.php' );
}

/**
 * Fallback footer links when no menu is assigned.
 *
 * @param string $location Theme location.
 * @return array<int, array{title: string, url: string}>
 */
function drbotax_footer_fallback_links( $location ) {
	$location = sanitize_key( (string) $location );

	if ( 'footer_care' !== $location ) {
		return array();
	}

	return array(
		array(
			'title' => drbotax_about_page_title(),
			'url'   => drbotax_get_about_page_url(),
		),
	);
}

/**
 * Append the About page to selected menu locations when missing.
 *
 * @param array<int, object> $items Menu items.
 * @param stdClass           $args  Menu arguments.
 * @return array<int, object>
 */
function drbotax_append_about_menu_item( $items, $args ) {
	$location = isset( $args->theme_location ) ? sanitize_key( (string) $args->theme_location ) : '';

	if ( ! in_array( $location, array( 'primary', 'footer_care' ), true ) ) {
		return $items;
	}

	$page_id = drbotax_get_about_page_id();
	$url     = drbotax_get_about_page_url();

	foreach ( $items as $item ) {
		$item_url = isset( $item->url ) ? trailingslashit( (string) $item->url ) : '';

		if ( isset( $item->object_id ) && (int) $item->object_id === $page_id ) {
			return $items;
		}

		if ( '' !== $item_url && trailingslashit( $url ) === $item_url ) {
			return $items;
		}
	}

	$items[] = (object) array(
		'ID'               => 0,
		'db_id'            => 0,
		'menu_item_parent' => 0,
		'object_id'        => $page_id,
		'object'           => 'page',
		'type'             => 'post_type',
		'type_label'       => __( 'Page', 'drbotax' ),
		'title'            => drbotax_about_page_title(),
		'url'              => $url,
		'target'           => '',
		'attr_title'       => '',
		'description'      => '',
		'classes'          => array( 'menu-item', 'menu-item-drbotax-about' ),
		'xfn'              => '',
		'status'           => 'publish',
		'current'          => $page_id > 0 && is_page( $page_id ),
		'current_item_ancestor' => false,
		'current_item_parent'   => false,
	);

	return $items;
}
