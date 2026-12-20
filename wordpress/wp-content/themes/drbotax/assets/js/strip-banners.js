(function () {
	"use strict";

	var root = document.querySelector( "[data-strip-banners]" );

	if ( ! root ) {
		return;
	}

	var slides = root.querySelectorAll( ".strip-banners__slide" );
	var pause = root.querySelector( "[data-strip-banners-pause]" );
	var pauseLabel = root.querySelector( "[data-strip-banners-pause-label]" );

	if ( slides.length < 2 ) {
		return;
	}

	var reduce = window.matchMedia( "(prefers-reduced-motion: reduce)" ).matches;
	var duration = Number( root.getAttribute( "data-duration" ) );
	var current = 0;
	var timer;
	var paused = reduce;

	if ( ! duration || duration < 1000 ) {
		duration = 5000;
	}

	/**
	 * Stop the pending advance.
	 */
	function clearTimer() {
		window.clearTimeout( timer );
	}

	/**
	 * True while a shopper is reading a banner link, or the tab is in the background.
	 *
	 * Focus on the pause control does not hold, so Play can resume immediately.
	 *
	 * @return {boolean} Whether autoplay should wait.
	 */
	function held() {
		var focused = root.querySelector( ":focus" );

		if ( paused || document.hidden || root.matches( ":hover" ) ) {
			return true;
		}

		return null !== focused && focused !== pause;
	}

	/**
	 * Show one slide and hide the rest.
	 *
	 * @param {number} index Slide index.
	 */
	function show( index ) {
		current = index;

		slides.forEach( function ( slide, slideIndex ) {
			var active = slideIndex === current;

			slide.classList.toggle( "is-current", active );
			slide.setAttribute( "aria-hidden", active ? "false" : "true" );
		} );
	}

	/**
	 * Advance to the next banner.
	 */
	function next() {
		show( ( current + 1 ) % slides.length );
		schedule();
	}

	/**
	 * Queue the next banner after the current one has rested.
	 */
	function schedule() {
		clearTimer();

		if ( held() ) {
			return;
		}

		timer = window.setTimeout( next, duration );
	}

	/**
	 * Keep the pause control label in sync with autoplay.
	 */
	function syncPause() {
		if ( ! pause || ! pauseLabel ) {
			return;
		}

		pauseLabel.textContent = paused
			? pause.getAttribute( "data-label-play" )
			: pause.getAttribute( "data-label-pause" );
	}

	if ( pause ) {
		pause.addEventListener( "click", function () {
			paused = ! paused;
			syncPause();

			if ( paused ) {
				clearTimer();
			} else {
				schedule();
			}
		} );
	}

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

	if ( reduce ) {
		syncPause();
		return;
	}

	schedule();
}() );
