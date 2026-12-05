(function () {
	"use strict";

	function parseBound( value, fallback ) {
		var parsed = parseFloat( value );

		return Number.isFinite( parsed ) ? parsed : fallback;
	}

	function clamp( value, min, max ) {
		if ( value < min ) {
			return min;
		}

		if ( max > 0 && value > max ) {
			return max;
		}

		return value;
	}

	function stepQuantity( input, direction ) {
		var min = parseBound( input.getAttribute( "min" ), 1 );
		var max = parseBound( input.getAttribute( "max" ), 0 );
		var step = parseBound( input.getAttribute( "step" ), 1 );
		var current = parseBound( input.value, min );
		var next = clamp( current + direction * step, min, max );

		if ( next === current ) {
			return;
		}

		input.value = String( next );
		input.dispatchEvent( new Event( "change", { bubbles: true } ) );
	}

	function onClick( event ) {
		var button = event.target.closest( ".product-quantity__button" );

		if ( ! button ) {
			return;
		}

		var wrapper = button.closest( ".product-quantity" );

		if ( ! wrapper ) {
			return;
		}

		var input = wrapper.querySelector( ".product-quantity__input, input.qty" );

		if ( ! input || input.readOnly || input.disabled ) {
			return;
		}

		event.preventDefault();

		if ( button.classList.contains( "product-quantity__button--minus" ) ) {
			stepQuantity( input, -1 );
			return;
		}

		if ( button.classList.contains( "product-quantity__button--plus" ) ) {
			stepQuantity( input, 1 );
		}
	}

	document.addEventListener( "click", onClick );
})();
