import {Controller} from '@hotwired/stimulus';
import 'flowbite';
import {Fancybox} from "@fancyapps/ui";
import "@fancyapps/ui/dist/fancybox/fancybox.css";
import {Carousel} from "@fancyapps/ui/dist/carousel/carousel.esm.js";
import "@fancyapps/ui/dist/carousel/carousel.css";
import {Autoplay} from "@fancyapps/ui/dist/carousel/carousel.autoplay.esm.js";


export default class extends Controller {
	connect() {
		const key = parseFloat(this.element.dataset.configBundleKey);
		console.log(key)
		Fancybox.bind("[data-fancybox]", {
			// Your custom options
		});

		const container = document.getElementById("carousel-gallery-" + key);
		const options = {
			infinite: true,
			showProgress: false,
			Autoplay: {
				timeout: 1500000,
			},
		};

		new Carousel(container, options, {Autoplay});
	}
}


