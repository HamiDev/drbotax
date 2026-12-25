<?php
/**
 * SEO and GEO document head helpers.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', 'drbotax_seo_meta_description', 1 );
add_filter( 'wp_robots', 'drbotax_seo_robots' );
add_action( 'wp_head', 'drbotax_seo_canonical_link', 1 );
add_action( 'wp_head', 'drbotax_seo_social_tags', 5 );
add_action( 'wp_head', 'drbotax_seo_json_ld', 20 );

/**
 * Whether the current view should stay out of search indexes.
 *
 * @return bool
 */
function drbotax_seo_is_noindex_view() {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return true;
	}

	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return true;
	}

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return true;
	}

	return false;
}

/**
 * Plain-text meta description for the current view.
 *
 * @return string
 */
function drbotax_seo_get_description() {
	$description = '';

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );

		if ( $product instanceof WC_Product ) {
			$description = $product->get_short_description();

			if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
				$description = $product->get_description();
			}
		}
	} elseif ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$description = $term->description;
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();

		if ( $post instanceof WP_Post ) {
			$description = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
		}
	} elseif ( is_front_page() ) {
		$description = (string) drbotax_mod( 'footer_about' );
	}

	if ( '' === trim( wp_strip_all_tags( (string) $description ) ) ) {
		$description = get_bloginfo( 'description', 'display' );
	}

	$description = wp_strip_all_tags( (string) $description );
	$description = preg_replace( '/\s+/u', ' ', $description );
	$description = trim( (string) $description );

	if ( function_exists( 'mb_substr' ) ) {
		return mb_substr( $description, 0, 160 );
	}

	return substr( $description, 0, 160 );
}

/**
 * Print a unique meta description when one can be built.
 */
function drbotax_seo_meta_description() {
	if ( drbotax_seo_is_noindex_view() ) {
		return;
	}

	$description = drbotax_seo_get_description();

	if ( '' === $description ) {
		return;
	}

	printf(
		'<meta name="description" content="%s">' . "\n",
		esc_attr( $description )
	);
}

/**
 * Keep cart, checkout, and account out of public indexes.
 *
 * @param array<string, bool|string> $robots Robots directives.
 * @return array<string, bool|string>
 */
function drbotax_seo_robots( $robots ) {
	if ( ! is_array( $robots ) ) {
		$robots = array();
	}

	if ( ! drbotax_seo_is_noindex_view() ) {
		return $robots;
	}

	$robots['noindex'] = true;
	$robots['nofollow'] = true;

	unset( $robots['index'], $robots['follow'] );

	return $robots;
}

/**
 * Absolute URL for the primary share image.
 *
 * @return string
 */
function drbotax_seo_share_image_url() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );

		if ( $product instanceof WC_Product ) {
			$image_id = $product->get_image_id();

			if ( $image_id ) {
				$url = wp_get_attachment_image_url( $image_id, 'large' );

				if ( is_string( $url ) && '' !== $url ) {
					return $url;
				}
			}
		}
	}

	if ( is_singular() && has_post_thumbnail() ) {
		$url = get_the_post_thumbnail_url( null, 'large' );

		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	if ( is_front_page() && function_exists( 'drbotax_get_banner_slides' ) ) {
		$slides = drbotax_get_banner_slides();

		if ( ! empty( $slides[0]['desktop'] ) ) {
			return $slides[0]['desktop'];
		}
	}

	$logo_id = absint( get_theme_mod( 'custom_logo' ) );

	if ( $logo_id ) {
		$url = wp_get_attachment_image_url( $logo_id, 'full' );

		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	return drbotax_default_logo_url();
}

/**
 * Current document title without the site name suffix for OG.
 *
 * @return string
 */
function drbotax_seo_social_title() {
	$title = wp_get_document_title();

	return is_string( $title ) ? $title : drbotax_site_name();
}

/**
 * Print a canonical link on shop and taxonomy views WordPress skips.
 */
function drbotax_seo_canonical_link() {
	if ( is_singular() || drbotax_seo_is_noindex_view() ) {
		return;
	}

	$needs_canonical = is_front_page()
		|| ( function_exists( 'is_shop' ) && is_shop() )
		|| ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() );

	if ( ! $needs_canonical ) {
		return;
	}

	printf(
		'<link rel="canonical" href="%s">' . "\n",
		esc_url( drbotax_seo_canonical_url() )
	);
}

/**
 * Canonical URL for social tags and schema ids.
 *
 * @return string
 */
