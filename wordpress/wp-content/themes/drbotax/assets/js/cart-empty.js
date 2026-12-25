(function () {
	"use strict";

	/**
	 * Keep empty-cart body styling in sync when the Cart block hydrates or empties.
	 */
	function whenReady() {
		var target = document.querySelector(".wp-block-woocommerce-cart") || document.body;
		var observer = new MutationObserver(syncBodyClass);

		syncBodyClass();
		observer.observe(target, {
			childList: true,
			subtree: true,
			attributes: true,
			attributeFilter: ["class", "hidden"],
		});
	}

	/**
	 * Mark the cart page empty while the empty-state block is visible.
	 */
	function syncBodyClass() {
		document.body.classList.toggle("drbotax-cart-empty", isEmptyCartVisible());
	}

	/**
	 * True when the Cart block is showing its empty state.
	 *
	 * @return {boolean} Whether the empty cart is on screen.
	 */
	function isEmptyCartVisible() {
		var empty = document.querySelector(".wp-block-woocommerce-empty-cart-block");
		var style;

		if (!empty || empty.hidden) {
			return false;
		}

		style = window.getComputedStyle(empty);

		return "none" !== style.display && "hidden" !== style.visibility;
	}

	whenReady();
})();
