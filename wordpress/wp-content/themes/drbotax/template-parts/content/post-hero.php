<?php
/**
 * Patterned post title band, breadcrumbs, and featured image.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_title    = get_the_title() ?: __( 'Untitled post', 'drbotax' );
$drbotax_thumb_id = get_post_thumbnail_id();
$drbotax_alt      = $drbotax_thumb_id ? (string) get_post_meta( $drbotax_thumb_id, '_wp_attachment_image_alt', true ) : '';

if ( '' === trim( $drbotax_alt ) ) {
	$drbotax_alt = $drbotax_title;
}
?>
<header class="post-hero">
	<div class="post-hero__band">
		<div class="wrap post-hero__intro">
			<?php the_title( '<h1 class="post-hero__title">', '</h1>' ); ?>
			<?php
			$drbotax_crumbs = drbotax_post_breadcrumb_items();

			if ( count( $drbotax_crumbs ) > 1 ) {
				array_pop( $drbotax_crumbs );
			}

			get_template_part(
				'template-parts/product/breadcrumbs',
				null,
				array(
					'items'             => $drbotax_crumbs,
					'mark_last_current' => false,
				)
			);
			?>
		</div>
	</div>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="wrap post-hero__media">
			<?php
			the_post_thumbnail(
				'large',
				array(
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'decoding'      => 'async',
					'sizes'         => '(min-width: 64rem) 64rem, 100vw',
					'alt'           => $drbotax_alt,
				)
			);
			?>
		</figure>
	<?php endif; ?>
</header>
