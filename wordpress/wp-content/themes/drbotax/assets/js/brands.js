(function () {
	"use strict";

	var root = document.querySelector( "[data-brand-strip]" );

	if ( ! root || "function" !== typeof KeenSlider ) {
		return;
	}

	var track = root.querySelector( "[data-brand-strip-track]" );
	var slides = root.querySelectorAll( "[data-brand-slide]" );

	if ( ! track || slides.length < 2 ) {
		return;
	}

	var reduce = window.matchMedia( "(prefers-reduced-motion: reduce)" ).matches;
	var rtl = "rtl" === document.documentElement.dir;
	var duration = reduce ? 0 : 560;
	var interval = 1800;
	var timer;
	var hovering = false;

	var slider = new KeenSlider( track, {
		loop: true,
		rtl: rtl,
		selector: ".brand-strip__slide",
		slides: {
			perView: 2.2,
			spacing: 12,
		},
		breakpoints: {
			"(min-width: 40rem)": {
				slides: {
					perView: 4,
					spacing: 16,
				},
			},
			"(min-width: 64rem)": {
				slides: {
					perView: 6,
					spacing: 16,
				},
			},
		},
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
	 * True while a brand is hovered or focused, the tab is hidden, or motion is reduced.
	 *
	 * @return {boolean} Whether autoplay should wait.
	 */
	function held() {
		return reduce || document.hidden || hovering || null !== root.querySelector( ":focus" );
	}

	/**
	 * Nudge the track so the brands drift to the right after a short rest.
	 */
	function schedule() {
		clearTimer();

		if ( held() ) {
			return;
		}

		timer = window.setTimeout( function () {
			advanceRight();
		}, interval );
	}

	/**
	 * Move one brand so the row appears to travel toward the right edge.
	 */
	function advanceRight() {
		if ( rtl ) {
			slider.next();
		} else {
			slider.prev();
		}
	}

	/**
	 * Keep keyboard focus on brands that are actually in view.
	 *
	 * @param {object} instance Keen Slider instance.
	 */
	function sync( instance ) {
		var details = instance.track.details;

		slides.forEach( function ( slide, index ) {
			var visible = details.slides[ index ] && details.slides[ index ].portion > 0.4;
			var links = slide.querySelectorAll( "a" );

			slide.setAttribute( "aria-hidden", visible ? "false" : "true" );

			links.forEach( function ( link ) {
				if ( visible ) {
					link.removeAttribute( "tabindex" );
				} else {
					link.setAttribute( "tabindex", "-1" );
				}
			} );
		} );
	}

	root.addEventListener( "keydown", function ( event ) {
		if ( "ArrowLeft" !== event.key && "ArrowRight" !== event.key ) {
			return;
		}

		if ( event.target && event.target.closest( "a, button, input, textarea, select" ) ) {
			return;
		}

		if ( "ArrowRight" === event.key ) {
			advanceRight();
		} else if ( rtl ) {
			slider.prev();
		} else {
			slider.next();
		}

		event.preventDefault();
	} );

	root.addEventListener( "mouseover", function ( event ) {
		if ( event.target.closest( "[data-brand-slide]" ) ) {
			hovering = true;
			clearTimer();
		}
	} );

	root.addEventListener( "mouseout", function ( event ) {
		var next = event.relatedTarget;
		var nextSlide = next && next.closest ? next.closest( "[data-brand-slide]" ) : null;

		if ( nextSlide && root.contains( nextSlide ) ) {
			return;
		}

		hovering = false;
		schedule();
	} );

	root.addEventListener( "focusin", function ( event ) {
		if ( event.target.closest( "[data-brand-slide]" ) ) {
			clearTimer();
		}
	} );

	root.addEventListener( "focusout", function () {
		schedule();
	} );

	document.addEventListener( "visibilitychange", function () {
		if ( document.hidden ) {
			clearTimer();
		} else {
			schedule();
		}
	} );
}() );
