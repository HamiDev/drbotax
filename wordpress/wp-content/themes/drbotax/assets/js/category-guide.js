(function () {
	"use strict";

	var guides = document.querySelectorAll("[data-category-guide]");

	if (!guides.length) {
		return;
	}

	function collapsedHeight() {
		var value = window
			.getComputedStyle(document.documentElement)
			.getPropertyValue("--shop-guide-max-height")
			.trim();
		var parsed = parseFloat(value);

		return parsed > 0 ? parsed : 150;
	}

	function measureExpandedHeight(guide) {
		var clone = guide.cloneNode(true);
		var width = guide.getBoundingClientRect().width;

		clone.setAttribute("aria-hidden", "true");
		clone.style.position = "absolute";
		clone.style.visibility = "hidden";
		clone.style.pointerEvents = "none";
		clone.style.insetInlineStart = "0";
		clone.style.insetBlockStart = "0";
		clone.style.inlineSize = width + "px";
		clone.style.maxHeight = "none";
		clone.style.transition = "none";
		clone.classList.add("is-collapsible");
		clone.classList.remove("is-open", "is-ready");

		document.body.appendChild(clone);

		var height = Math.ceil(clone.getBoundingClientRect().height);

		clone.remove();

		return height;
	}

	function setExpandedHeight(guide) {
		guide.style.setProperty(
			"--shop-guide-expanded-height",
			measureExpandedHeight(guide) + "px"
		);
	}

	function setOpen(guide, toggle, isOpen) {
		var label = isOpen
			? toggle.getAttribute("data-label-collapse")
			: toggle.getAttribute("data-label-expand");
		var text = toggle.querySelector("[data-category-guide-label]");

		if (isOpen) {
			setExpandedHeight(guide);
		}

		guide.classList.toggle("is-open", isOpen);
		toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");

		if (text && label) {
			text.textContent = label;
		}
	}

	function syncGuide(guide) {
		var toggle = guide.querySelector("[data-category-guide-toggle]");
		var wasOpen = guide.classList.contains("is-open");
		var maxHeight = collapsedHeight();

		guide.classList.remove("is-collapsible", "is-open", "is-ready");
		guide.style.removeProperty("--shop-guide-expanded-height");

		if (toggle) {
			toggle.hidden = true;
			toggle.setAttribute("aria-expanded", "false");
		}

		if (!toggle || measureExpandedHeight(guide) <= maxHeight + 1) {
			return;
		}

		guide.classList.add("is-collapsible");
		guide.scrollTop = 0;
		toggle.hidden = false;
		setOpen(guide, toggle, wasOpen);

		window.requestAnimationFrame(function () {
			guide.classList.add("is-ready");
		});
	}

	Array.prototype.forEach.call(guides, function (guide) {
		var toggle = guide.querySelector("[data-category-guide-toggle]");

		if (!toggle) {
			return;
		}

		toggle.addEventListener("click", function () {
			setOpen(guide, toggle, !guide.classList.contains("is-open"));
		});

		syncGuide(guide);
	});

	window.addEventListener("resize", function () {
		Array.prototype.forEach.call(guides, function (guide) {
			if (guide.classList.contains("is-open")) {
				setExpandedHeight(guide);
				return;
			}

			syncGuide(guide);
		});
	});
})();
