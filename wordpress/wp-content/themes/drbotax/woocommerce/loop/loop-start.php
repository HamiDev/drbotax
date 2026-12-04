<?php
/**
 * Product loop start.
 *
 * @package Drbotax
 * @version 3.3.0
 */

defined( 'ABSPATH' ) || exit;
?>
<ul class="product-grid products columns-<?php echo esc_attr( (string) wc_get_loop_prop( 'columns' ) ); ?>">
