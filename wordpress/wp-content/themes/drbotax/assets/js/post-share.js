(function () {
	"use strict";

	var buttons = document.querySelectorAll("[data-post-share]");

	if (!buttons.length) {
		return;
	}

	var strings = window.drbotaxPostShare || {};
	var copied = strings.copied || "Link copied";
	var failed = strings.failed || "Could not share this article";
	var shareLabel = strings.share || "Share article";

	function setStatus(button, message) {
		var status = button.parentNode.querySelector("[data-post-share-status]");
		var label = button.querySelector(".post-share__label");

		if (status) {
			status.textContent = message;
		}

		if (label) {
			label.textContent = message;
			window.setTimeout(function () {
				label.textContent = shareLabel;
			}, 2200);
		}
	}

	function copyLinkFallback(url) {
		return new Promise(function (resolve, reject) {
			var field = document.createElement("textarea");
			field.value = url;
			field.setAttribute("readonly", "");
			field.style.position = "absolute";
			field.style.left = "-9999px";
			document.body.appendChild(field);
			field.select();

			try {
				if (document.execCommand("copy")) {
					resolve();
				} else {
					reject(new Error("copy failed"));
				}
			} catch (error) {
				reject(error);
			}

			document.body.removeChild(field);
		});
	}

	function copyLink(url) {
		if (navigator.clipboard && navigator.clipboard.writeText) {
			return navigator.clipboard.writeText(url).catch(function () {
				return copyLinkFallback(url);
			});
		}

		return copyLinkFallback(url);
	}

	buttons.forEach(function (button) {
		button.addEventListener("click", function () {
			var url = button.getAttribute("data-share-url") || window.location.href;
			var title = button.getAttribute("data-share-title") || document.title;

			if (navigator.share) {
				navigator
					.share({
						title: title,
						url: url,
					})
					.catch(function () {
						copyLink(url)
							.then(function () {
								setStatus(button, copied);
							})
							.catch(function () {
								setStatus(button, failed);
							});
					});
				return;
			}

			copyLink(url)
				.then(function () {
					setStatus(button, copied);
				})
				.catch(function () {
					setStatus(button, failed);
				});
		});
	});
})();
