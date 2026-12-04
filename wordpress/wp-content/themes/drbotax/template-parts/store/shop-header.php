<?php
/**
 * Shop catalog title banner.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_title = woocommerce_page_title( false );
?>
<header class="shop-header">
	<h1 class="shop-header__title"><?php echo esc_html( $drbotax_title ); ?></h1>
</header>
