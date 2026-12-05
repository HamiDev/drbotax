<?php
/**
 * Single product shell.
 *
 * @package Drbotax
 * @version 1.6.4
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<main id="main" class="site-main site-main--product">
	<div class="wrap product-page">
		<?php
		while ( have_posts() ) {
			the_post();
			wc_get_template_part( 'content', 'single-product' );
		}
		?>
	</div>
</main>
<?php
get_footer( 'shop' );
