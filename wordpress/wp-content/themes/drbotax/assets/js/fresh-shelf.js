(function () {
	"use strict";

	var slider;
	var timer;
	var booted = false;

	/**
	 * Start the shelf once its track is visible and measurable.
	 * The cart block can hide or replace the empty state after first paint.
	 */
	function whenReady() {
		var target = document.querySelector(".wp-block-woocommerce-cart") || document.body;
		var observer = new MutationObserver(bootIfVisible);

		bootIfVisible();
		observer.observe(target, {
			childList: true,
			subtree: true,
			attributes: true,
			attributeFilter: ["class", "hidden"],
		});
		window.addEventListener("resize", bootIfVisible);
	}

	/**
	 * Boot or refresh the slider when the shelf track has a width.
	 */
	function bootIfVisible() {
		var root = document.querySelector("[data-fresh-shelf]");
		var track = root ? root.querySelector("[data-fresh-shelf-track]") : null;

		if (!track || track.getBoundingClientRect().width < 1) {
			return;
		}

		if (slider && slider.container && document.contains(slider.container) && slider.container === track) {
			if ("" === track.querySelector(".fresh-shelf__slide").style.minWidth) {
				slider.update();
			}
			return;
		}

		boot();
	}

	/**
	 * Bind Keen Slider to the newest-products shelf.
	 */
	function boot() {
		var root = document.querySelector("[data-fresh-shelf]");

		if (!root || "function" !== typeof KeenSlider) {
			return;
		}

		if (slider) {
			slider.destroy();
			slider = null;
			booted = false;
		}

		var track = root.querySelector("[data-fresh-shelf-track]");
		var slides = root.querySelectorAll(".fresh-shelf__slide");
		var prev = root.querySelector("[data-fresh-shelf-prev]");
		var next = root.querySelector("[data-fresh-shelf-next]");

		if (!track || slides.length < 2) {
			return;
		}

		booted = true;

		var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		var rtl = "rtl" === document.documentElement.dir;
		var duration = reduce ? 0 : 560;
		var interval = 4500;

		slider = new KeenSlider(track, {
			loop: true,
			rtl: rtl,
			selector: ".fresh-shelf__slide",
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
				sync(instance, slides);
				schedule(root, reduce, interval);
			},
			slideChanged: function (instance) {
				sync(instance, slides);
				schedule(root, reduce, interval);
			},
			dragStarted: function () {
				clearTimer();
			},
			dragEnded: function () {
				schedule(root, reduce, interval);
			},
		});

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
		root.addEventListener("mouseleave", function () {
			schedule(root, reduce, interval);
		});
		root.addEventListener("focusin", clearTimer);
		root.addEventListener("focusout", function () {
			schedule(root, reduce, interval);
		});
		document.addEventListener("visibilitychange", function () {
			if (document.hidden) {
				clearTimer();
			} else {
				schedule(root, reduce, interval);
			}
		});

		window.requestAnimationFrame(function () {
			refresh(track);
		});
	}

	/**
	 * Re-measure slides if the cart block replaced the shelf after init.
	 *
	 * @param {HTMLElement} track Slider track.
	 */
	function refresh(track) {
		var slide;

		if (!slider || !track) {
			return;
		}

		slide = track.querySelector(".fresh-shelf__slide");

		if (slide && "" === slide.style.minWidth) {
			slider.update();
		}
	}

	/**
	 * Stop the pending advance.
	 */
	function clearTimer() {
		window.clearTimeout(timer);
	}

	/**
	 * True while the shopper is reading, dragging, or motion is reduced.
	 *
	 * @param {HTMLElement} root Shelf root.
	 * @param {boolean} reduce Whether reduced motion is preferred.
	 * @return {boolean} Whether autoplay should wait.
	 */
	function held(root, reduce) {
		return reduce || document.hidden || root.matches(":hover") || null !== root.querySelector(":focus");
	}

	/**
	 * Show the next products after the current set has rested.
	 *
	 * @param {HTMLElement} root Shelf root.
	 * @param {boolean} reduce Whether reduced motion is preferred.
	 * @param {number} interval Autoplay delay in milliseconds.
	 */
	function schedule(root, reduce, interval) {
		clearTimer();

		if (held(root, reduce)) {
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
	 * @param {NodeList} slides Shelf slides.
	 */
	function sync(instance, slides) {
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

	whenReady();
})();
