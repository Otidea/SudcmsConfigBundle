import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	connect() {
		const burgerButton = document.getElementById('burger-button-menu');
		const backButtons = document.querySelectorAll('.mobile-panel-back-button');
		const nextButtons = document.querySelectorAll('.mobile-panel-next-button');
		const animationMenu = this.element.getAttribute('data-animation');
		const numberOfLevels = this.element.getAttribute('data-number-of-levels');

		burgerButton.addEventListener('click', () => {
			for (let i = 2; i <= numberOfLevels; i++) {
				const level = document.querySelector(`.level-${i}`);
				if (level && !level.classList.contains('menu-hidden-' + animationMenu)) {
					level.classList.toggle('menu-hidden-' + animationMenu);
				}
			}
		});

		backButtons.forEach(button => {
			button.addEventListener('click', () => {
				button.closest('div').classList.toggle('menu-hidden-' + animationMenu);
			});
		});

		nextButtons.forEach(button => {
			button.addEventListener('click', () => {
				const id = button.getAttribute('data-id');
				const nextLevel = document.getElementById(`mobile-panel-menu-${id}`);
				nextLevel.classList.toggle('menu-hidden-' + animationMenu);
			});
		});
	}
}
