<?php
/**
 * Shop catalog breadcrumb and category hero.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_title       = function_exists( 'drbotax_shop_header_title' ) ? drbotax_shop_header_title() : woocommerce_page_title( false );
$drbotax_crumbs      = function_exists( 'drbotax_shop_breadcrumb_items' ) ? drbotax_shop_breadcrumb_items() : array();
$drbotax_description = function_exists( 'drbotax_shop_header_description' ) ? drbotax_shop_header_description() : '';
$drbotax_badge       = function_exists( 'drbotax_shop_header_badge' ) ? drbotax_shop_header_badge() : '';
$drbotax_pills       = function_exists( 'drbotax_shop_header_pills' ) ? drbotax_shop_header_pills() : array();
$drbotax_crumb_count = count( $drbotax_crumbs );
?>
<header class="shop-header">
	<div class="wrap shop-header__inner">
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

		<section class="shop-header__hero" aria-labelledby="drbotax-shop-hero-title">
			<div class="shop-header__hero-inner">
				<div class="shop-header__copy">
					<?php if ( '' !== $drbotax_badge ) : ?>
						<p class="shop-header__badge"><?php echo esc_html( $drbotax_badge ); ?></p>
					<?php endif; ?>
					<h1 class="shop-header__title" id="drbotax-shop-hero-title"><?php echo esc_html( $drbotax_title ); ?></h1>
					<?php if ( '' !== $drbotax_description ) : ?>
						<p class="shop-header__lead"><?php echo esc_html( $drbotax_description ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $drbotax_pills ) ) : ?>
					<nav class="shop-header__pills" aria-label="<?php esc_attr_e( 'Subcategories', 'drbotax' ); ?>">
						<ul class="shop-header__pill-list">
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
										<span class="shop-header__pill is-active" aria-current="page">
											<?php echo esc_html( $drbotax_pill_label ); ?>
										</span>
									<?php else : ?>
										<a class="shop-header__pill" href="<?php echo esc_url( $drbotax_pill_url ); ?>">
											<?php echo esc_html( $drbotax_pill_label ); ?>
										</a>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</div>
		</section>
	</div>
</header>
