<?php
/**
 * WooCommerce product category tree for the mega menu.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Transient key for the cached category tree.
 */
define( 'DRBOTAX_PRODUCT_CAT_TREE_TRANSIENT', 'drbotax_product_cat_tree_v3' );

add_action( 'created_product_cat', 'drbotax_flush_product_category_tree' );
add_action( 'edited_product_cat', 'drbotax_flush_product_category_tree' );
add_action( 'delete_product_cat', 'drbotax_flush_product_category_tree' );
add_action( 'wp_update_nav_menu', 'drbotax_flush_product_category_tree' );
add_filter( 'walker_nav_menu_start_el', 'drbotax_nav_mega_menu_item', 10, 4 );

/**
 * Drop the cached product category tree.
 */
function drbotax_flush_product_category_tree() {
	delete_transient( DRBOTAX_PRODUCT_CAT_TREE_TRANSIENT );
}

/**
 * Nested product_cat tree for shop filters and taxonomy fallbacks.
 *
 * @return array<int, array{term: WP_Term, thumbnail_id: int, home_image_id: int, children: array<int, mixed>}>
 */
function drbotax_get_product_category_tree() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$cached = get_transient( DRBOTAX_PRODUCT_CAT_TREE_TRANSIENT );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'orderby'    => 'menu_order',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		set_transient( DRBOTAX_PRODUCT_CAT_TREE_TRANSIENT, array(), HOUR_IN_SECONDS );
		return array();
	}

	$by_parent = array();

	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		if ( 'uncategorized' === $term->slug ) {
			continue;
		}

		$parent = (int) $term->parent;

		if ( ! isset( $by_parent[ $parent ] ) ) {
			$by_parent[ $parent ] = array();
		}

		$by_parent[ $parent ][] = $term;
	}

	$tree = drbotax_build_product_category_branch( $by_parent, 0 );
	set_transient( DRBOTAX_PRODUCT_CAT_TREE_TRANSIENT, $tree, HOUR_IN_SECONDS );

	return $tree;
}

/**
 * Recursively assemble category nodes for one parent.
 *
 * @param array<int, WP_Term[]> $by_parent Terms grouped by parent ID.
 * @param int                   $parent_id Parent term ID.
 * @return array<int, array{term: WP_Term, thumbnail_id: int, home_image_id: int, children: array<int, mixed>}>
 */
function drbotax_build_product_category_branch( array $by_parent, $parent_id ) {
	$parent_id = absint( $parent_id );
	$branch    = array();

	if ( empty( $by_parent[ $parent_id ] ) ) {
		return $branch;
	}

	foreach ( $by_parent[ $parent_id ] as $term ) {
		$branch[] = array(
			'term'          => $term,
			'thumbnail_id'  => absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) ),
			'home_image_id' => absint( get_term_meta( $term->term_id, DRBOTAX_HOME_IMAGE_META_KEY, true ) ),
			'children'      => drbotax_build_product_category_branch( $by_parent, (int) $term->term_id ),
		);
	}

	return $branch;
}

/**
 * Index category tree nodes by term ID.
 *
 * @param array<int, array{term: WP_Term, thumbnail_id: int, home_image_id: int, children: array<int, mixed>}> $nodes Tree nodes.
 * @return array<int, array{term: WP_Term, thumbnail_id: int, home_image_id: int, children: array<int, mixed>}>
 */
function drbotax_index_product_category_nodes( array $nodes ) {
	$indexed = array();

	foreach ( $nodes as $node ) {
		if ( empty( $node['term'] ) || ! $node['term'] instanceof WP_Term ) {
			continue;
		}

		$term_id             = (int) $node['term']->term_id;
		$indexed[ $term_id ] = $node;

		if ( empty( $node['children'] ) || ! is_array( $node['children'] ) ) {
			continue;
		}

		$indexed += drbotax_index_product_category_nodes( $node['children'] );
	}

	return $indexed;
}

/**
 * Primary menu object ID for the assigned location.
 *
 * @return int
 */
function drbotax_get_primary_nav_menu_id() {
	$locations = get_nav_menu_locations();

	if ( empty( $locations['primary'] ) ) {
		return 0;
	}

	return absint( $locations['primary'] );
}

