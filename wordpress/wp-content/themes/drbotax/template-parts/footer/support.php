<?php
/**
 * Footer consultant bar: phone, contact, and order tracking.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_phone       = drbotax_consultant_phone();
$drbotax_tel         = drbotax_tel_href( $drbotax_phone );
$drbotax_label       = drbotax_consultant_label();
$drbotax_contact_url = drbotax_footer_contact_url();
$drbotax_orders_url  = drbotax_footer_orders_url();
$drbotax_contact_ext = (bool) preg_match( '#^https?://#i', $drbotax_contact_url );
?>
<div class="site-footer__support">
	<div class="site-footer__consult">
		<span class="site-footer__consult-icon icon-PhoneCall" aria-hidden="true"></span>
		<div class="site-footer__consult-copy">
			<?php if ( '' !== $drbotax_label ) : ?>
				<p class="site-footer__consult-label"><?php echo esc_html( $drbotax_label ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $drbotax_phone ) : ?>
				<?php if ( '' !== $drbotax_tel ) : ?>
					<a class="site-footer__consult-phone" href="<?php echo esc_url( 'tel:' . $drbotax_tel ); ?>">
						<?php echo esc_html( $drbotax_phone ); ?>
					</a>
				<?php else : ?>
					<p class="site-footer__consult-phone"><?php echo esc_html( $drbotax_phone ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( '' !== $drbotax_contact_url || '' !== $drbotax_orders_url ) : ?>
		<div class="site-footer__support-actions">
			<?php if ( '' !== $drbotax_contact_url ) : ?>
				<a
					class="site-footer__support-link"
					href="<?php echo esc_url( $drbotax_contact_url ); ?>"
					<?php echo $drbotax_contact_ext ? ' rel="noopener noreferrer"' : ''; ?>
				>
					<?php esc_html_e( 'Contact and support', 'drbotax' ); ?>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $drbotax_orders_url ) : ?>
				<a class="site-footer__support-link site-footer__support-link--primary" href="<?php echo esc_url( $drbotax_orders_url ); ?>">
					<?php esc_html_e( 'Track order', 'drbotax' ); ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
