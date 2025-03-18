import {Controller} from '@hotwired/stimulus';
import {Dropdown} from 'flowbite';

export default class extends Controller {
	connect() {
		const $targetEl = document.getElementById("dropdownMenu-" + this.element.dataset.menuId);
		const $triggerEl = document.getElementById("dropdownButton-" + this.element.dataset.menuId);

		const options = {
			placement: this.element.dataset.menuType === 'first_level' ? 'bottom' : 'right-start',
			triggerType: 'hover',
			offsetSkidding: 0,
			offsetDistance: this.element.dataset.menuType === 'first_level' ? 15 : 0,
			delay: 100,
			ignoreClickOutsideClass: false,
			onHide: () => {
			},
			onShow: () => {
			},
			onToggle: () => {
			},
		};

		const instanceOptions = {
			id: 'dropdownMenu-' + this.element.dataset.menuId,
			override: true
		};

		new Dropdown($targetEl, $triggerEl, options, instanceOptions);
	}
}
