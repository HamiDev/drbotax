<?php
/**
 * About Us page template.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main site-main--about">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/pages/about' );
	endwhile;
	?>
</main>
<?php
get_footer();
