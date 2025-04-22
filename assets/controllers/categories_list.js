import {Controller} from '@hotwired/stimulus';
import 'preline/preline'
import '@preline/select'

export default class extends Controller {
	connect() {
		const clearBtn = this.element.querySelector('#categories-list-clear');
		const searchBtn = this.element.querySelector('#categories-list-search');
		const select = this.element.querySelector('#multi-cond-count');
		let cards = document.querySelectorAll('[data-grid-card]');


		clearBtn.addEventListener('click', () => {
			let selected = Array.from(select.selectedOptions).map(option => option.value);
			const url = new URL(window.location.href);

			if (selected.length > 0) {
				url.searchParams.delete('categories');
				url.searchParams.set('page', '1');
				window.location.href = url.toString();
			}
		})

		searchBtn.addEventListener('click', () => {
			let selected = Array.from(select.selectedOptions).map(option => option.value);
			cards.forEach(card => {
				const categs = JSON.parse(card.dataset.categs);
				const containsAny = selected.some(val => categs.includes(parseInt(val, 10)));

				card.style.display = containsAny || selected.length === 0 ? 'block' : 'none';

				if (containsAny) {
					const url = new URL(window.location.href);
					url.searchParams.set('page', '1');
					url.searchParams.set('categories', selected.join(','));
					window.location.href = url.toString();
				}
			});
		});
	}
}
