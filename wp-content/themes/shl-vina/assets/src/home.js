import Splide from "@splidejs/splide";
import { mountPartnersCarousel } from "./partners.js";

const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");
const hero = document.querySelector("[data-hero]");
mountPartnersCarousel(document.querySelector("[data-partners-carousel]"), motionPreference);

if (hero) {
	const toggle = hero.querySelector(".splide__toggle");
	const counter = hero.querySelector("[data-hero-count]");
	const slider = new Splide(hero, {
		type: "fade",
		rewind: true,
		autoplay: true,
		interval: 6000,
		speed: 900,
		arrows: false,
		pagination: false,
		drag: false,
		live: false,
		slideFocus: false,
		pauseOnHover: true,
		pauseOnFocus: true,
		i18n: { play: toggle.dataset.playLabel, pause: toggle.dataset.pauseLabel },
	});

	slider.on("move", (index) => {
		counter.textContent = String(index + 1).padStart(2, "0");
	});
	slider.mount();
	let userPaused = false;

	toggle.addEventListener("click", () => {
		userPaused = !toggle.classList.contains("is-active");
	});

	function applyHeroMotion() {
		const reduced = motionPreference.matches;
		hero.classList.toggle("is-reduced", reduced);
		toggle.hidden = reduced;
		if (reduced) slider.Components.Autoplay.pause();
		else if (!userPaused) slider.Components.Autoplay.play();
	}

	motionPreference.addEventListener("change", applyHeroMotion);
	applyHeroMotion();
}

for (const carousel of document.querySelectorAll("[data-carousel]")) {
	const services = carousel.hasAttribute("data-services");
	const labels = carousel.querySelector(".carousel-arrows").dataset;
	const previous = carousel.querySelector(".splide__arrow--prev").getAttribute("aria-label");
	const next = carousel.querySelector(".splide__arrow--next").getAttribute("aria-label");

	new Splide(carousel, {
		type: "slide",
		perPage: services ? 3 : 4,
		perMove: 1,
		gap: "1rem",
		speed: 550,
		trimSpace: true,
		pagination: false,
		autoplay: true,
		keyboard: "focused",
		drag: true,
		i18n: {
			prev: previous, next, first: previous, last: next,
			carousel: labels.carouselLabel, slide: labels.slideLabel, slideLabel: labels.slidePosition,
		},
		breakpoints: {
			1023: { perPage: services ? 2 : 3 },
			767: { perPage: 2 },
			639: { perPage: 1, gap: "0.75rem", padding: { right: "19%" } },
		},
	}).mount();
}
