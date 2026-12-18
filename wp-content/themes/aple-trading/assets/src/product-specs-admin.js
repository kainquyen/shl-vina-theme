const tableDataSelector = '[data-key="field_6b21ffc160bd9"] textarea';
let releaseTabFor = null;

document.addEventListener("keydown", (event) => {
	const field = event.target;
	if (event.defaultPrevented || !field.matches?.(tableDataSelector) || field.readOnly || field.disabled) return;
	if (event.altKey || event.ctrlKey || event.metaKey || event.isComposing) return;

	if (event.key === "Escape") {
		event.preventDefault();
		event.stopPropagation();
		releaseTabFor = field;
		return;
	}

	const releaseTab = releaseTabFor === field;
	releaseTabFor = null;
	if (event.key !== "Tab" || event.shiftKey || releaseTab) return;

	event.preventDefault();
	field.setRangeText("\t", field.selectionStart, field.selectionEnd, "end");
	field.dispatchEvent(new Event("input", { bubbles: true }));
	field.dispatchEvent(new Event("change", { bubbles: true }));
});

document.addEventListener("focusout", () => {
	releaseTabFor = null;
});
