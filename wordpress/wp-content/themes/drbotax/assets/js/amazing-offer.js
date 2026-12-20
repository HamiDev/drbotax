(function () {
	"use strict";

	var root = document.querySelector("[data-amazing-offer]");

	if (!root || "function" !== typeof KeenSlider) {
		return;
	}

	var track = root.querySelector("[data-amazing-offer-track]");
	var slides = root.querySelectorAll(".amazing-offer__slide");
	var prev = root.querySelector("[data-amazing-offer-prev]");
	var next = root.querySelector("[data-amazing-offer-next]");

	if (!track || slides.length < 2) {
		return;
	}

	var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
	var rtl = "rtl" === document.documentElement.dir;
	var duration = reduce ? 0 : 560;
	var interval = 4500;
	var timer;

	var slider = new KeenSlider(track, {
		loop: true,
		rtl: rtl,
		selector: ".amazing-offer__slide",
		slides: {
			perView: 1.15,
			spacing: 12,
		},
		breakpoints: {
			"(min-width: 40rem)": {
				slides: {
					perView: 2,
					spacing: 16,
				},
			},
			"(min-width: 64rem)": {
				slides: {
					perView: 4,
					spacing: 16,
				},
			},
		},
		defaultAnimation: {
			duration: duration,
		},
		created: function (instance) {
			sync(instance);
			schedule();
		},
		slideChanged: function (instance) {
			sync(instance);
			schedule();
		},
		dragStarted: function () {
			clearTimer();
		},
		dragEnded: function () {
			schedule();
		},
	});

	/**
	 * Stop the pending advance.
	 */
	function clearTimer() {
		window.clearTimeout(timer);
	}

	/**
	 * True while the shopper is reading, dragging, or motion is reduced.
	 *
	 * @return {boolean} Whether autoplay should wait.
	 */
	function held() {
		return reduce || document.hidden || root.matches(":hover") || null !== root.querySelector(":focus");
	}

	/**
	 * Show the next products after the current set has rested.
	 */
	function schedule() {
		clearTimer();

		if (held()) {
			return;
		}

		timer = window.setTimeout(function () {
			slider.next();
		}, interval);
	}

	/**
	 * Keep keyboard focus on slides that are actually in view.
	 *
	 * @param {object} instance Keen Slider instance.
	 */
	function sync(instance) {
		var details = instance.track.details;

		slides.forEach(function (slide, index) {
			var visible = details.slides[index] && details.slides[index].portion > 0.4;
			var links = slide.querySelectorAll("a");

			slide.setAttribute("aria-hidden", visible ? "false" : "true");

			links.forEach(function (link) {
				if (visible) {
					link.removeAttribute("tabindex");
				} else {
					link.setAttribute("tabindex", "-1");
				}
			});
		});
	}

	if (prev) {
		prev.addEventListener("click", function () {
			slider.prev();
		});
	}

	if (next) {
		next.addEventListener("click", function () {
			slider.next();
		});
	}

	root.addEventListener("keydown", function (event) {
		var forward;

		if ("ArrowLeft" !== event.key && "ArrowRight" !== event.key) {
			return;
		}

		if (event.target && event.target.closest("a, button, input, textarea, select")) {
			return;
		}

		forward = "ArrowRight" === event.key;

		if (rtl) {
			forward = !forward;
		}

		if (forward) {
			slider.next();
		} else {
			slider.prev();
		}

		event.preventDefault();
	});

	root.addEventListener("mouseenter", clearTimer);
	root.addEventListener("mouseleave", schedule);
	root.addEventListener("focusin", clearTimer);
	root.addEventListener("focusout", schedule);
	document.addEventListener("visibilitychange", function () {
		if (document.hidden) {
			clearTimer();
		} else {
			schedule();
		}
	});
})();
