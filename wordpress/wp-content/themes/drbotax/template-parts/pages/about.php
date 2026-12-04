<?php
/**
 * About page content wrapper.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'about-page' ); ?>>
	<div class="wrap about-page__wrap">
		<header class="about-page__header">
			<?php the_title( '<h1 class="about-page__title">', '</h1>' ); ?>
		</header>

		<div class="about-page__content entry__content">
			<?php the_content(); ?>
		</div>
	</div>
</article>
