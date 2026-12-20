<?php
/**
 * Single product category filter row, with nested children.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_args     = isset( $args ) && is_array( $args ) ? $args : array();
$drbotax_node     = isset( $drbotax_args['node'] ) && is_array( $drbotax_args['node'] ) ? $drbotax_args['node'] : array();
$drbotax_context  = isset( $drbotax_args['context'] ) ? (string) $drbotax_args['context'] : 'aside';
$drbotax_term     = isset( $drbotax_node['term'] ) ? $drbotax_node['term'] : null;
$drbotax_children = isset( $drbotax_node['children'] ) && is_array( $drbotax_node['children'] )
	? $drbotax_node['children']
	: array();

if ( ! $drbotax_term instanceof WP_Term ) {
	return;
}

$drbotax_link = function_exists( 'drbotax_shop_category_filter_link' )
	? drbotax_shop_category_filter_link( $drbotax_term )
	: array(
		'url'    => '',
		'active' => false,
	);

if ( empty( $drbotax_link['url'] ) ) {
	return;
}

$drbotax_is_active     = ! empty( $drbotax_link['active'] );
$drbotax_has_children  = ! empty( $drbotax_children );
$drbotax_is_open       = $drbotax_has_children
	&& function_exists( 'drbotax_shop_filter_category_is_open' )
	&& drbotax_shop_filter_category_is_open( $drbotax_node );
$drbotax_panel_id      = 'drbotax-filter-cat-' . (int) $drbotax_term->term_id . '-' . $drbotax_context;
$drbotax_item_class    = 'shop-filters__cat';
$drbotax_expand_label  = sprintf(
	/* translators: %s: product category name. */
	__( 'Expand %s', 'drbotax' ),
	$drbotax_term->name
);
$drbotax_collapse_label = sprintf(
	/* translators: %s: product category name. */
	__( 'Collapse %s', 'drbotax' ),
	$drbotax_term->name
);

if ( $drbotax_is_open ) {
	$drbotax_item_class .= ' is-open';
}
?>
<li class="<?php echo esc_attr( $drbotax_item_class ); ?>">
	<div class="shop-filters__cat-row">
		<a
			class="shop-filters__option<?php echo $drbotax_is_active ? ' is-active' : ''; ?>"
			href="<?php echo esc_url( $drbotax_link['url'] ); ?>"
			<?php echo $drbotax_is_active ? ' aria-current="true"' : ''; ?>
		>
			<span class="shop-filters__check" aria-hidden="true"></span>
			<span class="shop-filters__option-label"><?php echo esc_html( $drbotax_term->name ); ?></span>
		</a>
		<?php if ( $drbotax_has_children ) : ?>
			<button
				type="button"
				class="shop-filters__cat-toggle"
				data-shop-filter-cat-toggle
				aria-expanded="<?php echo $drbotax_is_open ? 'true' : 'false'; ?>"
				aria-controls="<?php echo esc_attr( $drbotax_panel_id ); ?>"
				aria-label="<?php echo esc_attr( $drbotax_is_open ? $drbotax_collapse_label : $drbotax_expand_label ); ?>"
				data-label-expand="<?php echo esc_attr( $drbotax_expand_label ); ?>"
				data-label-collapse="<?php echo esc_attr( $drbotax_collapse_label ); ?>"
			>
				<span class="icon-CaretDown" aria-hidden="true"></span>
			</button>
		<?php endif; ?>
	</div>
	<?php
	if ( $drbotax_has_children ) {
		get_template_part(
			'template-parts/store/filter-categories',
			null,
			array(
				'nodes'    => $drbotax_children,
				'context'  => $drbotax_context,
				'nested'   => true,
				'panel_id' => $drbotax_panel_id,
				'hidden'   => ! $drbotax_is_open,
			)
		);
	}
	?>
</li>
