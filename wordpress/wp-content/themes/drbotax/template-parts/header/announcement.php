<?php
/**
 * Bar above the header: shipping note, phone, and guarantee.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_note        = trim( (string) drbotax_mod( 'header_announcement' ) );
$drbotax_guarantee   = trim( (string) drbotax_mod( 'header_guarantee' ) );
$drbotax_address     = trim( (string) drbotax_mod( 'header_address' ) );
$drbotax_phone       = trim( (string) drbotax_mod( 'header_phone' ) );
$drbotax_phone_label = trim( (string) drbotax_mod( 'header_phone_label' ) );
$drbotax_tel       = drbotax_tel_href( $drbotax_phone );
$drbotax_meta      = array();

if ( '' !== $drbotax_phone ) {
	$drbotax_phone_text = '' !== $drbotax_phone_label
		? $drbotax_phone_label . ': ' . $drbotax_phone
		: $drbotax_phone;

	if ( '' !== $drbotax_tel ) {
		$drbotax_meta[] = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( 'tel:' . $drbotax_tel ),
			esc_html( $drbotax_phone_text )
		);
	} else {
		$drbotax_meta[] = sprintf( '<span>%s</span>', esc_html( $drbotax_phone_text ) );
	}
}

if ( '' !== $drbotax_guarantee ) {
	$drbotax_meta[] = sprintf( '<span>%s</span>', esc_html( $drbotax_guarantee ) );
}

if ( '' !== $drbotax_address ) {
	$drbotax_meta[] = sprintf( '<span>%s</span>', esc_html( $drbotax_address ) );
}

if ( '' === $drbotax_note && empty( $drbotax_meta ) ) {
	return;
}
?>
<div class="site-announce">
	<div class="site-announce__inner">
		<?php if ( '' !== $drbotax_note ) : ?>
			<p class="site-announce__note">
				<span class="site-announce__pulse" aria-hidden="true"></span>
				<span><?php echo esc_html( $drbotax_note ); ?></span>
			</p>
		<?php endif; ?>
		<?php if ( ! empty( $drbotax_meta ) ) : ?>
			<p class="site-announce__meta">
				<?php
				foreach ( $drbotax_meta as $drbotax_index => $drbotax_item ) {
					if ( $drbotax_index > 0 ) {
						echo '<span class="site-announce__sep" aria-hidden="true">|</span>';
					}

					echo $drbotax_item; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
				}
				?>
			</p>
		<?php endif; ?>
	</div>
</div>
