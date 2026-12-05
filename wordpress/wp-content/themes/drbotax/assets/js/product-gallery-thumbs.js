(function () {
	"use strict";

	var MAX_STATIC = 6;
	var THUMB_SELECTOR = ".product-gallery .flex-control-thumbs";
	var initialized = false;

	function labels() {
		return window.drbotaxProductGallery || {};
	}

	function enhanceThumbs( thumbs ) {
		if ( ! thumbs || thumbs.getAttribute( "data-drbotax-thumbs" ) === "ready" ) {
			return;
		}

		var items = thumbs.querySelectorAll( ":scope > li" );
		var count = items.length;

		if ( count < 1 ) {
			return;
		}

		thumbs.setAttribute( "data-drbotax-thumbs", "ready" );
		thumbs.classList.add( "product-gallery__thumbs" );

		if ( count <= MAX_STATIC ) {
			thumbs.classList.add( "product-gallery__thumbs--centered" );
			return;
		}

		var copy = labels();
		var shell = document.createElement( "div" );
		shell.className = "product-gallery__thumbs-shell";

		var prev = document.createElement( "button" );
		prev.type = "button";
		prev.className = "product-gallery__thumbs-nav product-gallery__thumbs-nav--prev";
		prev.setAttribute( "aria-label", copy.prev || "Previous thumbnails" );
		prev.innerHTML = '<span class="icon-CaretCircleRight" aria-hidden="true"></span>';

		var next = document.createElement( "button" );
		next.type = "button";
		next.className = "product-gallery__thumbs-nav product-gallery__thumbs-nav--next";
		next.setAttribute( "aria-label", copy.next || "Next thumbnails" );
		next.innerHTML = '<span class="icon-CaretCircleLeft" aria-hidden="true"></span>';

		thumbs.parentNode.insertBefore( shell, thumbs );
		shell.appendChild( prev );
		shell.appendChild( thumbs );
		shell.appendChild( next );

		thumbs.classList.add( "product-gallery__thumbs--carousel" );

		function updateNav() {
			var maxScroll = thumbs.scrollWidth - thumbs.clientWidth;
			var atStart = thumbs.scrollLeft <= 2;
			var atEnd = thumbs.scrollLeft >= maxScroll - 2;

			// RTL scrollLeft can be negative or inverted depending on the browser.
			if ( "rtl" === document.documentElement.dir ) {
				atStart = Math.abs( thumbs.scrollLeft ) <= 2;
				atEnd = Math.abs( thumbs.scrollLeft ) >= maxScroll - 2;
			}

			prev.disabled = atStart;
			next.disabled = atEnd;
			prev.setAttribute( "aria-disabled", atStart ? "true" : "false" );
			next.setAttribute( "aria-disabled", atEnd ? "true" : "false" );
		}

		function scrollByPage( direction ) {
			var amount = Math.max( thumbs.clientWidth * 0.75, 120 );
			var delta = direction * amount;

			if ( "rtl" === document.documentElement.dir ) {
				delta = -delta;
			}

			thumbs.scrollBy( { left: delta, behavior: "smooth" } );
		}

		prev.addEventListener( "click", function () {
			scrollByPage( -1 );
		} );

		next.addEventListener( "click", function () {
			scrollByPage( 1 );
		} );

		thumbs.addEventListener( "scroll", updateNav, { passive: true } );
		window.addEventListener( "resize", updateNav );
		updateNav();
	}

	function tryEnhance() {
		var thumbs = document.querySelector( THUMB_SELECTOR );

		if ( thumbs && thumbs.children.length ) {
			enhanceThumbs( thumbs );
			initialized = true;
			return true;
		}

		return false;
	}

	function boot() {
		if ( tryEnhance() ) {
			return;
		}

		var gallery = document.querySelector( ".product-gallery" );

		if ( ! gallery ) {
			return;
		}

		var observer = new MutationObserver( function () {
			if ( tryEnhance() ) {
				observer.disconnect();
			}
		} );

		observer.observe( gallery, { childList: true, subtree: true } );

		window.setTimeout( function () {
			observer.disconnect();
			tryEnhance();
		}, 4000 );
	}

	if ( document.readyState === "loading" ) {
		document.addEventListener( "DOMContentLoaded", boot );
	} else {
		boot();
	}

	if ( window.jQuery ) {
		window.jQuery( document.body ).on( "wc-product-gallery-after-init", function () {
			if ( ! initialized ) {
				tryEnhance();
			}
		} );
	}
})();
