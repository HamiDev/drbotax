<?php
/**
 * Footer Customizer settings.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the about line, column titles, consultant contact, and copyright.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function drbotax_customize_footer( $wp_customize ) {
	$wp_customize->add_section(
		'drbotax_footer',
		array(
			'title'    => __( 'Footer', 'drbotax' ),
			'priority' => 70,
		)
	);

	drbotax_register_text(
		$wp_customize,
		'footer_about',
		__( 'About', 'drbotax' ),
		'drbotax_footer',
		'textarea',
		__( 'Shown under the logo. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'footer_quick_title',
		__( 'Quick access', 'drbotax' ),
		'drbotax_footer',
		'text',
		__( 'Heading above the quick access menu. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'footer_care_title',
		__( 'Customer care', 'drbotax' ),
		'drbotax_footer',
		'text',
		__( 'Heading above the customer care menu. Leave empty to hide it.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'footer_copyright',
		__( 'Copyright', 'drbotax' ),
		'drbotax_footer',
		'text',
		__( 'Leave empty to use the year and site name.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'footer_consult_label',
		__( 'Consultant label', 'drbotax' ),
		'drbotax_footer',
		'text',
		__( 'Shown above the phone number in the footer. Leave empty to use the header phone label.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'footer_contact_url',
		__( 'Contact and support link', 'drbotax' ),
		'drbotax_footer',
		'url',
		__( 'Leave empty to call the header phone, then WhatsApp.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'footer_orders_url',
		__( 'Track order link', 'drbotax' ),
		'drbotax_footer',
		'url',
		__( 'Leave empty to open the orders page.', 'drbotax' )
	);
}
