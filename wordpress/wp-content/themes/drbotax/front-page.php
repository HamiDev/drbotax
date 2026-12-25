<?php
/**
 * Landing page.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main site-main--front">
	<?php get_template_part( 'template-parts/store/notices' ); ?>
	<?php get_template_part( 'template-parts/home/banner' ); ?>
	<?php get_template_part( 'template-parts/home/product-categories' ); ?>
	<?php get_template_part( 'template-parts/home/amazing-offer' ); ?>
	<?php get_template_part( 'template-parts/home/fresh' ); ?>
	<?php get_template_part( 'template-parts/home/testimonials' ); ?>
	<?php get_template_part( 'template-parts/home/brands' ); ?>
	<?php get_template_part( 'template-parts/home/advantages' ); ?>
</main>
<?php
get_footer();
