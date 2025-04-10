import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	initialize() {
		const form = this.element.querySelector("form");
		const labelColor = this.element.dataset.labelColor;
		const inputColor = this.element.dataset.inputColor;
		const inputTextColor = this.element.dataset.inputTextColor;
		const buttonTextColor = this.element.dataset.buttonTextColor;
		const buttonHoverTextColor = this.element.dataset.buttonHoverTextColor;
		const buttonBackgroundColor = this.element.dataset.buttonBackgroundColor;
		const buttonHoverBackgroundColor = this.element.dataset.buttonHoverBackgroundColor;
		const buttonBorderColor = this.element.dataset.buttonBorderColor;
		const buttonHoverBorderColor = this.element.dataset.buttonHoverBorderColor;
		const buttonBorderRadius = this.element.dataset.buttonBorderRadius;

		// get all label
		const labels = form.querySelectorAll("label");
		// get all input
		const inputs = form.querySelectorAll("input");
		// get all select
		const selects = form.querySelectorAll("select");
		// get all textarea
		const textareas = form.querySelectorAll("textarea");
		// submit button
		const submitButton = form.querySelector("button[type='submit']");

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

		submitButton.classList.add("bg-" + buttonBackgroundColor);
		submitButton.classList.add("hover:bg-" + buttonHoverBackgroundColor);
		submitButton.classList.add("text-" + buttonTextColor);
		submitButton.classList.add("hover:text-" + buttonHoverTextColor);
		submitButton.classList.add("border");
		submitButton.classList.add("border-" + buttonBorderColor);
		submitButton.classList.add("hover:border-" + buttonHoverBorderColor);
		submitButton.classList.add("focus:border-" + buttonBackgroundColor);
		submitButton.classList.add("focus:ring-" + buttonBackgroundColor);
		submitButton.classList.add(buttonBorderRadius);
	}
}
