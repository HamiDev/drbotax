<?php
/**
 * Header Customizer settings.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the utility notes. The logo lives under Site Identity.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function drbotax_customize_header( $wp_customize ) {
	$wp_customize->add_section(
		'drbotax_header',
		array(
			'title'       => __( 'Header', 'drbotax' ),
			'description' => __( 'The logo is set under Site Identity.', 'drbotax' ),
			'priority'    => 60,
		)
	);

	drbotax_register_text(
		$wp_customize,
		'header_phone',
		__( 'Phone', 'drbotax' ),
		'drbotax_header',
		'text',
		__( 'Shown in the header. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'header_address',
		__( 'Address', 'drbotax' ),
		'drbotax_header',
		'text',
		__( 'Shown in the header. Leave empty to hide it.', 'drbotax' )
	);
}
