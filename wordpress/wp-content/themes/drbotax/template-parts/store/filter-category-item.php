<?php
/**
 * Single product category filter row, with nested children.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_args    = isset( $args ) && is_array( $args ) ? $args : array();
$drbotax_node    = isset( $drbotax_args['node'] ) && is_array( $drbotax_args['node'] ) ? $drbotax_args['node'] : array();
$drbotax_current = isset( $drbotax_args['current'] ) ? $drbotax_args['current'] : null;
$drbotax_term    = isset( $drbotax_node['term'] ) ? $drbotax_node['term'] : null;
$drbotax_children = isset( $drbotax_node['children'] ) && is_array( $drbotax_node['children'] )
	? $drbotax_node['children']
	: array();

if ( ! $drbotax_term instanceof WP_Term ) {
	return;
}

$drbotax_cat_link = get_term_link( $drbotax_term );

if ( is_wp_error( $drbotax_cat_link ) ) {
	return;
}

$drbotax_is_current = $drbotax_current instanceof WP_Term
	&& 'product_cat' === $drbotax_current->taxonomy
	&& (int) $drbotax_current->term_id === (int) $drbotax_term->term_id;
?>
<li>
	<a
		class="shop-filters__option<?php echo $drbotax_is_current ? ' is-active' : ''; ?>"
		href="<?php echo esc_url( $drbotax_cat_link ); ?>"
		<?php echo $drbotax_is_current ? ' aria-current="page"' : ''; ?>
	>
		<span class="shop-filters__check" aria-hidden="true"></span>
		<span class="shop-filters__option-label"><?php echo esc_html( $drbotax_term->name ); ?></span>
	</a>
	<?php
	if ( ! empty( $drbotax_children ) ) {
		get_template_part(
			'template-parts/store/filter-categories',
			null,
			array(
				'nodes'   => $drbotax_children,
				'current' => $drbotax_current,
				'nested'  => true,
			)
		);
	}
	?>
</li>
