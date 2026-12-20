(function () {
	"use strict";

	var root = document.querySelector( "[data-testimonials]" );

	if ( ! root ) {
		return;
	}

	var cards = root.querySelectorAll( "[data-testimonials-card]" );
	var prev = root.querySelector( "[data-testimonials-prev]" );
	var next = root.querySelector( "[data-testimonials-next]" );
	var live = root.querySelector( "[data-testimonials-live]" );
	var stage = root.querySelector( "[data-testimonials-stage]" );

	if ( cards.length < 2 || ! stage ) {
		return;
	}

	var current = 0;
	var rtl = "rtl" === document.documentElement.dir;
	var pointerId = null;
	var startX = 0;
	var swipeThreshold = 40;

	root.classList.add( "is-ready" );
	sync();

	/**
	 * Keep an index inside the card list.
	 *
	 * @param {number} index Raw index.
	 * @return {number} Wrapped index.
	 */
	function wrap( index ) {
		var count = cards.length;

		return ( ( index % count ) + count ) % count;
	}

	/**
	 * Read the visible quote for the live region.
	 *
	 * @param {Element} card Active testimonial card.
	 * @return {string} Quote and name.
	 */
	function announcement( card ) {
		var quote = card.querySelector( ".testimonials__quote" );
		var name = card.querySelector( ".testimonials__name" );
		var text = quote ? quote.textContent.trim() : "";

		if ( name && name.textContent.trim() ) {
			text = text ? text + " — " + name.textContent.trim() : name.textContent.trim();
		}

		return text;
	}

	/**
	 * Mark the front card and the neighbors stacked behind it.
	 */
	function sync() {
		var count = cards.length;
		var prevIndex = wrap( current - 1 );
		var nextIndex = wrap( current + 1 );

		cards.forEach( function ( card, index ) {
			var active = index === current;
			var isPrev = count > 2 && index === prevIndex;
			var isNext = index === nextIndex;

			card.classList.toggle( "is-active", active );
			card.classList.toggle( "is-prev", isPrev );
			card.classList.toggle( "is-next", isNext );
			card.setAttribute( "aria-hidden", active ? "false" : "true" );
		} );
	}

	/**
	 * Move by one card and announce the quote now in front.
	 *
	 * @param {number} delta -1 for previous, 1 for next.
	 */
	function go( delta ) {
		current = wrap( current + delta );
		sync();

		if ( live ) {
			live.textContent = announcement( cards[ current ] );
		}
	}

	if ( prev ) {
		prev.addEventListener( "click", function () {
			go( -1 );
		} );
	}

	if ( next ) {
		next.addEventListener( "click", function () {
			go( 1 );
		} );
	}

	root.addEventListener( "keydown", function ( event ) {
		var forward;

		if ( "ArrowLeft" !== event.key && "ArrowRight" !== event.key ) {
			return;
		}

		if (
			event.target &&
			event.target.closest( "a, button, input, textarea, select" ) &&
			! event.target.closest( "[data-testimonials-prev], [data-testimonials-next]" )
		) {
			return;
		}

		forward = "ArrowRight" === event.key;

		if ( rtl ) {
			forward = ! forward;
		}

		go( forward ? 1 : -1 );
		event.preventDefault();
	} );

	stage.addEventListener( "pointerdown", function ( event ) {
		if ( event.pointerType === "mouse" && 0 !== event.button ) {
			return;
		}

		pointerId = event.pointerId;
		startX = event.clientX;
	} );

	stage.addEventListener( "pointerup", function ( event ) {
		var delta;
		var forward;

		if ( pointerId !== event.pointerId ) {
			return;
		}

		delta = event.clientX - startX;
		pointerId = null;

		if ( Math.abs( delta ) < swipeThreshold ) {
			return;
		}

		forward = delta < 0;

		if ( rtl ) {
			forward = ! forward;
		}

		go( forward ? 1 : -1 );
	} );

	stage.addEventListener( "pointercancel", function () {
		pointerId = null;
	} );
}() );
