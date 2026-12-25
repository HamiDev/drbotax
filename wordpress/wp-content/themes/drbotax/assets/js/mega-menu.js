(function () {
	"use strict";

	var wideQuery = window.matchMedia("(min-width: 64rem)");

	function activateParent(root, parentId) {
		var parents = root.querySelectorAll("[data-mega-parent]");
		var panels = root.querySelectorAll("[data-mega-panel]");
		var index;

		for (index = 0; index < parents.length; index += 1) {
			var parent = parents[index];
			var isActive = parent.getAttribute("data-mega-parent") === parentId;
			var button = parent.querySelector(".mega-menu__parent-btn");

			parent.classList.toggle("is-active", isActive);

			if (button) {
				button.setAttribute("aria-selected", isActive ? "true" : "false");
				button.setAttribute("tabindex", isActive ? "0" : "-1");
			}
		}

		for (index = 0; index < panels.length; index += 1) {
			var panel = panels[index];
			var show = panel.getAttribute("data-mega-panel") === parentId;

			panel.classList.toggle("is-active", show);

			if (show) {
				panel.removeAttribute("hidden");
			} else {
				panel.setAttribute("hidden", "");
			}
		}
	}

	function bindMega(root) {
		var parents = root.querySelectorAll("[data-mega-parent]");
		var index;

		for (index = 0; index < parents.length; index += 1) {
			(function (parent) {
				var parentId = parent.getAttribute("data-mega-parent");
				var button = parent.querySelector(".mega-menu__parent-btn");

				if (!parentId || !button) {
					return;
				}

				button.addEventListener("click", function (event) {
					if (wideQuery.matches) {
						var panel = document.getElementById(button.getAttribute("aria-controls"));
						var category = panel && panel.querySelector(".mega-menu__see-all");

						if (category) {
							window.location.assign(category.href);
							return;
						}
					} else {
						event.stopPropagation();
					}

					activateParent(root, parentId);
				});

				parent.addEventListener("mouseenter", function () {
					if (wideQuery.matches) {
						activateParent(root, parentId);
					}
				});
			})(parents[index]);
		}
	}

	function closeMobileSubmenus(root) {
		var toggles = root.querySelectorAll(".mega-menu__mobile-toggle");
		var index;

		for (index = 0; index < toggles.length; index += 1) {
			var toggle = toggles[index];
			var panelId = toggle.getAttribute("aria-controls");
			var panel = panelId ? document.getElementById(panelId) : null;

			toggle.setAttribute("aria-expanded", "false");

			if (panel) {
				panel.setAttribute("hidden", "");
				panel.style.height = "";
				panel.style.opacity = "";
			}
		}
	}

	function setMobileSubmenuState(toggle, panel, expand) {
		var startHeight;
		var endHeight;

		panel.classList.remove("is-animating");
		panel.removeEventListener("transitionend", panel._drbotaxTransitionEnd);

		if (expand) {
			panel.removeAttribute("hidden");
			panel.style.height = "0px";
			panel.style.opacity = "0";

			window.requestAnimationFrame(function () {
				panel.classList.add("is-animating");
				panel.style.height = panel.scrollHeight + "px";
				panel.style.opacity = "1";
			});

			panel._drbotaxTransitionEnd = function (event) {
				if (event.target !== panel || "height" !== event.propertyName) {
					return;
				}

				panel.classList.remove("is-animating");
				panel.style.height = "auto";
				panel.style.opacity = "1";
				panel.removeEventListener("transitionend", panel._drbotaxTransitionEnd);
			};
		} else {
			startHeight = panel.scrollHeight;
			endHeight = 0;

			panel.style.height = startHeight + "px";
			panel.style.opacity = "1";

			window.requestAnimationFrame(function () {
				panel.classList.add("is-animating");
				panel.style.height = endHeight + "px";
				panel.style.opacity = "0";
			});

			panel._drbotaxTransitionEnd = function (event) {
				if (event.target !== panel || "height" !== event.propertyName) {
					return;
				}

				panel.classList.remove("is-animating");
				panel.setAttribute("hidden", "");
				panel.style.height = "";
				panel.style.opacity = "";
				panel.removeEventListener("transitionend", panel._drbotaxTransitionEnd);
			};
		}

		panel.addEventListener("transitionend", panel._drbotaxTransitionEnd);
		toggle.setAttribute("aria-expanded", expand ? "true" : "false");
	}

	function bindMobileSubmenus(root) {
		var toggles = root.querySelectorAll(".mega-menu__mobile-toggle");
		var index;

		for (index = 0; index < toggles.length; index += 1) {
			(function (toggle) {
				var panelId = toggle.getAttribute("aria-controls");
				var panel = panelId ? document.getElementById(panelId) : null;

				if (!panel) {
					return;
				}

				toggle.addEventListener("click", function () {
					var expanded;

					if (wideQuery.matches) {
						return;
					}

					expanded = toggle.getAttribute("aria-expanded") === "true";
					setMobileSubmenuState(toggle, panel, !expanded);
				});
			})(toggles[index]);
		}

		if (typeof wideQuery.addEventListener === "function") {
			wideQuery.addEventListener("change", function (event) {
				if (event.matches) {
					closeMobileSubmenus(root);
				}
			});
		}
	}

	function bindTriggers() {
		var items = document.querySelectorAll(".primary-menu > .menu-item.drbotax-mega");
		var index;

		for (index = 0; index < items.length; index += 1) {
			(function (item) {
				var link = item.querySelector(":scope > a");
				var closeTimer = null;

				function openMega() {
					window.clearTimeout(closeTimer);
					item.classList.add("is-mega-open");
				}

				function scheduleClose() {
					window.clearTimeout(closeTimer);
					closeTimer = window.setTimeout(function () {
						item.classList.remove("is-mega-open");
					}, 200);
				}

				if (!link) {
					return;
				}

				item.addEventListener("mouseenter", function () {
					if (wideQuery.matches) {
						openMega();
					}
				});

				item.addEventListener("mouseleave", function () {
					if (wideQuery.matches) {
						scheduleClose();
					}
				});

				link.addEventListener("focus", function () {
					if (wideQuery.matches) {
						openMega();
					}
				});

				item.addEventListener("focusout", function (event) {
					if (!wideQuery.matches) {
						return;
					}

					if (event.relatedTarget && item.contains(event.relatedTarget)) {
						return;
					}

					scheduleClose();
				});

				link.addEventListener("click", function (event) {
					if (wideQuery.matches) {
						return;
					}

					event.preventDefault();
					item.classList.toggle("is-mega-open");
				});
			})(items[index]);
		}
	}

	function bindBottomShop() {
		var toggle = document.getElementById("drbotax-bottom-shop");
		var sheet = document.getElementById("drbotax-bottom-sheet");
		var label = document.querySelector(".bottom-nav__item--shop");

		if (!toggle) {
			return;
		}

		function syncSheet() {
			var open = toggle.checked && !wideQuery.matches;

			if (wideQuery.matches && toggle.checked) {
				toggle.checked = false;
				open = false;
			}

			if (label) {
				label.setAttribute("aria-expanded", open ? "true" : "false");
			}

			if (sheet) {
				sheet.setAttribute("aria-hidden", open ? "false" : "true");
			}
		}

		toggle.addEventListener("change", syncSheet);

		if (typeof wideQuery.addEventListener === "function") {
			wideQuery.addEventListener("change", syncSheet);
		}

		syncSheet();
	}

	function bindHeaderMega() {
		var nav = document.querySelector(".site-header__nav");

		if (!nav || nav.getAttribute("data-header-mega") === "ready") {
			return;
		}

		nav.setAttribute("data-header-mega", "ready");

		var button = nav.querySelector(".site-header__categories");
		var panel = document.getElementById("drbotax-header-mega");

		if (!button || !panel) {
			return;
		}

		var closeTimer = null;

		function openMega() {
			window.clearTimeout(closeTimer);
			nav.classList.add("is-mega-open");
			button.setAttribute("aria-expanded", "true");
			panel.hidden = false;
		}

		function closeMega() {
			nav.classList.remove("is-mega-open");
			button.setAttribute("aria-expanded", "false");
			panel.hidden = true;
		}

		function scheduleClose() {
			window.clearTimeout(closeTimer);
			closeTimer = window.setTimeout(closeMega, 200);
		}

		button.addEventListener("mouseenter", function () {
			if (wideQuery.matches) {
				openMega();
			}
		});

		panel.addEventListener("mouseenter", function () {
			if (wideQuery.matches) {
				openMega();
			}
		});

		button.addEventListener("mouseleave", function () {
			if (wideQuery.matches) {
				scheduleClose();
			}
		});

		panel.addEventListener("mouseleave", function () {
			if (wideQuery.matches) {
				scheduleClose();
			}
		});

		button.addEventListener("focus", function () {
			if (wideQuery.matches) {
				openMega();
			}
		});

		nav.addEventListener("focusout", function (event) {
			if (!wideQuery.matches) {
				return;
			}

			if (event.relatedTarget && nav.contains(event.relatedTarget)) {
				return;
			}

			scheduleClose();
		});

		button.addEventListener("click", function () {
			if (wideQuery.matches) {
				return;
			}

			if (nav.classList.contains("is-mega-open")) {
				closeMega();
			} else {
				openMega();
			}
		});

		document.addEventListener("keydown", function (event) {
			if ("Escape" !== event.key || !nav.classList.contains("is-mega-open")) {
				return;
			}

			closeMega();
			button.focus();
		});

		document.addEventListener("click", function (event) {
			if (!nav.classList.contains("is-mega-open") || nav.contains(event.target)) {
				return;
			}

			closeMega();
		});
	}

	function init() {
		var menus = document.querySelectorAll("[data-mega-menu]");
		var index;

		for (index = 0; index < menus.length; index += 1) {
			bindMega(menus[index]);
			bindMobileSubmenus(menus[index]);
		}

		bindTriggers();
		bindHeaderMega();
		bindBottomShop();
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", init);
	} else {
		init();
	}
})();
