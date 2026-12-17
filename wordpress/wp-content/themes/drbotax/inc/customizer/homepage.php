<?php
/**
 * Homepage Customizer settings.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register banner slides and homepage section headings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function drbotax_customize_homepage( $wp_customize ) {
	$wp_customize->add_section(
		'drbotax_homepage',
		array(
			'title'    => __( 'Homepage', 'drbotax' ),
			'priority' => 110,
		)
	);

	$count = drbotax_banner_slot_count();

	for ( $index = 1; $index <= $count; $index++ ) {
		drbotax_register_banner_image(
			$wp_customize,
			'drbotax_banner_image_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d image', 'drbotax' ),
				$index
			)
		);

		drbotax_register_banner_image(
			$wp_customize,
			'drbotax_banner_image_mobile_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d mobile image', 'drbotax' ),
				$index
			),
			__( 'Optional. Shown on small screens. The desktop image is cropped when this is empty.', 'drbotax' )
		);

		drbotax_register_text(
			$wp_customize,
			'banner_title_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d heading', 'drbotax' ),
				$index
			),
			'drbotax_homepage'
		);

		drbotax_register_text(
			$wp_customize,
			'banner_text_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d subheading', 'drbotax' ),
				$index
			),
			'drbotax_homepage'
		);

		drbotax_register_banner_side( $wp_customize, $index );

		drbotax_register_text(
			$wp_customize,
			'banner_url_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d link', 'drbotax' ),
				$index
			),
			'drbotax_homepage',
			'url',
			__( 'Optional. The whole slide becomes a link.', 'drbotax' )
		);
	}

	drbotax_register_banner_image(
		$wp_customize,
		'drbotax_promo_snapp_image',
		__( 'Snapp Pay image', 'drbotax' ),
		__( 'Optional. Shown on the installment card.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'promo_snapp_title',
		__( 'Snapp Pay heading', 'drbotax' ),
		'drbotax_homepage'
	);

	drbotax_register_text(
		$wp_customize,
		'promo_snapp_url',
		__( 'Snapp Pay link', 'drbotax' ),
		'drbotax_homepage',
		'url',
		__( 'Optional. The whole card becomes a link.', 'drbotax' )
	);

	drbotax_register_banner_image(
		$wp_customize,
		'drbotax_promo_digipay_image',
		__( 'DigiPay image', 'drbotax' ),
		__( 'Optional. Shown on the installment card.', 'drbotax' )
	);

	drbotax_register_text(
		$wp_customize,
		'promo_digipay_title',
		__( 'DigiPay heading', 'drbotax' ),
		'drbotax_homepage'
	);

	drbotax_register_text(
		$wp_customize,
		'promo_digipay_url',
		__( 'DigiPay link', 'drbotax' ),
		'drbotax_homepage',
		'url',
		__( 'Optional. The whole card becomes a link.', 'drbotax' )
	);

	drbotax_register_text( $wp_customize, 'featured_heading', __( 'Featured heading', 'drbotax' ), 'drbotax_homepage' );
}

/**
 * Add the text-side choice for one banner slot.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param int                  $index        Slot number, starting at 1.
 */
function drbotax_register_banner_side( $wp_customize, $index ) {
	$wp_customize->add_setting(
		'drbotax_banner_side_' . $index,
		array(
			'default'           => drbotax_banner_side_default( $index ),
			'sanitize_callback' => 'drbotax_sanitize_banner_side',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'drbotax_banner_side_' . $index,
		array(
			'label'   => sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d text side', 'drbotax' ),
				$index
			),
			'section' => 'drbotax_homepage',
			'type'    => 'select',
			'choices' => array(
				'right' => __( 'Right', 'drbotax' ),
				'left'  => __( 'Left', 'drbotax' ),
			),
		)
	);
}

/**
 * Add one banner image setting and media control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $id           Setting id.
 * @param string               $label        Control label.
 * @param string               $description  Optional help text.
 */
function drbotax_register_banner_image( $wp_customize, $id, $label, $description = '' ) {
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			$id,
			array(
				'label'       => $label,
				'description' => $description,
				'section'     => 'drbotax_homepage',
				'mime_type'   => 'image',
			)
		)
	);
}
