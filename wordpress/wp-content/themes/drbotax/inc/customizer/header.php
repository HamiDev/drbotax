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
		__( 'Shown in the header and the footer consultant bar. Leave empty to hide the number.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'header_address',
		__( 'Address', 'drbotax' ),
		'drbotax_header',
		'text',
		__( 'Shown in the header. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'header_announcement',
		__( 'Announcement', 'drbotax' ),
		'drbotax_header',
		'text',
		__( 'Shown at the start of the bar above the header. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'header_guarantee',
		__( 'Guarantee note', 'drbotax' ),
		'drbotax_header',
		'text',
		__( 'Shown at the end of the bar above the header. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'header_tagline',
		__( 'Tagline', 'drbotax' ),
		'drbotax_header',
		'text',
		__( 'Shown under the logo. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'header_phone_label',
		__( 'Phone label', 'drbotax' ),
		'drbotax_header',
		'text',
		__( 'Shown before the phone number. Leave empty to show the number alone.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'header_offers_label',
		__( 'Offers label', 'drbotax' ),
		'drbotax_header',
		'text',
		__( 'Shown at the end of the menu. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'header_offers_url',
		__( 'Offers link', 'drbotax' ),
		'drbotax_header',
		'url',
		__( 'Leave empty to link to the shop.', 'drbotax' )
	);
}
