<?php
defined( 'ABSPATH' ) || exit;

$drbotax_lead   = ! empty( $args['lead'] );
$drbotax_title  = get_the_title() ?: __( 'Untitled post', 'drbotax' );
$drbotax_date   = get_post_datetime();
$drbotax_topics = wp_list_filter( get_the_category(), array( 'term_id' => (int) get_option( 'default_category' ) ), 'NOT' );
$drbotax_topic  = reset( $drbotax_topics );
?>
<article class="post-card<?php echo $drbotax_lead ? ' post-card--lead' : ''; ?>">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-card__media">
			<?php
			the_post_thumbnail(
				$drbotax_lead ? 'large' : 'medium_large',
				array(
					'loading'       => $drbotax_lead ? 'eager' : 'lazy',
					'fetchpriority' => $drbotax_lead ? 'high' : 'auto',
					'sizes'         => $drbotax_lead ? '(min-width: 64rem) 55vw, 100vw' : '(min-width: 64rem) 33vw, (min-width: 40rem) 50vw, 100vw',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="post-card__body">
		<div class="post-card__meta">
			<?php if ( $drbotax_topic ) : ?>
				<span><?php echo esc_html( $drbotax_topic->name ); ?></span>
			<?php elseif ( $drbotax_lead ) : ?>
				<span><?php esc_html_e( 'Featured story', 'drbotax' ); ?></span>
			<?php endif; ?>
			<?php if ( $drbotax_date ) : ?>
				<time datetime="<?php echo esc_attr( $drbotax_date->format( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php endif; ?>
		</div>
		<h2 class="post-card__title">
			<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( $drbotax_title ); ?></a>
		</h2>
		<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), $drbotax_lead ? 32 : 18, '…' ) ); ?></p>
		<span class="post-card__more" aria-hidden="true"><?php esc_html_e( 'Read article', 'drbotax' ); ?> <span>↗</span></span>
	</div>
</article>
