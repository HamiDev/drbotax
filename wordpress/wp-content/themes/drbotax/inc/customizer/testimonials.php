<?php
/**
 * Testimonials Customizer settings.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the heading and up to five quote-and-name slots.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function drbotax_customize_testimonials( $wp_customize ) {
	$wp_customize->add_section(
		'drbotax_testimonials',
		array(
			'title'       => __( 'Testimonials', 'drbotax' ),
			'priority'    => 111,
			'description' => __( 'Add up to five customer quotes. Each one needs a quote. The name is optional. Empty slots stay hidden.', 'drbotax' ),
		)
	);

	drbotax_register_text(
		$wp_customize,
		'testimonials_heading',
		__( 'Testimonials heading', 'drbotax' ),
		'drbotax_testimonials',
		'text',
		__( 'Shown above the quotes. Leave empty to hide it.', 'drbotax' )
	);

	$count = drbotax_testimonial_slot_count();

	for ( $index = 1; $index <= $count; $index++ ) {
		drbotax_register_text(
			$wp_customize,
			'testimonials_quote_' . $index,
			sprintf(
				/* translators: %d: testimonial number. */
				__( 'Testimonial %d quote', 'drbotax' ),
				$index
			),
			'drbotax_testimonials',
			'textarea',
			__( 'Leave empty to hide this testimonial.', 'drbotax' )
		);

		drbotax_register_text(
			$wp_customize,
			'testimonials_name_' . $index,
			sprintf(
				/* translators: %d: testimonial number. */
				__( 'Testimonial %d name', 'drbotax' ),
				$index
			),
			'drbotax_testimonials'
		);
	}
}