/**
 * First Primary menu item marked with the drbotax-mega class.
 *
 * @return int
 */
function drbotax_get_primary_mega_menu_item_id() {
	$menu_id = drbotax_get_primary_nav_menu_id();

	if ( ! $menu_id ) {
		return 0;
	}

	$items = wp_get_nav_menu_items( $menu_id );

	if ( ! is_array( $items ) ) {
		return 0;
	}

	foreach ( $items as $item ) {
		if ( ! $item instanceof WP_Post ) {
			continue;
		}

		$classes = is_array( $item->classes ) ? $item->classes : array();

		if ( in_array( 'drbotax-mega', $classes, true ) ) {
			return (int) $item->ID;
		}
	}

	return 0;
}

/**
 * Group nav menu items by parent menu item ID.
 *
 * @param int $menu_id Nav menu term ID.
 * @return array<int, WP_Post[]>
 */
function drbotax_get_nav_items_by_parent( $menu_id ) {
	$menu_id = absint( $menu_id );

	if ( ! $menu_id ) {
		return array();
	}

	$items = wp_get_nav_menu_items( $menu_id );

	if ( ! is_array( $items ) ) {
		return array();
	}

	$by_parent = array();

	foreach ( $items as $item ) {
		if ( ! $item instanceof WP_Post ) {
			continue;
		}

		$parent = (int) $item->menu_item_parent;

		if ( ! isset( $by_parent[ $parent ] ) ) {
			$by_parent[ $parent ] = array();
		}

		$by_parent[ $parent ][] = $item;
	}

	return $by_parent;
}

/**
 * Product category term IDs under a menu branch, in Appearance → Menus order.
 *
 * @param int                   $menu_parent_id Parent menu item ID (0 = top level).
 * @param array<int, WP_Post[]> $items_by_parent Menu items grouped by parent.
 * @return int[]
 */
function drbotax_collect_nav_product_cat_term_ids( $menu_parent_id, array $items_by_parent ) {
	$menu_parent_id = absint( $menu_parent_id );
	$term_ids       = array();

	if ( empty( $items_by_parent[ $menu_parent_id ] ) ) {
		return $term_ids;
	}

	foreach ( $items_by_parent[ $menu_parent_id ] as $item ) {
		if ( ! $item instanceof WP_Post ) {
			continue;
		}

		if ( 'product_cat' === $item->object ) {
			$term_ids[] = absint( $item->object_id );
		}

		$term_ids = array_merge(
			$term_ids,
			drbotax_collect_nav_product_cat_term_ids( (int) $item->ID, $items_by_parent )
		);
	}

	return $term_ids;
}

/**
 * Reorder a node's taxonomy children using nav menu term order when available.
 *
 * @param array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}            $node            Category node.
 * @param int[]                                                                           $ordered_term_ids Term IDs in menu order.
 * @param array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}> $nodes_by_term   Nodes by term ID.
 * @return array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}
 */
function drbotax_apply_nav_order_to_category_node( array $node, array $ordered_term_ids, array $nodes_by_term ) {
	if ( empty( $node['children'] ) || ! is_array( $node['children'] ) ) {
		return $node;
	}

	$children_by_id = array();

	foreach ( $node['children'] as $child ) {
		if ( empty( $child['term'] ) || ! $child['term'] instanceof WP_Term ) {
			continue;
		}

		$children_by_id[ (int) $child['term']->term_id ] = $child;
	}

	if ( empty( $children_by_id ) ) {
		return $node;
	}

	$ordered   = array();
	$remaining = $children_by_id;

	foreach ( $ordered_term_ids as $term_id ) {
		$term_id = absint( $term_id );

		if ( ! isset( $remaining[ $term_id ] ) ) {
			continue;
		}

		$child = $remaining[ $term_id ];

		if ( isset( $nodes_by_term[ $term_id ] ) ) {
			$child = $nodes_by_term[ $term_id ];
		}

		$ordered[] = drbotax_apply_nav_order_to_category_node( $child, $ordered_term_ids, $nodes_by_term );
		unset( $remaining[ $term_id ] );
	}

	foreach ( $remaining as $child ) {
		$ordered[] = drbotax_apply_nav_order_to_category_node( $child, $ordered_term_ids, $nodes_by_term );
	}

	$node['children'] = $ordered;

	return $node;
}

