import {Controller} from '@hotwired/stimulus';

export default class extends Controller {

    initialize() {
        console.log('BurgerButtonMenuController initialized');
    }

    connect() {
        const fullscreenMenu = document.getElementById('fullscreen-menu');
        const animationMenu = this.element.getAttribute('data-animation');
        const burgerButtonMenuTitle = document.getElementById('burger-button-menu-title');
        const body = document.querySelector('body');
        console.log('BurgerButtonMenuController connected');

        this.element.addEventListener('click', () => {
            this.element.classList.toggle('tham-active');

            if (this.element.classList.contains('tham-active')) {
                body.classList.add('overflow-hidden');
                fullscreenMenu.classList.toggle('menu-hidden-' + animationMenu);
                fullscreenMenu.classList.remove('rounded-xl');
                burgerButtonMenuTitle.textContent = 'FERMER';
            } else {
                fullscreenMenu.classList.add('menu-hidden-' + animationMenu);
                fullscreenMenu.classList.add('rounded-xl');
                burgerButtonMenuTitle.textContent = 'MENU';
                // On attend que l'animation soit terminée pour retirer la classe
                setTimeout(() => {
                    body.classList.remove('overflow-hidden');
                }, 600);
            }
        });
    }
}
