(function () {
	"use strict";

	function setOpen( item, toggle, panel, isOpen ) {
		var label = isOpen
			? toggle.getAttribute( "data-label-collapse" )
			: toggle.getAttribute( "data-label-expand" );

		item.classList.toggle( "is-open", isOpen );
		toggle.setAttribute( "aria-expanded", isOpen ? "true" : "false" );

		if ( label ) {
			toggle.setAttribute( "aria-label", label );
		}

		if ( panel ) {
			panel.hidden = ! isOpen;
		}
	}

	function onToggleClick( event ) {
		var toggle = event.currentTarget;
		var item = toggle.closest( ".shop-filters__cat" );
		var panelId = toggle.getAttribute( "aria-controls" );
		var panel = panelId ? document.getElementById( panelId ) : null;
		var isOpen;

		if ( ! item ) {
			return;
		}

		isOpen = toggle.getAttribute( "aria-expanded" ) !== "true";
		setOpen( item, toggle, panel, isOpen );
	}

	function init() {
		var toggles = document.querySelectorAll( "[data-shop-filter-cat-toggle]" );

		Array.prototype.forEach.call( toggles, function ( toggle ) {
			if ( toggle.getAttribute( "data-shop-filter-cat-ready" ) === "true" ) {
				return;
			}

			toggle.setAttribute( "data-shop-filter-cat-ready", "true" );
			toggle.addEventListener( "click", onToggleClick );
		} );
	}

	if ( document.readyState === "loading" ) {
		document.addEventListener( "DOMContentLoaded", init );
	} else {
		init();
	}
})();
