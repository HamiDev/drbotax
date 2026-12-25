<?php
/**
 * Post sidebar: share card and related stories.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_date       = get_post_datetime();
$drbotax_minutes    = drbotax_post_reading_minutes();
$drbotax_categories = drbotax_post_categories();
$drbotax_related    = drbotax_get_related_posts( get_the_ID(), 4 );
?>
<aside class="post-sidebar" aria-label="<?php esc_attr_e( 'Article sidebar', 'drbotax' ); ?>">
	<section class="post-share">
		<p class="post-share__meta">
			<?php if ( $drbotax_date ) : ?>
				<time datetime="<?php echo esc_attr( $drbotax_date->format( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
			<?php endif; ?>
			<span>
				<?php
				printf(
					/* translators: %s: estimated reading time in minutes. */
					esc_html( _n( '%s min read', '%s min read', $drbotax_minutes, 'drbotax' ) ),
					esc_html( number_format_i18n( $drbotax_minutes ) )
				);
				?>
			</span>
		</p>

		<?php if ( ! empty( $drbotax_categories ) ) : ?>
			<ul class="post-share__topics">
				<?php foreach ( $drbotax_categories as $drbotax_category ) : ?>
					<li>
						<a href="<?php echo esc_url( get_category_link( $drbotax_category ) ); ?>">
							<?php echo esc_html( $drbotax_category->name ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<button
			class="button post-share__button"
			type="button"
			data-post-share
			data-share-url="<?php echo esc_url( get_permalink() ); ?>"
			data-share-title="<?php echo esc_attr( get_the_title() ); ?>"
		>
			<span class="icon-ShareNetwork" aria-hidden="true"></span>
			<span class="post-share__label"><?php esc_html_e( 'Share article', 'drbotax' ); ?></span>
		</button>
		<p class="post-share__status screen-reader-text" data-post-share-status aria-live="polite"></p>
	</section>

	<?php if ( ! empty( $drbotax_related ) ) : ?>
		<section class="post-related">
			<h2 class="post-related__title"><?php esc_html_e( 'Related articles', 'drbotax' ); ?></h2>
			<ul class="post-related__list">
				<?php
				foreach ( $drbotax_related as $drbotax_related_post ) :
					if ( ! $drbotax_related_post instanceof WP_Post ) {
						continue;
					}

					$drbotax_related_title = get_the_title( $drbotax_related_post ) ?: __( 'Untitled post', 'drbotax' );
					$drbotax_related_date  = get_post_datetime( 'date', false, $drbotax_related_post );
					?>
					<li>
						<a class="post-related-card" href="<?php echo esc_url( get_permalink( $drbotax_related_post ) ); ?>">
							<?php if ( has_post_thumbnail( $drbotax_related_post ) ) : ?>
								<span class="post-related-card__media">
									<?php
									echo get_the_post_thumbnail(
										$drbotax_related_post,
										'thumbnail',
										array(
											'loading'  => 'lazy',
											'decoding' => 'async',
											'alt'      => $drbotax_related_title,
										)
									);
									?>
								</span>
							<?php endif; ?>
							<span class="post-related-card__body">
								<span class="post-related-card__title"><?php echo esc_html( $drbotax_related_title ); ?></span>
								<?php if ( $drbotax_related_date ) : ?>
									<time datetime="<?php echo esc_attr( $drbotax_related_date->format( DATE_W3C ) ); ?>">
										<?php echo esc_html( get_the_date( '', $drbotax_related_post ) ); ?>
									</time>
								<?php endif; ?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php else : ?>
		<section class="post-related">
			<h2 class="post-related__title"><?php esc_html_e( 'More from the journal', 'drbotax' ); ?></h2>
			<a class="post-related__more" href="<?php echo esc_url( drbotax_blog_url() ); ?>">
				<?php esc_html_e( 'View all articles', 'drbotax' ); ?>
			</a>
		</section>
	<?php endif; ?>
</aside>
