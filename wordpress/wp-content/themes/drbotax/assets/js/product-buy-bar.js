(function () {
	"use strict";

	const buyBar = document.querySelector(".product-buy-bar");
	if (!buyBar) {
		return;
	}

	if (window.ResizeObserver) {
		const observer = new ResizeObserver(([entry]) => {
			const height = entry.borderBoxSize?.[0]?.blockSize ?? buyBar.offsetHeight;
			document.documentElement.style.setProperty("--product-buy-bar-height", `${height}px`);
		});

		observer.observe(buyBar, { box: "border-box" });
	}

	const installment = buyBar.querySelector("[data-buy-bar-installment]");
	const form = buyBar.querySelector("form.cart");
	if (!installment || !form) {
		return;
	}

	const amount = installment.querySelector("[data-buy-bar-installment-amount]");
	const quantity = form.querySelector('input[name="quantity"]');
	const { decimalSeparator, thousandSeparator, digits } = installment.dataset;
	const decimals = Number(installment.dataset.decimals);
	const formatter = new Intl.NumberFormat("en-US", {
		minimumFractionDigits: decimals,
		maximumFractionDigits: decimals,
	});
	let unitPrice = Number(installment.dataset.unitPrice);

	function updateInstallment() {
		if (!(unitPrice > 0)) {
			installment.hidden = true;
			return;
		}

		const value = Number(quantity?.value);
		const count = Number.isFinite(value) && value > 0 ? value : Number(quantity?.min) || 1;
		const formatted = formatter.formatToParts(unitPrice * count / 4).map(({ type, value }) => {
			if (type === "group") {
				return thousandSeparator;
			}
			if (type === "decimal") {
				return decimalSeparator;
			}
			return digits ? value.replace(/[0-9]/g, (digit) => digits[digit]) : value;
		}).join("");

		if (amount.textContent !== formatted) {
			amount.textContent = formatted;
		}
		installment.hidden = false;
	}

	quantity?.addEventListener("input", updateInstallment);
	quantity?.addEventListener("change", updateInstallment);

	if (form.matches(".variations_form")) {
		window.jQuery(form)
			.on("show_variation", (_event, variation, purchasable) => {
				unitPrice = purchasable ? Number(variation.display_price) : 0;
				updateInstallment();
			})
			.on("hide_variation reset_data", () => {
				unitPrice = 0;
				updateInstallment();
			});
	}

	updateInstallment();
})();
