import {Controller} from '@hotwired/stimulus';
import 'altcha/i18n';

export default class extends Controller {
	static targets = ['widget']

	connect() {
		const widget = this.widgetTarget
		const lang = this.widgetTarget.dataset.lang || 'fr'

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
	}
}
