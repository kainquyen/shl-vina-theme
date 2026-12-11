import "./contact.js";

const header = document.querySelector("[data-site-header]");
const toggle = header?.querySelector("[data-menu-toggle]");
const navigation = header?.querySelector(".site-navigation");

function setMenu(open) {
	toggle.setAttribute("aria-expanded", String(open));
	navigation.toggleAttribute("data-open", open);
}

if (toggle && navigation) {
	const mobile = window.matchMedia("(max-width: 900px)");

	header.setAttribute("data-menu-ready", "");
	toggle.hidden = false;
	toggle.addEventListener("click", () => setMenu(!navigation.hasAttribute("data-open")));
	mobile.addEventListener("change", () => setMenu(false));

	header.addEventListener("keydown", (event) => {
		if (event.key === "Escape" && navigation.hasAttribute("data-open")) {
			setMenu(false);
			toggle.focus();
		}
	});

	navigation.addEventListener("click", (event) => {
		if (event.target.closest("a") && mobile.matches) setMenu(false);
	});
}

if (header?.hasAttribute("data-overlay-header")) {
	const syncHeader = () => header.toggleAttribute("data-scrolled", window.scrollY > 0);
	syncHeader();
	header.setAttribute("data-header-ready", "");
	window.addEventListener("scroll", syncHeader, { passive: true });
	window.addEventListener("pageshow", syncHeader);
}

const searchButton = header?.querySelector("[data-product-search-open]");
const searchDialog = document.getElementById("product-search-dialog");

if (searchButton && typeof searchDialog?.showModal === "function") {
	const root = document.documentElement;
	searchButton.hidden = false;
	searchButton.addEventListener("click", () => {
		if (searchDialog.open) return;
		if (toggle && navigation?.hasAttribute("data-open")) setMenu(false);
		// Preserve the page width without reserving space outside the backdrop.
		const scrollbarWidth = window.innerWidth - root.clientWidth;
		root.style.setProperty("--product-search-scrollbar", `${scrollbarWidth}px`);
		searchDialog.showModal();
		searchDialog.dispatchEvent(new Event("product-search:open"));
	});
	searchDialog.addEventListener("click", (event) => {
		if (event.target === searchDialog) searchDialog.close();
	});
	searchDialog.addEventListener("close", () => {
		root.style.removeProperty("--product-search-scrollbar");
		searchButton.focus({ preventScroll: true });
	});
}

