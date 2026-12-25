<?php
/**
 * Document close.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

if ( ! drbotax_is_account_login() ) {
	get_template_part( 'template-parts/footer/site-footer' );
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		get_template_part( 'template-parts/header/bottom-nav' );
	}
}
wp_footer();
?>
</body>
</html>
