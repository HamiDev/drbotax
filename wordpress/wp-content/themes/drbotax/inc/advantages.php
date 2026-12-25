<?php
/**
 * Homepage advantages of buying from the shop.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Advantage cards shown under the homepage brand strip.
 *
 * @return array<int, array{icon: string, title: string, text: string}>
 */
function drbotax_get_home_advantages() {
	return array(
		array(
			'icon'  => 'Medal',
			'title' => __( 'Authenticity guarantee', 'drbotax' ),
			'text'  => __( 'Every product is guaranteed 100% original.', 'drbotax' ),
		),
		array(
			'icon'  => 'Lightning',
			'title' => __( 'Fast delivery across Iran', 'drbotax' ),
			'text'  => __( 'Priority post delivery across Iran.', 'drbotax' ),
		),
		array(
			'icon'  => 'Package',
			'title' => __( 'Packaging choice', 'drbotax' ),
			'text'  => __( 'Secure packaging with the option to send as a gift.', 'drbotax' ),
		),
	);
}
