(() => {
  // assets/src/contact.js
  var form = document.querySelector("[data-contact-form]");
  if (form) {
    let validate2 = function(field) {
      const value = field.value.trim();
      let message = "";
      if (!value && field.required) message = "Please fill out this field.";
      else if (value && field.validity.typeMismatch) message = "Enter a valid email address.";
      else if (value && field.minLength > 0 && value.length < field.minLength) {
        message = `Enter at least ${field.minLength} characters.`;
      } else if (field.maxLength > 0 && value.length > field.maxLength) {
        message = `Enter no more than ${field.maxLength} characters.`;
      }
      const error = document.getElementById(field.getAttribute("aria-describedby"));
      error.textContent = message;
      error.hidden = !message;
      if (message) field.setAttribute("aria-invalid", "true");
      else field.removeAttribute("aria-invalid");
      return !message;
    };
    validate = validate2;
    const submit = form.querySelector('[type="submit"]');
    const status = form.querySelector("[data-contact-status]");
    const fields = [...form.querySelectorAll("input, textarea")];
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      status.textContent = "";
      const invalid = fields.filter((field) => {
        field.value = field.value.trim();
        return !validate2(field);
      });
      if (invalid.length) {
        invalid[0].focus();
        return;
      }
      status.textContent = "Your details passed validation. Your inquiry has not been sent.";
    });
    form.addEventListener("input", (event) => {
      status.textContent = "";
      if (event.target.hasAttribute("aria-invalid")) validate2(event.target);
    });
    form.noValidate = true;
    submit.disabled = false;
  }
  var validate;

  // assets/src/site.js
  var header = document.querySelector("[data-site-header]");
  var toggle = header?.querySelector("[data-menu-toggle]");
  var navigation = header?.querySelector(".site-navigation");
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
  var searchButton = header?.querySelector("[data-product-search-open]");
  var searchDialog = document.getElementById("product-search-dialog");
  if (searchButton && typeof searchDialog?.showModal === "function") {
    const root = document.documentElement;
    searchButton.hidden = false;
    searchButton.addEventListener("click", () => {
      if (searchDialog.open) return;
      if (toggle && navigation?.hasAttribute("data-open")) setMenu(false);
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
})();