function drbotax_seo_canonical_url() {
	if ( is_singular() && function_exists( 'wp_get_canonical_url' ) ) {
		$url = wp_get_canonical_url();

		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	if ( is_front_page() ) {
		return home_url( '/' );
	}

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$shop = get_permalink( wc_get_page_id( 'shop' ) );

		if ( is_string( $shop ) && '' !== $shop ) {
			return $shop;
		}
	}

	if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );

			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}

	return home_url( '/' );
}

/**
 * Open Graph and Twitter Card tags that match the visible page.
 */
function drbotax_seo_social_tags() {
	if ( drbotax_seo_is_noindex_view() || is_feed() ) {
		return;
	}

	$title       = drbotax_seo_social_title();
	$description = drbotax_seo_get_description();
	$url         = drbotax_seo_canonical_url();
	$image       = drbotax_seo_share_image_url();
	$type        = ( function_exists( 'is_product' ) && is_product() ) || is_singular() ? 'article' : 'website';

	$tags = array(
		'og:locale'      => get_locale(),
		'og:type'        => $type,
		'og:site_name'   => drbotax_site_name(),
		'og:title'       => $title,
		'og:url'         => $url,
		'og:image'       => $image,
		'twitter:card'   => 'summary_large_image',
		'twitter:title'  => $title,
		'twitter:image'  => $image,
	);

	if ( '' !== $description ) {
		$tags['og:description']      = $description;
		$tags['twitter:description'] = $description;
	}

	foreach ( $tags as $property => $content ) {
		if ( '' === $content ) {
			continue;
		}

		$attr = 0 === strpos( $property, 'twitter:' ) ? 'name' : 'property';

		printf(
			'<meta %1$s="%2$s" content="%3$s">' . "\n",
			esc_attr( $attr ),
			esc_attr( $property ),
			esc_attr( $content )
		);
	}
}

/**
 * Logo URL for Organization schema.
 *
 * @return string
 */
function drbotax_seo_organization_logo() {
	$logo_id = absint( get_theme_mod( 'custom_logo' ) );

	if ( $logo_id ) {
		$url = wp_get_attachment_image_url( $logo_id, 'full' );

		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	return drbotax_default_logo_url();
}

/**
 * Public social profile URLs for sameAs.
 *
 * @return string[]
 */
function drbotax_seo_same_as() {
	$same_as = array();

	foreach ( drbotax_social_links() as $link ) {
		$url = isset( $link['url'] ) ? esc_url_raw( (string) $link['url'] ) : '';

		if ( '' !== $url ) {
			$same_as[] = $url;
		}
	}

	return array_values( array_unique( $same_as ) );
}

/**
 * Sitewide Organization and WebSite nodes.
 *
 * @return array<int, array<string, mixed>>
 */
function drbotax_seo_site_graph() {
	$home = home_url( '/' );
	$org  = array(
		'@type' => 'Organization',
		'@id'   => $home . '#organization',
		'name'  => drbotax_site_name(),
		'url'   => $home,
		'logo'  => array(
			'@type' => 'ImageObject',
			'url'   => drbotax_seo_organization_logo(),
		),
	);

	$same_as = drbotax_seo_same_as();

	if ( ! empty( $same_as ) ) {
		$org['sameAs'] = $same_as;
	}

	$website = array(
		'@type'     => 'WebSite',
		'@id'       => $home . '#website',
		'url'       => $home,
		'name'      => drbotax_site_name(),
		'publisher' => array(
			'@id' => $home . '#organization',
		),
		'inLanguage' => get_bloginfo( 'language' ),
	);

	$description = drbotax_seo_get_description();

	if ( is_front_page() && '' !== $description ) {
		$website['description'] = $description;
	}

	if ( class_exists( 'WooCommerce' ) ) {
		$website['potentialAction'] = array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}&post_type=product' ),
			),
			'query-input' => 'required name=search_term_string',
		);
	}

	return array( $org, $website );
}

/**
 * BreadcrumbList for shop, taxonomy, and product views.
 *
 * @return array<string, mixed>|null
 */
