<?php
/**
 * Homepage testimonials.
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * How many testimonial slots the Customizer offers.
 *
 * @return int
 */
function drbotax_testimonial_slot_count() {
	return 5;
}

/**
 * Saved heading for the testimonials section.
 *
 * @return string
 */
function drbotax_testimonials_heading() {
	return trim( (string) drbotax_mod( 'testimonials_heading' ) );
}

/**
 * One testimonial from a slot, or null when the quote is empty.
 *
 * @param int $index Slot number, starting at 1.
 * @return array{quote: string, name: string}|null
 */
function drbotax_testimonial_slot( $index ) {
	$index = absint( $index );
	$quote = trim( (string) drbotax_mod( 'testimonials_quote_' . $index ) );
	$name  = trim( (string) drbotax_mod( 'testimonials_name_' . $index ) );

	if ( '' === $quote ) {
		return null;
	}

	return array(
		'quote' => $quote,
		'name'  => $name,
	);
}

/**
 * Testimonials for the landing page.
 *
 * Empty slots are skipped. A slot appears when its quote is filled.
 *
 * @return array<int, array{quote: string, name: string}>
 */
function drbotax_get_testimonials() {
	$items = array();
	$count = drbotax_testimonial_slot_count();

	for ( $index = 1; $index <= $count; $index++ ) {
		$item = drbotax_testimonial_slot( $index );

		if ( null !== $item ) {
			$items[] = $item;
		}
	}

	return $items;
}
