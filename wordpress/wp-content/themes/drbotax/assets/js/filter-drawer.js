(function () {
	"use strict";

	var drawer;
	var panel;
	var openButtons;
	var lastFocus = null;
	var wideQuery = window.matchMedia( "(min-width: 64rem)" );

	function getFocusable( container ) {
		return Array.prototype.slice.call(
			container.querySelectorAll(
				'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
			)
		).filter( function ( el ) {
			return ! el.hasAttribute( "hidden" ) && el.offsetParent !== null;
		} );
	}

	function setExpanded( isOpen ) {
		Array.prototype.forEach.call( openButtons, function ( button ) {
			button.setAttribute( "aria-expanded", isOpen ? "true" : "false" );
		} );
	}

	function openDrawer() {
		if ( ! drawer || wideQuery.matches || drawer.classList.contains( "is-open" ) ) {
			return;
		}

		lastFocus = document.activeElement;
		drawer.hidden = false;
		drawer.setAttribute( "aria-hidden", "false" );
		document.body.classList.add( "is-shop-filters-open" );
		setExpanded( true );

		// Paint the closed (off-canvas) state first, then open so the
		// transform/opacity transitions can run.
		window.requestAnimationFrame( function () {
			window.requestAnimationFrame( function () {
				drawer.classList.add( "is-open" );

				if ( panel ) {
					panel.focus();
				}
			} );
		} );
	}

	function closeDrawer() {
		if ( ! drawer || ! drawer.classList.contains( "is-open" ) ) {
			return;
		}

		drawer.classList.remove( "is-open" );
		document.body.classList.remove( "is-shop-filters-open" );
		setExpanded( false );
		drawer.setAttribute( "aria-hidden", "true" );

		function hideAfterTransition( event ) {
			if ( event.target !== panel && event.target !== drawer.querySelector( ".shop-filters-drawer__overlay" ) ) {
				return;
			}

			if ( event.propertyName !== "transform" && event.propertyName !== "opacity" ) {
				return;
			}

			drawer.removeEventListener( "transitionend", hideAfterTransition );

			if ( ! drawer.classList.contains( "is-open" ) ) {
				drawer.hidden = true;
			}
		}

		drawer.addEventListener( "transitionend", hideAfterTransition );

		window.setTimeout( function () {
			drawer.removeEventListener( "transitionend", hideAfterTransition );

			if ( ! drawer.classList.contains( "is-open" ) && ! drawer.hidden ) {
				drawer.hidden = true;
			}
		}, 400 );

		if ( lastFocus && typeof lastFocus.focus === "function" ) {
			lastFocus.focus();
		}
	}

	function onKeydown( event ) {
		if ( ! drawer || ! drawer.classList.contains( "is-open" ) ) {
			return;
		}

		if ( event.key === "Escape" ) {
			event.preventDefault();
			closeDrawer();
			return;
		}

		if ( event.key !== "Tab" || ! panel ) {
			return;
		}

		var focusable = getFocusable( panel );
		if ( ! focusable.length ) {
			event.preventDefault();
			panel.focus();
			return;
		}

		var first = focusable[0];
		var last = focusable[focusable.length - 1];

		if ( event.shiftKey && document.activeElement === first ) {
			event.preventDefault();
			last.focus();
		} else if ( ! event.shiftKey && document.activeElement === last ) {
			event.preventDefault();
			first.focus();
		}
	}

	function onWideChange() {
		if ( wideQuery.matches ) {
			closeDrawer();
		}
	}

	function init() {
		drawer = document.getElementById( "drbotax-shop-filters" );
		if ( ! drawer ) {
			return;
		}

		panel = drawer.querySelector( ".shop-filters-drawer__panel" );
		openButtons = document.querySelectorAll( "[data-shop-filters-open]" );

		Array.prototype.forEach.call( openButtons, function ( button ) {
			button.addEventListener( "click", function ( event ) {
				event.preventDefault();
				openDrawer();
			} );
		} );

		Array.prototype.forEach.call( drawer.querySelectorAll( "[data-shop-filters-close]" ), function ( el ) {
			el.addEventListener( "click", function ( event ) {
				event.preventDefault();
				closeDrawer();
			} );
		} );

		document.addEventListener( "keydown", onKeydown );

		if ( typeof wideQuery.addEventListener === "function" ) {
			wideQuery.addEventListener( "change", onWideChange );
		} else if ( typeof wideQuery.addListener === "function" ) {
			wideQuery.addListener( onWideChange );
		}
	}

	if ( document.readyState === "loading" ) {
		document.addEventListener( "DOMContentLoaded", init );
	} else {
		init();
	}
})();
