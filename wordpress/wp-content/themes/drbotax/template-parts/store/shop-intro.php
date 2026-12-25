<?php
/**
 * Catalog category shortcuts.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_pills = drbotax_shop_header_pills();

if ( empty( $drbotax_pills ) ) {
	return;
}
?>
<nav class="shop-intro shop-intro__pills" aria-label="<?php esc_attr_e( 'Subcategories', 'drbotax' ); ?>">
	<ul class="shop-intro__pill-list">
		<?php foreach ( $drbotax_pills as $drbotax_pill ) : ?>
			<?php
			$drbotax_pill_label   = isset( $drbotax_pill['label'] ) ? (string) $drbotax_pill['label'] : '';
			$drbotax_pill_url     = isset( $drbotax_pill['url'] ) ? (string) $drbotax_pill['url'] : '';
			$drbotax_pill_current = ! empty( $drbotax_pill['current'] );

			if ( '' === $drbotax_pill_label || '' === $drbotax_pill_url ) {
				continue;
			}
			?>
			<li>
				<?php if ( $drbotax_pill_current ) : ?>
					<span class="shop-intro__pill is-active" aria-current="page">
						<?php echo esc_html( $drbotax_pill_label ); ?>
					</span>
				<?php else : ?>
					<a class="shop-intro__pill" href="<?php echo esc_url( $drbotax_pill_url ); ?>">
						<?php echo esc_html( $drbotax_pill_label ); ?>
					</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