/**
 * Build a category branch from nav menu children, preserving menu order.
 *
 * Nested menu product categories win; otherwise taxonomy children are reordered
 * by any product_cat items that appear under this menu branch.
 *
 * @param int                                                                                 $menu_parent_id Parent menu item ID.
 * @param array<int, WP_Post[]>                                                               $items_by_parent Menu items grouped by parent.
 * @param array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}> $nodes_by_term Category nodes by term ID.
 * @return array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}>
 */
function drbotax_build_mega_menu_branch_from_nav( $menu_parent_id, array $items_by_parent, array $nodes_by_term ) {
	$menu_parent_id = absint( $menu_parent_id );
	$branch         = array();

	if ( empty( $items_by_parent[ $menu_parent_id ] ) ) {
		return $branch;
	}

	$branch_term_order = drbotax_collect_nav_product_cat_term_ids( $menu_parent_id, $items_by_parent );

	foreach ( $items_by_parent[ $menu_parent_id ] as $item ) {
		if ( ! $item instanceof WP_Post || 'product_cat' !== $item->object ) {
			continue;
		}

		$term_id = absint( $item->object_id );

		if ( ! isset( $nodes_by_term[ $term_id ] ) ) {
			continue;
		}

		$node         = $nodes_by_term[ $term_id ];
		$nav_children = drbotax_build_mega_menu_branch_from_nav( (int) $item->ID, $items_by_parent, $nodes_by_term );

		if ( ! empty( $nav_children ) ) {
			$node['children'] = $nav_children;
		} else {
			$node = drbotax_apply_nav_order_to_category_node( $node, $branch_term_order, $nodes_by_term );
		}

		$branch[] = $node;
	}

	return $branch;
}

/**
 * Category tree from a registered nav menu location.
 *
 * @param string $location Theme menu location slug.
 * @return array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}>
 */
function drbotax_get_mega_menu_tree_from_location( $location ) {
	$location  = sanitize_key( (string) $location );
	$locations = get_nav_menu_locations();

	if ( '' === $location || empty( $locations[ $location ] ) ) {
		return array();
	}

	$menu_id         = absint( $locations[ $location ] );
	$items_by_parent = drbotax_get_nav_items_by_parent( $menu_id );

	if ( empty( $items_by_parent[0] ) ) {
		return array();
	}

	$nodes_by_term = drbotax_index_product_category_nodes( drbotax_get_product_category_tree() );

	return drbotax_build_mega_menu_branch_from_nav( 0, $items_by_parent, $nodes_by_term );
}

/**
 * Mega menu category tree ordered by Appearance → Menus.
 *
 * Prefers the Mega menu categories location, then children of the Primary
 * drbotax-mega item, then the full product category taxonomy tree.
 *
 * @param int $parent_item_id Mega trigger menu item ID. Zero resolves the Primary drbotax-mega item.
 * @return array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}>
 */
function drbotax_get_mega_menu_category_tree( $parent_item_id = 0 ) {
	$tree    = drbotax_resolve_mega_menu_category_tree( $parent_item_id );
	$default = (int) get_option( 'default_product_cat', 0 );

	return $default ? drbotax_exclude_menu_category( $tree, $default ) : $tree;
}

/**
 * Hide a category while keeping its children in menu order.
 *
 * @param array $nodes   Category tree.
 * @param int   $term_id Category to hide.
 * @return array
 */
function drbotax_exclude_menu_category( array $nodes, $term_id ) {
	$visible = array();

	foreach ( $nodes as $node ) {
		$node['children'] = drbotax_exclude_menu_category( $node['children'], $term_id );

		if ( $term_id === (int) $node['term']->term_id ) {
			$visible = array_merge( $visible, $node['children'] );
			continue;
		}

		$visible[] = $node;
	}

	return $visible;
}

/**
 * Resolve the menu source before filtering categories for display.
 *
 * @param int $parent_item_id Mega trigger menu item ID.
 * @return array
 */
