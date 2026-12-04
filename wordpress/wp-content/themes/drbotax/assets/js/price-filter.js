(function () {
	"use strict";

	function formatPrice( value, currency ) {
		var number = Math.round( Number( value ) || 0 );
		var formatted;

		try {
			formatted = number.toLocaleString( undefined );
		} catch ( error ) {
			formatted = String( number );
		}

		return currency ? formatted + " " + currency : formatted;
	}

	function syncForm( form ) {
		var minInput = form.querySelector( "[data-price-min-range]" );
		var maxInput = form.querySelector( "[data-price-max-range]" );
		var minHidden = form.querySelector( "[data-price-min]" );
		var maxHidden = form.querySelector( "[data-price-max]" );
		var label = form.querySelector( "[data-price-label]" );
		var range = form.querySelector( ".shop-filters__range" );
		var currency = form.getAttribute( "data-currency" ) || "";

		if ( ! minInput || ! maxInput ) {
			return;
		}

		var minBound = Number( minInput.min );
		var maxBound = Number( minInput.max );
		var minVal = Number( minInput.value );
		var maxVal = Number( maxInput.value );

		if ( minVal > maxVal ) {
			if ( document.activeElement === minInput ) {
				maxInput.value = String( minVal );
				maxVal = minVal;
			} else {
				minInput.value = String( maxVal );
				minVal = maxVal;
			}
		}

		if ( minHidden ) {
			minHidden.value = String( minVal );
		}

		if ( maxHidden ) {
			maxHidden.value = String( maxVal );
		}

		if ( range && maxBound > minBound ) {
			var minPct = ( ( minVal - minBound ) / ( maxBound - minBound ) ) * 100;
			var maxPct = ( ( maxVal - minBound ) / ( maxBound - minBound ) ) * 100;
			range.style.setProperty( "--range-min", minPct + "%" );
			range.style.setProperty( "--range-max", maxPct + "%" );
		}

		if ( label ) {
			var template = label.getAttribute( "data-template" ) || "%1$s – %2$s";
			label.textContent = template
				.replace( "%1$s", formatPrice( minVal, currency ) )
				.replace( "%2$s", formatPrice( maxVal, currency ) );
		}
	}

	function bindForm( form ) {
		var minInput = form.querySelector( "[data-price-min-range]" );
		var maxInput = form.querySelector( "[data-price-max-range]" );

		function onInput() {
			syncForm( form );
		}

		if ( minInput ) {
			minInput.addEventListener( "input", onInput );
		}

		if ( maxInput ) {
			maxInput.addEventListener( "input", onInput );
		}

		syncForm( form );
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( "[data-price-filter]" ), bindForm );
	}

	if ( document.readyState === "loading" ) {
		document.addEventListener( "DOMContentLoaded", init );
	} else {
		init();
	}
})();
