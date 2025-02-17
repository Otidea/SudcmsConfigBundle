import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
	connect() {
		const number = this.element.dataset.number;
		let hasAnimated = false;

		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting && !hasAnimated) {
					hasAnimated = true;
					animateValue(this.element, 0, Number(number), 1000);
					observer.unobserve(this.element);
				}
			});
		}, {
			threshold: 0.5 // L'élément' doit être au moins à moitié visible
		});

		observer.observe(this.element);

		function animateValue(obj, start, end, duration) {
			let startTimestamp = null;
			const step = (timestamp) => {
				if (!startTimestamp) startTimestamp = timestamp;
				const progress = Math.min((timestamp - startTimestamp) / duration, 1);
				obj.innerHTML = Math.floor(progress * (end - start) + start);
				if (progress < 1) {
					window.requestAnimationFrame(step);
				}
			};
			window.requestAnimationFrame(step);
		}
	}
}
