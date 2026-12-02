(function () {
	"use strict";

	var root = document.querySelector( "[data-banner]" );

	if ( ! root || "function" !== typeof KeenSlider ) {
		return;
	}

	var frame = root.closest( ".banner__frame" );
	var slides = root.querySelectorAll( ".banner__slide" );

	if ( ! frame || slides.length < 2 ) {
		return;
	}

	var reduce = window.matchMedia( "(prefers-reduced-motion: reduce)" ).matches;
	var rtl = "rtl" === document.documentElement.dir;
	var prev = frame.querySelector( "[data-banner-prev]" );
	var next = frame.querySelector( "[data-banner-next]" );
	var dots = frame.querySelectorAll( "[data-banner-dot]" );
	var duration = reduce ? 0 : 560;
	var interval = 3000;
	var timer;

	var slider = new KeenSlider( root, {
		loop: true,
		rtl: rtl,
		defaultAnimation: {
			duration: duration,
		},
		created: function ( instance ) {
			sync( instance );
			schedule();
		},
		slideChanged: function ( instance ) {
			sync( instance );
			schedule();
		},
		dragStarted: function () {
			clearTimer();
		},
		dragEnded: function () {
			schedule();
		},
	} );

	/**
	 * Stop the pending advance.
	 */
	function clearTimer() {
		window.clearTimeout( timer );
	}

	/**
	 * True while the shopper is reading or the tab is hidden.
	 *
	 * @return {boolean} Whether autoplay should wait.
	 */
	function held() {
		return document.hidden || frame.matches( ":hover" ) || null !== frame.querySelector( ":focus-visible" );
	}

	/**
	 * Show the next slide after the current one has rested.
	 */
	function schedule() {
		clearTimer();

		if ( held() ) {
			return;
		}

		timer = window.setTimeout( function () {
			slider.next();
		}, interval );
	}

	/**
	 * Mark the visible slide and the matching dot.
	 *
	 * @param {object} instance Keen Slider instance.
	 */
	function sync( instance ) {
		var current = instance.track.details.rel;

		slides.forEach( function ( slide, index ) {
			var active = index === current;

			slide.setAttribute( "aria-hidden", active ? "false" : "true" );
			slide.classList.toggle( "is-current", active );
		} );

		dots.forEach( function ( dot, index ) {
			var active = index === current;

			dot.classList.toggle( "is-active", active );

			if ( active ) {
				dot.setAttribute( "aria-current", "true" );
			} else {
				dot.removeAttribute( "aria-current" );
			}
		} );
	}

	if ( prev ) {
		prev.addEventListener( "click", function () {
			slider.prev();
		} );
	}

	if ( next ) {
		next.addEventListener( "click", function () {
			slider.next();
		} );
	}

	dots.forEach( function ( dot ) {
		dot.addEventListener( "click", function () {
			var index = Number( dot.getAttribute( "data-banner-dot" ) );

			slider.moveToIdx( index );
		} );
	} );

	frame.addEventListener( "mouseenter", clearTimer );
	frame.addEventListener( "mouseleave", schedule );
	frame.addEventListener( "focusin", clearTimer );
	frame.addEventListener( "focusout", schedule );
	document.addEventListener( "visibilitychange", function () {
		if ( document.hidden ) {
			clearTimer();
		} else {
			schedule();
		}
	} );

	frame.addEventListener( "keydown", function ( event ) {
		var forward;

		if ( "ArrowLeft" !== event.key && "ArrowRight" !== event.key ) {
			return;
		}

		forward = "ArrowRight" === event.key;

		if ( rtl ) {
			forward = ! forward;
		}

		if ( forward ) {
			slider.next();
		} else {
			slider.prev();
		}

		event.preventDefault();
	} );
}() );
