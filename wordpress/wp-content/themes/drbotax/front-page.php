<?php
/**
 * Landing page.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

get_header();

$drbotax_has_banner = ! empty( drbotax_get_banner_slides() );
?>
<main id="main" class="site-main site-main--front">
	<?php get_template_part( 'template-parts/store/notices' ); ?>
	<?php if ( ! $drbotax_has_banner ) : ?>
		<h1 class="screen-reader-text"><?php echo esc_html( drbotax_site_name() ); ?></h1>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/home/banner' ); ?>
	<?php get_template_part( 'template-parts/home/product-categories' ); ?>
	<?php get_template_part( 'template-parts/home/featured-products' ); ?>
</main>
<?php
get_footer();
