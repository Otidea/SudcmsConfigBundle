import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        const animation = this.element.getAttribute('data-animation');
        console.log(animation);

        if (animation === 'ma_super_anim') {
            ma_super_anim(this.element);
        }
    }
}

function ma_super_anim(element) {
    // déplacer l'élément sur une zone de 200px de gauche à droite en continue
    element.style.position = 'absolute';
    let left = 0;
    let direction = 1;
    setInterval(() => {
        left += direction;
        if (left >= 200) {
            direction = -1;
        } else if (left <= 0) {
            direction = 1;
        }
        element.style.left = left + 'px';
    }, 10);

}
