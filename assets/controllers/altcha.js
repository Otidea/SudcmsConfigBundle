import {Controller} from '@hotwired/stimulus';
import 'altcha/i18n';

export default class extends Controller {
	static targets = ['widget']

	connect() {
		const widget = this.widgetTarget;
		const widgetDiv = widget.getElementsByClassName('altcha')[0];
		const lang = this.widgetTarget.dataset.lang || 'fr';
		const cssClass = this.widgetTarget.dataset.class || '';
		const checkbox = widgetDiv.querySelector('input[type="checkbox"]');
		const altchaLabel = widgetDiv.querySelector('.altcha-label');

		console.log(altchaLabel)

		const translations = {
			fr: {
				label: "Je suis un humain",
				verified: "Vérifié"
			},
			en: {
				label: "I'm an human",
				verified: "Verified"
			}
		}

		widget.configure({
			strings: translations[lang] || translations['en']
		})

		widgetDiv.classList.add(...cssClass.split(" "))

		checkbox.classList.add('form-checkbox')

		altchaLabel.classList.add('text-sm', 'font-medium', 'required')
	}
}
