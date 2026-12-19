(function () {
	"use strict";

	var root = document.querySelector( "[data-banner]" );

	if ( ! root || "function" !== typeof KeenSlider ) {
		return;
	}

	var track = root.querySelector( "[data-banner-track]" );
	var slides = root.querySelectorAll( ".home-hero__slide" );

	if ( ! track || slides.length < 2 ) {
		return;
	}

	var reduce = window.matchMedia( "(prefers-reduced-motion: reduce)" ).matches;
	var rtl = "rtl" === document.documentElement.dir;
	var dots = root.querySelectorAll( "[data-banner-dot]" );
	var duration = reduce ? 0 : 560;
	var interval = 5000;
	var timer;

	var slider = new KeenSlider( track, {
		loop: true,
		rtl: rtl,
		selector: ".home-hero__slide",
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
	 * True while the shopper is reading, dragging, or motion is reduced.
	 *
	 * @return {boolean} Whether autoplay should wait.
	 */
	function held() {
		return reduce || document.hidden || root.matches( ":hover" ) || null !== root.querySelector( ":focus" );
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

		if ( document.activeElement && document.activeElement.closest( "[data-banner-dot]" ) && dots[ current ] ) {
			dots[ current ].focus();
		}
	}

	dots.forEach( function ( dot ) {
		dot.addEventListener( "click", function () {
			var index = Number( dot.getAttribute( "data-banner-dot" ) );

			slider.moveToIdx( index );
		} );
	} );

	root.addEventListener( "keydown", function ( event ) {
		var forward;

		if ( "ArrowLeft" !== event.key && "ArrowRight" !== event.key ) {
			return;
		}

		if ( event.target && event.target.closest( "a, button, input, textarea, select" ) && ! event.target.closest( "[data-banner-dot]" ) ) {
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

	root.addEventListener( "mouseenter", clearTimer );
	root.addEventListener( "mouseleave", schedule );
	root.addEventListener( "focusin", clearTimer );
	root.addEventListener( "focusout", schedule );
	document.addEventListener( "visibilitychange", function () {
		if ( document.hidden ) {
			clearTimer();
		} else {
			schedule();
		}
	} );
}() );
