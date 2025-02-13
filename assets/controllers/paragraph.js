import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	connect() {
		let uls = this.element.querySelectorAll('ul');
		let ols = this.element.querySelectorAll('ol');
		let a = this.element.querySelectorAll('a');

		for (let i = 0; i < a.length; i++) {
			a[i].classList.add('text-' + this.element.dataset.linkColor);
		}

		for (let i = 0; i < uls.length; i++) {
			uls[i].classList.add('marker:text-' + this.element.dataset.listColor);
		}

		for (let i = 0; i < ols.length; i++) {
			ols[i].classList.add('marker:text-' + this.element.dataset.listColor);
		}
	}
}
