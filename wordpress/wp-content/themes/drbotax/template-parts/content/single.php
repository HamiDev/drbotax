<?php
/**
 * Single post layout: patterned title, article, sidebar, and comments.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;
?>
<main id="main" class="site-main site-main--post">
	<?php get_template_part( 'template-parts/content/post-hero' ); ?>

	<div class="wrap post-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-article' ); ?>>
			<div class="post-article__content entry__content">
				<?php the_content(); ?>
			</div>

			<?php
			$drbotax_tags = get_the_tags();
			if ( $drbotax_tags ) :
				?>
				<footer class="post-article__tags">
					<span class="post-article__tags-label"><?php esc_html_e( 'Tags', 'drbotax' ); ?></span>
					<ul class="post-article__tag-list">
						<?php foreach ( $drbotax_tags as $drbotax_tag ) : ?>
							<li>
								<a href="<?php echo esc_url( get_tag_link( $drbotax_tag ) ); ?>">
									<?php echo esc_html( $drbotax_tag->name ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</footer>
			<?php endif; ?>
		</article>

		<?php get_template_part( 'template-parts/content/post-sidebar' ); ?>
	</div>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="wrap post-comments-wrap">
			<?php comments_template(); ?>
		</div>
	<?php endif; ?>
</main>