function drbotax_resolve_mega_menu_category_tree( $parent_item_id ) {
	$fallback           = drbotax_get_product_category_tree();
	$from_mega_location = drbotax_get_mega_menu_tree_from_location( 'mega' );

	if ( ! empty( $from_mega_location ) ) {
		return $from_mega_location;
	}

	$parent_item_id = absint( $parent_item_id );

	if ( ! $parent_item_id ) {
		$parent_item_id = drbotax_get_primary_mega_menu_item_id();
	}

	if ( ! $parent_item_id ) {
		return $fallback;
	}

	$items_by_parent = drbotax_get_nav_items_by_parent( drbotax_get_primary_nav_menu_id() );

	if ( empty( $items_by_parent[ $parent_item_id ] ) ) {
		return $fallback;
	}

	$nodes_by_term = drbotax_index_product_category_nodes( $fallback );
	$tree          = drbotax_build_mega_menu_branch_from_nav( $parent_item_id, $items_by_parent, $nodes_by_term );

	return ! empty( $tree ) ? $tree : $fallback;
}

/**
 * Top-level category links for the header menu.
 *
 * @return array<int, array{url: string, label: string}>
 */
function drbotax_get_header_category_links() {
	$links = array();
	$tree  = drbotax_get_mega_menu_category_tree();

	foreach ( $tree as $node ) {
		if ( empty( $node['term'] ) || ! $node['term'] instanceof WP_Term ) {
			continue;
		}

		$url = get_term_link( $node['term'] );

		if ( is_wp_error( $url ) ) {
			continue;
		}

		$links[] = array(
			'url'   => $url,
			'label' => $node['term']->name,
		);
	}

	return $links;
}

/**
 * Top-level product categories for the landing page carousel.
 *
 * @return array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}>
 */
function drbotax_get_home_product_categories() {
	$categories = array();
	$tree       = drbotax_get_product_category_tree();
	$default    = (int) get_option( 'default_product_cat', 0 );

	if ( $default ) {
		$tree = drbotax_exclude_menu_category( $tree, $default );
	}

	drbotax_collect_home_product_categories( $tree, $categories );

	if ( count( $categories ) < 4 ) {
		foreach ( $tree as $node ) {
			if ( empty( $node['children'] ) || ! is_array( $node['children'] ) ) {
				continue;
			}

			drbotax_collect_home_product_categories( $node['children'], $categories );
		}
	}

	return array_slice( $categories, 0, 12 );
}

/**
 * Collect unique category nodes for the landing page section.
 *
 * @param array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}> $nodes       Candidate nodes.
 * @param array<int, array{term: WP_Term, thumbnail_id: int, children: array<int, mixed>}> $categories Collected nodes.
 */
function drbotax_collect_home_product_categories( array $nodes, array &$categories ) {
	$seen_ids = array();

	foreach ( $categories as $category ) {
		if ( empty( $category['term'] ) || ! $category['term'] instanceof WP_Term ) {
			continue;
		}

		$seen_ids[] = (int) $category['term']->term_id;
	}

	foreach ( $nodes as $node ) {
		if ( empty( $node['term'] ) || ! $node['term'] instanceof WP_Term ) {
			continue;
		}

		$term_id = (int) $node['term']->term_id;

		if ( in_array( $term_id, $seen_ids, true ) ) {
			continue;
		}

		$categories[] = $node;
		$seen_ids[]   = $term_id;
	}
}

/**
 * Append mega menu markup to Primary items marked with the drbotax-mega class.
 *
 * @param string   $item_output Item HTML.
 * @param WP_Post  $item        Menu item.
 * @param int      $depth       Depth.
 * @param stdClass $args        Menu args.
 * @return string
 */
function drbotax_nav_mega_menu_item( $item_output, $item, $depth, $args ) {
	if ( 0 !== (int) $depth ) {
		return $item_output;
	}

	$location = isset( $args->theme_location ) ? (string) $args->theme_location : '';

	if ( 'primary' !== $location || ! $item instanceof WP_Post ) {
		return $item_output;
	}

	$classes = is_array( $item->classes ) ? $item->classes : array();

	if ( ! in_array( 'drbotax-mega', $classes, true ) ) {
		return $item_output;
	}

	ob_start();
	get_template_part(
		'template-parts/header/mega-menu',
		null,
		array(
			'parent_item_id' => (int) $item->ID,
		)
	);
	$mega = ob_get_clean();

	if ( ! is_string( $mega ) || '' === $mega ) {
		return $item_output;
	}

	return $item_output . $mega;
}
