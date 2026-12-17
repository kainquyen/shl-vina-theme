import Lenis from "lenis";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

const hero = document.querySelector("[data-hero]");
gsap.registerPlugin(ScrollTrigger);
const motion = gsap.matchMedia();

motion.add({
	allowed: "(prefers-reduced-motion: no-preference)",
	desktop: "(min-width: 1024px)",
	finePointer: "(hover: hover) and (pointer: fine)",
}, ({ conditions }) => {
	if (!conditions.allowed) return;

	let stopScrolling;
	if (conditions.finePointer) {
		const lenis = new Lenis({
			autoRaf: false,
			syncTouch: false,
			stopInertiaOnNavigate: true,
		});
		const tick = (time) => lenis.raf(time * 1000);
		const searchDialog = document.getElementById("product-search-dialog");
		const stopScroll = () => lenis.stop();
		const resumeScroll = () => lenis.start();
		searchDialog?.addEventListener("product-search:open", stopScroll);
		searchDialog?.addEventListener("close", resumeScroll);
		if (searchDialog?.open) stopScroll();
		// Reset wheel inertia before the browser resolves a native anchor and its focus.
		const resetAnchor = (event) => {
			const link = event.target.closest("a[href]");
			if (link?.hash && link.origin === location.origin && link.pathname === location.pathname && link.search === location.search) {
				lenis.reset();
			}
		};

		lenis.on("scroll", ScrollTrigger.update);
		gsap.ticker.add(tick);
		document.addEventListener("click", resetAnchor);
		stopScrolling = () => {
			searchDialog?.removeEventListener("product-search:open", stopScroll);
			searchDialog?.removeEventListener("close", resumeScroll);
			document.removeEventListener("click", resetAnchor);
			gsap.ticker.remove(tick);
			lenis.destroy();
		};
	}

	if (hero) {
		gsap.to(hero.querySelectorAll("[data-hero-parallax]"), {
			yPercent: conditions.desktop ? 6 : 3,
			ease: "none",
			scrollTrigger: { trigger: hero, start: "top top", end: "bottom top", scrub: true },
		});
	}

	const amplitude = conditions.desktop ? 6 : 3;
	for (const wrapper of document.querySelectorAll("[data-parallax]")) {
		gsap.fromTo(wrapper.querySelector(".parallax-image"), { yPercent: -amplitude }, {
			yPercent: amplitude,
			ease: "none",
			scrollTrigger: { trigger: wrapper, start: "top bottom", end: "bottom top", scrub: true },
		});
	}

	return stopScrolling;
});