function drbotax_seo_breadcrumb_graph() {
	$items = array(
		array(
			'name' => drbotax_site_name(),
			'url'  => home_url( '/' ),
		),
	);

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$items[] = array(
			'name' => woocommerce_page_title( false ),
			'url'  => get_permalink( wc_get_page_id( 'shop' ) ),
		);
	} elseif ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$shop_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;

			if ( $shop_id > 0 ) {
				$items[] = array(
					'name' => get_the_title( $shop_id ),
					'url'  => get_permalink( $shop_id ),
				);
			}

			$items[] = array(
				'name' => $term->name,
				'url'  => get_term_link( $term ),
			);
		}
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );

		if ( $product instanceof WC_Product ) {
			$shop_id = wc_get_page_id( 'shop' );

			if ( $shop_id > 0 ) {
				$items[] = array(
					'name' => get_the_title( $shop_id ),
					'url'  => get_permalink( $shop_id ),
				);
			}

			$terms = get_the_terms( $product->get_id(), 'product_cat' );

			if ( is_array( $terms ) && ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				$primary = $terms[0];
				$link    = get_term_link( $primary );

				if ( ! is_wp_error( $link ) ) {
					$items[] = array(
						'name' => $primary->name,
						'url'  => $link,
					);
				}
			}

			$items[] = array(
				'name' => $product->get_name(),
				'url'  => $product->get_permalink(),
			);
		}
	} elseif ( is_singular( 'post' ) && function_exists( 'drbotax_post_breadcrumb_items' ) ) {
		$items = array();

		foreach ( drbotax_post_breadcrumb_items() as $crumb ) {
			$name = isset( $crumb['name'] ) ? (string) $crumb['name'] : '';
			$url  = isset( $crumb['url'] ) ? (string) $crumb['url'] : '';

			if ( '' === $name ) {
				continue;
			}

			if ( '' === $url ) {
				$url = get_permalink();
			}

			$items[] = array(
				'name' => $name,
				'url'  => $url,
			);
		}
	} else {
		return null;
	}

	$list = array();

	foreach ( $items as $position => $item ) {
		$url = is_string( $item['url'] ) ? $item['url'] : '';

		if ( '' === $url || is_wp_error( $url ) ) {
			continue;
		}

		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $position + 1,
			'name'     => wp_strip_all_tags( (string) $item['name'] ),
			'item'     => $url,
		);
	}

	if ( count( $list ) < 2 ) {
		return null;
	}

	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => drbotax_seo_canonical_url() . '#breadcrumb',
		'itemListElement' => $list,
	);
}

/**
 * ItemList built from WooCommerce products.
 *
 * @param WC_Product[] $products Products in display order.
 * @param string       $fragment URL fragment for the list id.
 * @param string       $name     Visible list name.
 * @return array<string, mixed>|null
 */
function drbotax_seo_product_item_list( array $products, $fragment, $name ) {
	$elements = array();

	foreach ( $products as $index => $product ) {
		if ( ! $product instanceof WC_Product ) {
			continue;
		}

		$elements[] = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'url'      => $product->get_permalink(),
			'name'     => $product->get_name(),
		);
	}

	if ( empty( $elements ) ) {
		return null;
	}

	return array(
		'@type'           => 'ItemList',
		'@id'             => home_url( '/' ) . '#' . sanitize_title( $fragment ),
		'name'            => $name,
		'itemListElement' => $elements,
	);
}

/**
 * ItemList for the homepage discounted products.
 *
 * @return array<string, mixed>|null
 */
function drbotax_seo_sale_item_list() {
	if ( ! is_front_page() || ! function_exists( 'drbotax_get_sale_products' ) ) {
		return null;
	}

	$products = drbotax_get_sale_products();

	if ( empty( $products ) ) {
		return null;
	}

	$heading = trim( (string) drbotax_mod( 'amazing_heading' ) );
	$heading = str_replace( array( "\r\n", "\r", "\n" ), ' ', $heading );

	return drbotax_seo_product_item_list(
		$products,
		'amazing-offer',
		'' !== $heading ? $heading : __( 'Amazing offer', 'drbotax' )
	);
}

/**
 * ItemList for the homepage newest products.
 *
 * @return array<string, mixed>|null
 */
function drbotax_seo_fresh_item_list() {
	if ( ! is_front_page() || ! function_exists( 'drbotax_get_fresh_products' ) ) {
		return null;
	}

	$products = drbotax_get_fresh_products();

	if ( empty( $products ) ) {
		return null;
	}

	return drbotax_seo_product_item_list(
		$products,
		'fresh-shelf',
		__( 'Fresh on the shelf', 'drbotax' )
	);
}

/**
 * CollectionPage for the shop and product taxonomies.
 *
 * @return array<string, mixed>|null
 */
