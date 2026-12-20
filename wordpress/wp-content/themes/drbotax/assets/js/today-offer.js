(function () {
	"use strict";

	var roots = document.querySelectorAll("[data-offer-end]");

	if (!roots.length) {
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
	 * Split milliseconds into hours, minutes, and seconds.
	 *
	 * @param {number} remaining Milliseconds until the deadline.
	 * @return {{hours: string, minutes: string, seconds: string, stamp: string}}
	 */
	function parts(remaining) {
		var total = Math.max(0, Math.floor(remaining / 1000));
		var hours = Math.floor(total / 3600);
		var minutes = Math.floor((total % 3600) / 60);
		var seconds = total % 60;

		return {
			hours: pad(hours),
			minutes: pad(minutes),
			seconds: pad(seconds),
			stamp: pad(hours) + ":" + pad(minutes) + ":" + pad(seconds),
		};
	}

	/**
	 * Write the time left into one countdown root.
	 *
	 * @param {Element} root Countdown element.
	 */
	function render(root) {
		var end = Date.parse(root.getAttribute("data-offer-end"));
		var clock;
		var time;

		if (Number.isNaN(end)) {
			return;
		}

		time = parts(end - Date.now());
		clock = root.querySelector("[data-offer-clock]");

		if (clock) {
			clock.textContent = time.stamp;
		}

		if (root.querySelector("[data-offer-hours]")) {
			root.querySelector("[data-offer-hours]").textContent = time.hours;
		}

		if (root.querySelector("[data-offer-minutes]")) {
			root.querySelector("[data-offer-minutes]").textContent = time.minutes;
		}

		if (root.querySelector("[data-offer-seconds]")) {
			root.querySelector("[data-offer-seconds]").textContent = time.seconds;
		}
	}

	/**
	 * Refresh every countdown on the page.
	 */
	function tick() {
		roots.forEach(render);
	}

	tick();
	window.setInterval(tick, 1000);
})();
