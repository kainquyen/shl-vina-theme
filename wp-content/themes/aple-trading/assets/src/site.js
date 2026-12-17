const header = document.querySelector("[data-site-header]");
const toggle = header?.querySelector("[data-menu-toggle]");
const navigation = header?.querySelector(".site-navigation");
const submenuControl = header?.querySelector("[data-submenu-control]");

function setSubmenu(button, open) {
	button.setAttribute("aria-expanded", String(open));
	button.nextElementSibling.hidden = !open;
}

function closeSubmenus(root) {
	for (const button of root.querySelectorAll('[data-submenu-toggle][aria-expanded="true"]')) {
		setSubmenu(button, false);
	}
}

function setMenu(open) {
	toggle.setAttribute("aria-expanded", String(open));
	navigation.toggleAttribute("data-open", open);
	if (!open) closeSubmenus(navigation);
}

if (toggle && navigation && submenuControl) {
	const desktop = window.matchMedia("(min-width: 901px)");
	const dropdowns = navigation.querySelectorAll(".sub-menu");

	for (const [index, panel] of dropdowns.entries()) {
		const link = panel.parentElement.querySelector(":scope > a");
		if (!link) continue;

		const button = submenuControl.content.firstElementChild.cloneNode(true);
		panel.id = `header-submenu-${index + 1}`;
		button.setAttribute("aria-controls", panel.id);
		button.setAttribute("aria-label", `Submenu for ${link.textContent.trim()}`);
		panel.before(button);
		setSubmenu(button, false);

		const item = button.parentElement;
		item.addEventListener("pointerenter", (event) => {
			if (!desktop.matches || event.pointerType !== "mouse" || !panel.hidden) return;
			const focusedPanel = document.activeElement?.closest(".sub-menu");
			if (focusedPanel && !item.contains(focusedPanel) && !focusedPanel.contains(item)) return;
			updateSubmenu(button, true);
		});
		item.addEventListener("pointerleave", (event) => {
			if (desktop.matches && event.pointerType === "mouse" && !item.contains(document.activeElement)) {
				updateSubmenu(button, false);
			}
		});
	}

	function fitDropdown(panel) {
		panel.style.removeProperty("--submenu-shift");
		if (!desktop.matches || !panel.matches(".site-navigation > ul > li > .sub-menu")) return;

		const { left, right } = panel.getBoundingClientRect();
		const edge = document.documentElement.clientWidth - 16;
		const shift = Math.max(16 - left, Math.min(0, edge - right));
		if (shift) panel.style.setProperty("--submenu-shift", `${shift}px`);
	}

	function updateSubmenu(button, open) {
		const panel = button.nextElementSibling;
		if (open) {
			const item = button.parentElement;
			for (const sibling of item.parentElement.children) {
				if (sibling !== item) closeSubmenus(sibling);
			}
		} else {
			closeSubmenus(panel);
		}
		setSubmenu(button, open);
		if (open) fitDropdown(panel);
	}

	header.setAttribute("data-menu-ready", "");
	toggle.hidden = false;
	toggle.addEventListener("click", () => setMenu(!navigation.hasAttribute("data-open")));
	desktop.addEventListener("change", () => setMenu(false));
	window.addEventListener("resize", () => {
		for (const panel of navigation.querySelectorAll(":scope > ul > li > .sub-menu:not([hidden])")) fitDropdown(panel);
	});

	header.addEventListener("keydown", (event) => {
		if (event.key !== "Escape") return;
		const openButton = event.target.closest("li")?.querySelector(':scope > [data-submenu-toggle][aria-expanded="true"]');
		const parentButton = event.target.closest(".sub-menu")?.previousElementSibling;
		const button = openButton ?? parentButton;
		if (button?.matches("[data-submenu-toggle]")) {
			event.preventDefault();
			updateSubmenu(button, false);
			button.focus();
		} else if (navigation.hasAttribute("data-open")) {
			event.preventDefault();
			setMenu(false);
			toggle.focus();
		}
	});

	navigation.addEventListener("click", (event) => {
		const button = event.target.closest("[data-submenu-toggle]");
		if (!button) {
			if (event.target.closest("a")) setMenu(false);
			return;
		}

		updateSubmenu(button, button.nextElementSibling.hidden);
	});

	document.addEventListener("pointerdown", (event) => {
		if (!header.contains(event.target)) setMenu(false);
	});
	navigation.addEventListener("focusout", (event) => {
		if (event.relatedTarget && !navigation.contains(event.relatedTarget)) closeSubmenus(navigation);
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

