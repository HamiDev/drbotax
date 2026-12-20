<?php
/**
 * Routine card beside the homepage banner.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_title = trim( (string) drbotax_mod( 'routine_title' ) );
$drbotax_text  = trim( (string) drbotax_mod( 'routine_text' ) );
$drbotax_label = trim( (string) drbotax_mod( 'routine_link_label' ) );
$drbotax_url   = drbotax_mod_url_or_shop( 'routine_url' );
$drbotax_arrow = is_rtl() ? 'icon-ArrowLeft' : 'icon-ArrowRight';
$drbotax_mark  = get_template_directory_uri() . '/assets/images/routine-package.webp';

if ( '' === $drbotax_title && '' === $drbotax_text ) {
	return;
}
?>
<section class="routine-card"<?php echo '' !== $drbotax_title ? ' aria-labelledby="drbotax-routine-title"' : ''; ?>>
	<div class="routine-card__copy">
		<?php if ( '' !== $drbotax_title ) : ?>
			<h2 class="routine-card__title" id="drbotax-routine-title"><?php echo esc_html( $drbotax_title ); ?></h2>
		<?php endif; ?>
		<?php if ( '' !== $drbotax_text ) : ?>
			<p class="routine-card__text"><?php echo esc_html( $drbotax_text ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $drbotax_label ) : ?>
			<a class="routine-card__link" href="<?php echo esc_url( $drbotax_url ); ?>">
				<span><?php echo esc_html( $drbotax_label ); ?></span>
				<span class="<?php echo esc_attr( $drbotax_arrow ); ?>" aria-hidden="true"></span>
			</a>
		<?php endif; ?>
	</div>
	<img
		class="routine-card__mark"
		src="<?php echo esc_url( $drbotax_mark ); ?>"
		alt=""
		width="1024"
		height="1024"
		decoding="async"
	>
</section>
