import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	initialize() {
		const form = this.element.querySelector("form");
		const labelColor = this.element.dataset.labelColor;
		const inputColor = this.element.dataset.inputColor;
		const inputTextColor = this.element.dataset.inputTextColor;

		// get all label
		const labels = form.querySelectorAll("label");
		// get all input
		const inputs = form.querySelectorAll("input");
		// get all select
		const selects = form.querySelectorAll("select");
		// get all textarea
		const textareas = form.querySelectorAll("textarea");

		labels.forEach(label => {
			label.classList.add("text-" + labelColor);
		});

		inputs.forEach(input => {
			input.classList.add("bg-" + inputColor);
			input.classList.add("text-" + inputTextColor);
		});
		selects.forEach(select => {
			select.classList.add("bg-" + inputColor);
			select.classList.add("text-" + inputTextColor);
		});
		textareas.forEach(textarea => {
			textarea.classList.add("bg-" + inputColor);
			textarea.classList.add("text-" + inputTextColor);
		});
	}
}
