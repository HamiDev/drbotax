<?php
/**
 * Shop catalog title masthead.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_title       = woocommerce_page_title( false );
$drbotax_crumbs      = function_exists( 'drbotax_shop_breadcrumb_items' ) ? drbotax_shop_breadcrumb_items() : array();
$drbotax_description = function_exists( 'drbotax_shop_header_description' ) ? drbotax_shop_header_description() : '';
$drbotax_crumb_count = count( $drbotax_crumbs );
?>
<header class="shop-header">
	<div class="shop-header__panel wrap">
		<?php if ( $drbotax_crumb_count > 0 ) : ?>
			<nav class="shop-header__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'drbotax' ); ?>">
				<ol class="shop-header__crumb-list">
					<?php foreach ( $drbotax_crumbs as $drbotax_index => $drbotax_crumb ) : ?>
						<?php
						$drbotax_name = isset( $drbotax_crumb['name'] ) ? (string) $drbotax_crumb['name'] : '';
						$drbotax_url  = isset( $drbotax_crumb['url'] ) ? (string) $drbotax_crumb['url'] : '';
						$drbotax_last = ( $drbotax_index === $drbotax_crumb_count - 1 );

						if ( '' === $drbotax_name ) {
							continue;
						}
						?>
						<li class="shop-header__crumb-item">
							<?php if ( ! $drbotax_last && '' !== $drbotax_url ) : ?>
								<a class="shop-header__crumb-link" href="<?php echo esc_url( $drbotax_url ); ?>">
									<?php echo esc_html( $drbotax_name ); ?>
								</a>
							<?php else : ?>
								<span class="shop-header__crumb-current"<?php echo $drbotax_last ? ' aria-current="page"' : ''; ?>>
									<?php echo esc_html( $drbotax_name ); ?>
								</span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</nav>
		<?php endif; ?>

		<div class="shop-header__copy">
			<p class="shop-header__eyebrow"><?php esc_html_e( 'Collection', 'drbotax' ); ?></p>
			<h1 class="shop-header__title"><?php echo esc_html( $drbotax_title ); ?></h1>
			<span class="shop-header__wave" aria-hidden="true">
				<svg class="shop-header__wave-icon" viewBox="0 0 200 36" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
					<path d="M4 22 C 28 4, 44 32, 68 18 C 92 4, 108 32, 132 18 C 156 4, 172 28, 196 16" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</span>
			<?php if ( '' !== $drbotax_description ) : ?>
				<p class="shop-header__lead"><?php echo esc_html( $drbotax_description ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</header>
