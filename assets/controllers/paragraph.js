import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	connect() {
		let uls = this.element.querySelectorAll('ul');
		let ols = this.element.querySelectorAll('ol');

		for (let i = 0; i < uls.length; i++) {
			uls[i].classList.add('marker:text-' + this.element.dataset.listColor);
		}

		for (let i = 0; i < ols.length; i++) {
			ols[i].classList.add('marker:text-' + this.element.dataset.listColor);
		}
	}
}
