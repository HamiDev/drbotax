<?php
defined( 'ABSPATH' ) || exit;

$drbotax_topics = get_categories( array( 'exclude' => get_option( 'default_category' ) ) );
?>
<main id="main" class="site-main journal wrap">
	<header class="journal__header">
		<h1 class="section__title"><?php echo esc_html( is_category() ? single_cat_title( '', false ) : __( 'Beauty Journal', 'drbotax' ) ); ?></h1>
		<?php if ( is_home() ) : ?>
			<p><?php esc_html_e( 'Skin care, makeup and everyday beauty routines', 'drbotax' ); ?></p>
		<?php else : ?>
			<?php echo wp_kses_post( category_description() ); ?>
		<?php endif; ?>
	</header>
	<?php if ( $drbotax_topics || is_category() ) : ?>
		<nav class="journal__topics" aria-label="<?php esc_attr_e( 'Blog topics', 'drbotax' ); ?>">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" <?php if ( is_home() ) : ?>aria-current="page"<?php endif; ?>><?php esc_html_e( 'All posts', 'drbotax' ); ?></a>
			<?php foreach ( $drbotax_topics as $drbotax_topic ) : ?>
				<a href="<?php echo esc_url( get_category_link( $drbotax_topic ) ); ?>" <?php if ( is_category( $drbotax_topic->term_id ) ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $drbotax_topic->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
	<?php if ( have_posts() ) : ?>
		<div class="journal__grid">
			<?php
			$drbotax_lead = ! is_paged();
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/post-card', null, array( 'lead' => $drbotax_lead ) );
				$drbotax_lead = false;
			endwhile;
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Previous', 'drbotax' ),
				'next_text' => __( 'Next', 'drbotax' ),
			)
		);
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/none' ); ?>
	<?php endif; ?>
</main>
