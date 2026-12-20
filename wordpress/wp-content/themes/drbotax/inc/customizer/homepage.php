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
		'drbotax_homepage_banner',
		array(
			'title'       => __( 'Homepage banner', 'drbotax' ),
			'priority'    => 109,
			'description' => __( 'Each slide can have its own copy, button, and image. Upload a PNG with a transparent background for the visual.', 'drbotax' ),
		)
	);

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
			),
			__( 'Upload a banner image with a transparent background. It appears beside the slide copy.', 'drbotax' ),
			'drbotax_homepage_banner'
		);

		drbotax_register_banner_text(
			$wp_customize,
			'hero_slide_eyebrow_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d eyebrow', 'drbotax' ),
				$index
			),
			'text',
			__( 'Small label above the heading. Leave empty to hide it.', 'drbotax' )
		);

		drbotax_register_banner_text(
			$wp_customize,
			'hero_slide_title_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d title', 'drbotax' ),
				$index
			),
			'textarea',
			__( 'A line break starts a second heading line.', 'drbotax' )
		);

		drbotax_register_banner_text(
			$wp_customize,
			'hero_slide_text_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d text', 'drbotax' ),
				$index
			),
			'textarea'
		);

		drbotax_register_banner_text(
			$wp_customize,
			'hero_slide_button_label_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d button text', 'drbotax' ),
				$index
			),
			'text',
			__( 'Leave empty to hide the button.', 'drbotax' )
		);

		drbotax_register_banner_text(
			$wp_customize,
			'hero_slide_button_url_' . $index,
			sprintf(
				/* translators: %d: slide number. */
				__( 'Slide %d button link', 'drbotax' ),
				$index
			),
			'url',
			__( 'Leave empty to link to the shop.', 'drbotax' )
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

	drbotax_register_text( $wp_customize, 'amazing_eyebrow', __( 'Amazing offer eyebrow', 'drbotax' ), 'drbotax_homepage' );
	drbotax_register_text(
		$wp_customize,
		'amazing_heading',
		__( 'Amazing offer heading', 'drbotax' ),
		'drbotax_homepage',
		'textarea',
		__( 'A line break starts a second heading line.', 'drbotax' )
	);
	drbotax_register_text(
		$wp_customize,
		'amazing_text',
		__( 'Amazing offer text', 'drbotax' ),
		'drbotax_homepage',
		'textarea'
	);
	drbotax_register_text( $wp_customize, 'amazing_link_label', __( 'Amazing offer link label', 'drbotax' ), 'drbotax_homepage' );
	drbotax_register_text(
		$wp_customize,
		'amazing_url',
		__( 'Amazing offer link', 'drbotax' ),
		'drbotax_homepage',
		'url',
		__( 'Leave empty to link to products on sale.', 'drbotax' )
	);

	drbotax_register_text( $wp_customize, 'routine_title', __( 'Routine heading', 'drbotax' ), 'drbotax_homepage' );
	drbotax_register_text(
		$wp_customize,
		'routine_text',
		__( 'Routine text', 'drbotax' ),
		'drbotax_homepage',
		'textarea'
	);
	drbotax_register_text( $wp_customize, 'routine_link_label', __( 'Routine link label', 'drbotax' ), 'drbotax_homepage' );
	drbotax_register_text(
		$wp_customize,
		'routine_url',
		__( 'Routine link', 'drbotax' ),
		'drbotax_homepage',
		'url',
		__( 'Leave empty to link to the shop.', 'drbotax' )
	);
}

/**
 * Default copy for one banner Customizer field.
 *
 * @param string $key Theme-mod suffix.
 * @return string
 */
function drbotax_banner_control_default( $key ) {
	if ( preg_match( '/^hero_slide_(eyebrow|title|text|button_label|button_url)_(\d+)$/', $key, $matches ) ) {
		$field = $matches[1];
		$index = absint( $matches[2] );

		if ( 1 === $index ) {
			return drbotax_banner_legacy_value( $field );
		}

		return '';
	}

	$content = drbotax_get_content_defaults();

	return isset( $content[ $key ] ) ? $content[ $key ] : '';
}

/**
 * Add a banner text, textarea, or URL control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $key          Theme-mod suffix.
 * @param string               $label        Control label.
 * @param string               $type         text, textarea, or url.
 * @param string               $description  Optional help text.
 */
function drbotax_register_banner_text( $wp_customize, $key, $label, $type = 'text', $description = '' ) {
	$sanitize = 'sanitize_text_field';

	if ( 'textarea' === $type ) {
		$sanitize = 'sanitize_textarea_field';
	} elseif ( 'url' === $type ) {
		$sanitize = 'drbotax_sanitize_url';
	}

	$wp_customize->add_setting(
		'drbotax_' . $key,
		array(
			'default'           => drbotax_banner_control_default( $key ),
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'drbotax_' . $key,
		array(
			'label'       => $label,
			'description' => $description,
			'section'     => 'drbotax_homepage_banner',
			'type'        => $type,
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
 * @param string               $section      Section id.
 */
function drbotax_register_banner_image( $wp_customize, $id, $label, $description = '', $section = 'drbotax_homepage' ) {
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
				'section'     => $section,
				'mime_type'   => 'image',
			)
		)
	);
}
