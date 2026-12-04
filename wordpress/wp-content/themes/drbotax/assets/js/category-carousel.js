( function () {
	"use strict";

	var root = document.querySelector( "[data-category-carousel]" );

	if ( ! root || "function" !== typeof KeenSlider ) {
		return;
	}

	var slideCount = root.children.length;

	if ( slideCount < 2 ) {
		return;
	}

	if ( slideCount <= 4 ) {
		root.classList.add( "home-categories__slider--static" );
		return;
	}

	new KeenSlider( root, {
		rtl: "rtl" === document.documentElement.dir,
		initial: 0,
		renderMode: "performance",
		breakpoints: {
			"(min-width: 48rem)": {
				slides: {
					perView: 3,
					spacing: 24,
				},
			},
			"(min-width: 60rem)": {
				slides: {
					perView: 4,
					spacing: 24,
				},
			},
		},
		slides: {
			perView: 2,
			spacing: 16,
		},
	} );
}() );
