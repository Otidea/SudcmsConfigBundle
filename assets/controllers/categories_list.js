import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	connect() {
		const clearBtn = this.element.querySelector('#categories-list-clear');
		clearBtn.addEventListener('click', () => {
			const clearSelectBtn = HSSelect.getInstance('#multi-cond-count', true)

			clearSelectBtn.element.setValue([])
		})

		const select = this.element.querySelector('#multi-cond-count');
		let cards = document.querySelectorAll('div[data-grid-card]');

		select.addEventListener('change', () => {
			const selected = Array.from(select.selectedOptions).map(option => option.value);

			cards.forEach(card => {
				const categs = JSON.parse(card.dataset.categs); // Tableau d'ID de la carte

				// Vérifie s'il y a au moins une correspondance entre les catégories sélectionnées et celles de la carte
				const containsAny = selected.some(val => categs.includes(parseInt(val, 10)));

				// Affiche ou cache la carte en fonction de la correspondance
				card.style.display = containsAny || selected.length === 0 ? 'block' : 'none';
			});
		});
	}
}
