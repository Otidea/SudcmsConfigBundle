import {Controller} from '@hotwired/stimulus';
import 'flowbite';
import {Fancybox} from "@fancyapps/ui";
import "@fancyapps/ui/dist/fancybox/fancybox.css";
import {Carousel} from "@fancyapps/ui/dist/carousel/carousel.esm.js";
import "@fancyapps/ui/dist/carousel/carousel.css";
import {Autoplay} from "@fancyapps/ui/dist/carousel/carousel.autoplay.esm.js";


export default class extends Controller {
	initialize() {
		const key = parseFloat(this.element.dataset.configBundleKey);
		const fancyboxDuration = this.element.dataset.fancyboxDuration;
		const fancyboxShowProgress = this.element.dataset.fancyboxShowProgress === "true";
		const fancyboxShowDots = this.element.dataset.fancyboxShowDots === "true";

		Fancybox.bind("[data-fancybox]", {
			// Your custom options
		});

		const container = document.getElementById("carousel-gallery-" + key);
		const options = {
			infinite: true,
			Autoplay: {
				showProgress: fancyboxShowProgress,
				timeout: fancyboxDuration * 1000,
			},
			Dots: {
				dotTpl: fancyboxShowDots ? '<button type="button" data-carousel-page="%i" aria-label="{{GOTO}}"><span class="f-carousel__dot" aria-hidden="true"></span></button>\n' : '<li></li>',
			}
		};

		new Carousel(container, options, {Autoplay});

	}
}
