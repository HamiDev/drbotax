<?php
/**
 * Nested product category filter list.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_args     = isset( $args ) && is_array( $args ) ? $args : array();
$drbotax_nodes    = isset( $drbotax_args['nodes'] ) && is_array( $drbotax_args['nodes'] ) ? $drbotax_args['nodes'] : array();
$drbotax_nested   = ! empty( $drbotax_args['nested'] );
$drbotax_hidden   = ! empty( $drbotax_args['hidden'] );
$drbotax_context  = isset( $drbotax_args['context'] ) ? (string) $drbotax_args['context'] : 'aside';
$drbotax_panel_id = isset( $drbotax_args['panel_id'] ) ? (string) $drbotax_args['panel_id'] : '';

if ( empty( $drbotax_nodes ) ) {
	return;
}

$drbotax_list_class = 'shop-filters__list';

if ( $drbotax_nested ) {
	$drbotax_list_class .= ' shop-filters__list--nested';
}
?>
<ul
	class="<?php echo esc_attr( $drbotax_list_class ); ?>"
	<?php echo '' !== $drbotax_panel_id ? ' id="' . esc_attr( $drbotax_panel_id ) . '"' : ''; ?>
	<?php echo $drbotax_hidden ? ' hidden' : ''; ?>
>
	<?php foreach ( $drbotax_nodes as $drbotax_node ) : ?>
		<?php
		get_template_part(
			'template-parts/store/filter-category-item',
			null,
			array(
				'node'    => $drbotax_node,
				'context' => $drbotax_context,
			)
		);
		?>
	<?php endforeach; ?>
</ul>
