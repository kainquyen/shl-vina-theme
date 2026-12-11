const form = document.querySelector("[data-contact-form]");

if (form) {
	const submit = form.querySelector('[type="submit"]');
	const status = form.querySelector("[data-contact-status]");
	const fields = [...form.querySelectorAll("input, textarea")];

	function validate(field) {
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
	}

	form.addEventListener("submit", (event) => {
		event.preventDefault();
		status.textContent = "";
		const invalid = fields.filter((field) => {
			field.value = field.value.trim();
			return !validate(field);
		});

		if (invalid.length) {
			invalid[0].focus();
			return;
		}

		status.textContent = "Your details passed validation. Please use the email above to get in touch.";
	});

	form.addEventListener("input", (event) => {
		status.textContent = "";
		if (event.target.hasAttribute("aria-invalid")) validate(event.target);
	});

	form.noValidate = true;
	submit.disabled = false;
}
