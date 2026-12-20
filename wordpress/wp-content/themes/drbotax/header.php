<?php
/**
 * Document shell.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> id="top">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'drbotax' ); ?></a>
<?php
if ( ! drbotax_is_account_login() ) {
	get_template_part( 'template-parts/header/strip-banners' );
	get_template_part( 'template-parts/header/site-header' );
}
?>
