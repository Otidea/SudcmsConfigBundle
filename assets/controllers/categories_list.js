import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
    }

    filter(datas) {
        let elements = document.querySelectorAll('div[data-element]');
        elements.forEach(element => {
            if (datas.params.category === 'all') {
                element.style.display = 'block';
                return;
            }
            if (element.dataset.categs.includes(datas.params.category)) {
                element.style.display = 'block';
            } else {
                element.style.display = 'none';
            }
        });
    }
}
