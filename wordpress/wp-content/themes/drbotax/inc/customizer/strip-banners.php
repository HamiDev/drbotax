<?php
/**
 * Landing strip banner Customizer settings.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register strip banner uploads, duration, and the all-pages switch.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function drbotax_customize_strip_banners( $wp_customize ) {
	$wp_customize->add_section(
		'drbotax_strip_banners',
		array(
			'title'       => __( 'Landing banners', 'drbotax' ),
			'priority'    => 108,
			'description' => __( 'Upload up to four GIF or static images. They appear full width, up to 58 pixels tall, and rotate on the landing page.', 'drbotax' ),
		)
	);

	$count = drbotax_strip_banner_slot_count();

	for ( $index = 1; $index <= $count; $index++ ) {
		drbotax_register_banner_image(
			$wp_customize,
			'drbotax_strip_banner_image_' . $index,
			sprintf(
				/* translators: %d: banner number. */
				__( 'Landing banner %d', 'drbotax' ),
				$index
			),
			__( 'GIF or static image. Full width, up to 58 pixels tall.', 'drbotax' ),
			'drbotax_strip_banners'
		);

		$wp_customize->add_setting(
			'drbotax_strip_banner_url_' . $index,
			array(
				'default'           => '',
				'sanitize_callback' => 'drbotax_sanitize_url',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'drbotax_strip_banner_url_' . $index,
			array(
				'label'       => sprintf(
					/* translators: %d: banner number. */
					__( 'Landing banner %d link', 'drbotax' ),
					$index
				),
				'description' => __( 'Optional. The whole banner becomes a link.', 'drbotax' ),
				'section'     => 'drbotax_strip_banners',
				'type'        => 'url',
			)
		);
	}

	$wp_customize->add_setting(
		'drbotax_strip_banner_duration',
		array(
			'default'           => 5,
			'sanitize_callback' => 'drbotax_sanitize_strip_banner_duration',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'drbotax_strip_banner_duration',
		array(
			'label'       => __( 'Banner duration (seconds)', 'drbotax' ),
			'description' => __( 'How long each banner stays visible before the next one appears.', 'drbotax' ),
			'section'     => 'drbotax_strip_banners',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 1,
				'max'  => 60,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'drbotax_strip_banner_all_pages',
		array(
			'default'           => false,
			'sanitize_callback' => 'drbotax_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'drbotax_strip_banner_all_pages',
		array(
			'label'       => __( 'Show banners on all pages', 'drbotax' ),
			'description' => __( 'When off, banners appear only on the landing page.', 'drbotax' ),
			'section'     => 'drbotax_strip_banners',
			'type'        => 'checkbox',
		)
	);
}
