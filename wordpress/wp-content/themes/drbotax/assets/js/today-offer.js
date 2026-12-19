(function () {
	"use strict";

	var root = document.querySelector("[data-today-offer-end]");

	if (!root) {
		return;
	}

	var clock = root.querySelector("[data-today-offer-clock]");
	var end = Date.parse(root.getAttribute("data-today-offer-end"));

	if (!clock || Number.isNaN(end)) {
		return;
	}

	/**
	 * Two digits, rendered by the Farsi-digit font.
	 *
	 * @param {number} value Hour, minute, or second.
	 * @return {string} Padded number.
	 */
	function pad(value) {
		return value < 10 ? "0" + value : String(value);
	}

	/**
	 * Write the time left until the offer ends.
	 */
	function render() {
		var total = Math.max(0, Math.floor((end - Date.now()) / 1000));
		var hours = Math.floor(total / 3600);
		var minutes = Math.floor((total % 3600) / 60);
		var seconds = total % 60;

		clock.textContent = pad(hours) + ":" + pad(minutes) + ":" + pad(seconds);
	}

	render();
	window.setInterval(render, 1000);
})();
