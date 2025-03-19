import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	connect() {
		const halfscreenMenuLeft = document.getElementById('halfscreen-menu-left');
		const halfscreenMenuRight = document.getElementById('halfscreen-menu-right');
		const mobileMenu = document.getElementById('mobile-menu');
		const animationMenu = this.element.getAttribute('data-animation');
		const closeLogo = document.getElementById('close-menu-logo');
		const navbarSocialMedias = document.getElementById('halfscreen-menu-navbar-social-medias');
		const burgerOpenButtonColor = this.element.getAttribute('data-burger-open-button-color');
		const burgerCloseButtonColor = this.element.getAttribute('data-burger-close-button-color');
		const navbarBackground = this.element.getAttribute('data-navbar-background');
		const burgerButtonMenuIcon = this.element.querySelector('.tham-inner');
		const body = document.querySelector('body');

		this.element.addEventListener('click', () => {
			this.element.classList.toggle('tham-active');

			if (this.element.classList.contains('tham-active')) {
				body.classList.add('overflow-hidden');
				halfscreenMenuLeft?.classList.toggle('menu-hidden-left-to-right');
				halfscreenMenuRight?.classList.toggle('menu-hidden-right-to-left');
				mobileMenu?.classList.toggle('menu-hidden-' + animationMenu);
				burgerButtonMenuIcon?.classList.remove(burgerOpenButtonColor);
				burgerButtonMenuIcon?.classList.add(burgerCloseButtonColor);

				if (window.innerWidth >= 1024) {
					if (navbarBackground) {
						this.element.parentElement.parentElement.classList.remove(navbarBackground);
					}

					closeLogo?.classList.toggle('hidden');
					navbarSocialMedias?.classList.add('lg:hidden');
					this.element.parentElement.parentElement.classList.remove('justify-between');
					this.element.parentElement.parentElement.classList.add('justify-end');
				}
			} else {
				halfscreenMenuLeft?.classList.toggle('menu-hidden-left-to-right');
				halfscreenMenuRight?.classList.toggle('menu-hidden-right-to-left');
				mobileMenu?.classList.add('menu-hidden-' + animationMenu);
				burgerButtonMenuIcon?.classList.remove(burgerCloseButtonColor);
				burgerButtonMenuIcon?.classList.add(burgerOpenButtonColor);

				if (window.innerWidth >= 1024) {
					if (navbarBackground) {
						this.element.parentElement.parentElement.classList.add(navbarBackground);
					}

					closeLogo?.classList.toggle('hidden');
					navbarSocialMedias?.classList.remove('lg:hidden');
					this.element.parentElement.parentElement.classList.remove('justify-end');
					this.element.parentElement.parentElement.classList.add('justify-between');
				}

				// On attend que l'animation soit terminée pour retirer la classe
				setTimeout(() => {
					body.classList.remove('overflow-hidden');
				}, 600);
			}
		});
	}
}
