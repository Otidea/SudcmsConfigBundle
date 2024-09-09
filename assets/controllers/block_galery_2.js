import {Controller} from '@hotwired/stimulus';
import 'flowbite';
import {Fancybox} from "@fancyapps/ui";
import "@fancyapps/ui/dist/fancybox/fancybox.css";
import {Carousel} from "@fancyapps/ui/dist/carousel/carousel.esm.js";
import "@fancyapps/ui/dist/carousel/carousel.css";

export default class extends Controller {
	connect() {
		Fancybox.bind("[data-fancybox]", {
			// Your custom options
		});

		// const container = document.getElementById("carousel-gallery-2");
		// const options = {
		// 	infinite: false,
		// };
		//
		// new Carousel(container, options);
	}
}


