<?php
/**
 * Homepage advantages of buying from this shop.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

$drbotax_advantages = function_exists( 'drbotax_get_home_advantages' ) ? drbotax_get_home_advantages() : array();

if ( empty( $drbotax_advantages ) ) {
	return;
}
?>
<section class="home-advantages" aria-labelledby="drbotax-home-advantages-title">
	<div class="wrap">
		<h2 class="screen-reader-text" id="drbotax-home-advantages-title"><?php esc_html_e( 'Why shop with us', 'drbotax' ); ?></h2>
		<ul class="home-advantages__list">
			<?php foreach ( $drbotax_advantages as $drbotax_advantage ) : ?>
				<?php
				$drbotax_icon  = isset( $drbotax_advantage['icon'] ) ? (string) $drbotax_advantage['icon'] : '';
				$drbotax_title = isset( $drbotax_advantage['title'] ) ? (string) $drbotax_advantage['title'] : '';
				$drbotax_text  = isset( $drbotax_advantage['text'] ) ? (string) $drbotax_advantage['text'] : '';

				if ( '' === $drbotax_title || ! preg_match( '/^[A-Za-z0-9]+$/', $drbotax_icon ) ) {
					continue;
				}
				?>
				<li class="home-advantages__item">
					<span class="home-advantages__icon icon-<?php echo esc_attr( $drbotax_icon ); ?>" aria-hidden="true"></span>
					<div class="home-advantages__copy">
						<h3 class="home-advantages__title"><?php echo esc_html( $drbotax_title ); ?></h3>
						<?php if ( '' !== $drbotax_text ) : ?>
							<p class="home-advantages__text"><?php echo esc_html( $drbotax_text ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
