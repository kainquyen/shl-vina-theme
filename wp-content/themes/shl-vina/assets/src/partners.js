import Splide from "@splidejs/splide";
import { AutoScroll } from "@splidejs/splide-extension-auto-scroll";

export function mountPartnersCarousel(carousel, motionPreference) {
	if (!carousel || carousel.querySelectorAll(".splide__slide").length < 2) return;

	const track = carousel.querySelector(".splide__track");
	const slider = new Splide(carousel, {
		type: "loop",
		perPage: 6,
		perMove: 1,
		gap: "0.75rem",
		drag: "free",
		pagination: false,
		keyboard: "focused",
		live: false,
		autoScroll: {
			speed: 0.65,
			autoStart: false,
			pauseOnHover: false,
			pauseOnFocus: false,
			useToggleButton: false,
		},
		breakpoints: {
			1023: { perPage: 4 },
			767: { perPage: 3 },
			479: { perPage: 2 },
		},
	});

	slider.on("overflow", (overflow) => {
		slider.go(0);
		slider.options = {
			arrows: false,
			drag: overflow ? "free" : false,
			clones: overflow ? undefined : 0,
		};
	});
	slider.mount({ AutoScroll });

	let hovering = carousel.matches(":hover");
	let focusInside = carousel.contains(document.activeElement);
	let inView = !("IntersectionObserver" in window);
	let pausedByUser = false;

	function syncAutoplay() {
		const available = !motionPreference.matches && carousel.classList.contains("is-overflow");
		const { AutoScroll: scroll } = slider.Components;
		if (available && inView && !hovering && !focusInside && !pausedByUser) scroll.play();
		else scroll.pause();
	}

	if ("IntersectionObserver" in window) {
		new IntersectionObserver(([entry]) => {
			inView = entry.isIntersecting;
			syncAutoplay();
		}).observe(track);
	}

	carousel.addEventListener("mouseenter", () => {
		hovering = true;
		syncAutoplay();
	});
	carousel.addEventListener("mouseleave", () => {
		hovering = false;
		syncAutoplay();
	});
	carousel.addEventListener("focusin", () => {
		focusInside = true;
		syncAutoplay();
	});
	carousel.addEventListener("focusout", (event) => {
		focusInside = carousel.contains(event.relatedTarget);
		syncAutoplay();
	});

	motionPreference.addEventListener("change", syncAutoplay);
	slider.on("overflow", syncAutoplay);
	syncAutoplay();
}