function drbotax_seo_collection_page() {
	$name = '';
	$url  = '';

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$name = woocommerce_page_title( false );
		$url  = get_permalink( wc_get_page_id( 'shop' ) );
	} elseif ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$name = $term->name;
			$link = get_term_link( $term );
			$url  = is_wp_error( $link ) ? '' : $link;
		}
	} else {
		return null;
	}

	if ( '' === $name || '' === $url ) {
		return null;
	}

	$node = array(
		'@type'       => 'CollectionPage',
		'@id'         => $url . '#collection',
		'url'         => $url,
		'name'        => wp_strip_all_tags( $name ),
		'isPartOf'    => array(
			'@id' => home_url( '/' ) . '#website',
		),
		'breadcrumb'  => array(
			'@id' => drbotax_seo_canonical_url() . '#breadcrumb',
		),
	);

	$description = drbotax_seo_get_description();

	if ( '' !== $description ) {
		$node['description'] = $description;
	}

	return $node;
}

/**
 * Product Offer node when WooCommerce is not already emitting Product schema.
 *
 * @return array<string, mixed>|null
 */
function drbotax_seo_product_graph() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return null;
	}

	// WooCommerce already prints Product JSON-LD when its structured data class is loaded.
	if ( class_exists( 'WC_Structured_Data' ) ) {
		return null;
	}

	$product = wc_get_product( get_queried_object_id() );

	if ( ! $product instanceof WC_Product ) {
		return null;
	}

	$availability = $product->is_in_stock()
		? 'https://schema.org/InStock'
		: 'https://schema.org/OutOfStock';

	if ( $product->is_on_backorder() ) {
		$availability = 'https://schema.org/BackOrder';
	}

	$offer = array(
		'@type'         => 'Offer',
		'url'           => $product->get_permalink(),
		'priceCurrency' => get_woocommerce_currency(),
		'availability'  => $availability,
	);

	$price = $product->get_price();

	if ( '' !== $price && null !== $price ) {
		$offer['price'] = (string) $price;
	}

	$node = array(
		'@type'       => 'Product',
		'@id'         => $product->get_permalink() . '#product',
		'name'        => $product->get_name(),
		'url'         => $product->get_permalink(),
		'sku'         => $product->get_sku(),
		'description' => drbotax_seo_get_description(),
		'offers'      => $offer,
	);

	$image_id = $product->get_image_id();

	if ( $image_id ) {
		$image = wp_get_attachment_image_url( $image_id, 'large' );

		if ( is_string( $image ) && '' !== $image ) {
			$node['image'] = $image;
		}
	}

	if ( '' === $node['sku'] ) {
		unset( $node['sku'] );
	}

	return $node;
}

/**
 * BlogPosting node for a single journal article.
 *
 * @return array<string, mixed>|null
 */
function drbotax_seo_article_graph() {
	if ( ! is_singular( 'post' ) ) {
		return null;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post ) {
		return null;
	}

	$node = array(
		'@type'            => 'BlogPosting',
		'@id'              => drbotax_seo_canonical_url() . '#article',
		'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
		'datePublished'    => get_post_time( DATE_W3C, true, $post ),
		'dateModified'     => get_post_modified_time( DATE_W3C, true, $post ),
		'mainEntityOfPage' => drbotax_seo_canonical_url(),
		'author'           => array(
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', (int) $post->post_author ),
		),
		'publisher'        => array(
			'@id' => home_url( '/' ) . '#organization',
		),
	);

	$description = drbotax_seo_get_description();

	if ( '' !== $description ) {
		$node['description'] = $description;
	}

	if ( has_post_thumbnail( $post ) ) {
		$image = get_the_post_thumbnail_url( $post, 'large' );

		if ( is_string( $image ) && '' !== $image ) {
			$node['image'] = $image;
		}
	}

	return $node;
}

/**
 * Print one JSON-LD graph for the current view.
 */
function drbotax_seo_json_ld() {
	if ( is_admin() || is_feed() || drbotax_seo_is_noindex_view() ) {
		return;
	}

	$graph = drbotax_seo_site_graph();

	$breadcrumb = drbotax_seo_breadcrumb_graph();
	if ( null !== $breadcrumb ) {
		$graph[] = $breadcrumb;
	}

	$sale_offers = drbotax_seo_sale_item_list();
	if ( null !== $sale_offers ) {
		$graph[] = $sale_offers;
	}

	$fresh_products = drbotax_seo_fresh_item_list();
	if ( null !== $fresh_products ) {
		$graph[] = $fresh_products;
	}

	$collection = drbotax_seo_collection_page();
	if ( null !== $collection ) {
		$graph[] = $collection;
	}

	$product = drbotax_seo_product_graph();
	if ( null !== $product ) {
		$graph[] = $product;
	}

	$article = drbotax_seo_article_graph();
	if ( null !== $article ) {
		$graph[] = $article;
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	$json = wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );

	if ( ! is_string( $json ) || '' === $json ) {
		return;
	}

	echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-LD from wp_json_encode().
}
