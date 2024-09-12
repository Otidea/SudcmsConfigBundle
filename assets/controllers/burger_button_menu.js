import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	connect() {
		const fullscreenMenu = document.getElementById('fullscreen-menu');
		const animationMenu = this.element.getAttribute('data-animation');
		const logo = document.getElementById('logo-header');
		const displayLogo = this.element.getAttribute('data-display-logo');
		const burgerOpenButtonColor = this.element.getAttribute('data-burger-open-button-color');
		const burgerCloseButtonColor = this.element.getAttribute('data-burger-close-button-color');
		const burgerButtonMenuTitle = document.getElementById('burger-button-menu-title');
		const burgerButtonMenuIcon = this.element.querySelector('.tham-inner');
		const body = document.querySelector('body');

		this.element.addEventListener('click', () => {
			this.element.classList.toggle('tham-active');

			console.log(displayLogo);

			if (this.element.classList.contains('tham-active')) {
				body.classList.add('overflow-hidden');
				fullscreenMenu.classList.toggle('menu-hidden-' + animationMenu);
				burgerButtonMenuIcon.classList.remove(burgerOpenButtonColor);
				burgerButtonMenuIcon.classList.add(burgerCloseButtonColor);
				burgerButtonMenuTitle ? burgerButtonMenuTitle.textContent = 'FERMER' : null;
				displayLogo === 'true' ? logo.classList.add('hidden') : null;
			} else {
				fullscreenMenu.classList.add('menu-hidden-' + animationMenu);
				burgerButtonMenuIcon.classList.remove(burgerCloseButtonColor);
				burgerButtonMenuIcon.classList.add(burgerOpenButtonColor);
				burgerButtonMenuTitle ? burgerButtonMenuTitle.textContent = 'MENU' : null;
				displayLogo === 'true' ? logo.classList.remove('hidden') : null;
				// On attend que l'animation soit terminée pour retirer la classe
				setTimeout(() => {
					body.classList.remove('overflow-hidden');
				}, 600);
			}
		});
	}
}
