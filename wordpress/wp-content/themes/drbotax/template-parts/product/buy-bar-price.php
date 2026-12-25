<?php
/**
 * The current price, sale percentage, and Snapp Pay estimate.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

global $product;

$price_html  = $product->get_price_html();
$price_tags  = wp_kses_allowed_html( 'post' ) + array( 'bdi' => array( 'dir' => true ) );
$is_simple   = $product->is_type( 'simple' );
$is_variable = $product->is_type( 'variable' );
$offer       = $is_simple && $product->is_on_sale() ? drbotax_product_sale_offer( $product ) : array();
$discount    = $offer['percent'] ?? 0;
$unit_price  = $is_simple && $product->is_purchasable() && $product->is_in_stock() ? wc_get_price_to_display( $product ) : 0;

if ( '' === $price_html && ! $is_variable ) {
	return;
}
?>
<div class="product-purchase__price">
	<?php if ( '' !== $price_html ) : ?>
		<p class="price">
			<?php echo wp_kses( $price_html, $price_tags ); ?>
			<?php if ( $discount > 0 ) : ?>
				<bdi class="product-buy-bar__discount">
					<span class="screen-reader-text">
						<?php
						/* translators: %s: discount percentage. */
						echo esc_html( sprintf( __( '%s percent off', 'drbotax' ), number_format_i18n( $discount ) ) );
						?>
					</span>
					<span aria-hidden="true"><?php echo esc_html( number_format_i18n( $discount ) ); ?>%</span>
				</bdi>
			<?php endif; ?>
		</p>
	<?php endif; ?>
	<?php if ( $unit_price > 0 || $is_variable ) : ?>
		<?php
		$initial_qty    = isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Matches the WooCommerce quantity field.
		$decimals       = wc_get_price_decimals();
		$decimal_sep    = wc_get_price_decimal_separator();
		$thousands_sep  = wc_get_price_thousand_separator();
		$persian_digits = 'fa_IR' === get_locale() ? array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ) : array();
		$amount         = number_format( $unit_price * max( 1, $initial_qty ) / 4, $decimals, $decimal_sep, $thousands_sep );
		if ( $persian_digits ) {
			$amount = str_replace( range( 0, 9 ), $persian_digits, $amount );
		}
		$amount_html = sprintf(
			$persian_digits ? '%1$s %2$s' : get_woocommerce_price_format(),
			esc_html( get_woocommerce_currency_symbol() ),
			'<span dir="ltr" data-buy-bar-installment-amount>' . esc_html( $amount ) . '</span>'
		);
		$amount_html = ( $persian_digits ? '<bdi dir="ltr">' : '<bdi>' ) . $amount_html . '</bdi>';
		?>
		<p class="product-buy-bar__installment"
			data-buy-bar-installment
			data-unit-price="<?php echo esc_attr( $unit_price ); ?>"
			data-decimals="<?php echo esc_attr( $decimals ); ?>"
			data-decimal-separator="<?php echo esc_attr( $decimal_sep ); ?>"
			data-thousand-separator="<?php echo esc_attr( $thousands_sep ); ?>"
			data-digits="<?php echo esc_attr( implode( '', $persian_digits ) ); ?>"
			aria-live="polite"
			<?php if ( $is_variable ) : ?>hidden<?php endif; ?>
		>
			<?php
			/* translators: %s: the price of one of four installments. */
			echo wp_kses( sprintf( __( '4 installments of %s with Snapp Pay', 'drbotax' ), $amount_html ), $price_tags );
			?>
		</p>
	<?php endif; ?>
</div>
