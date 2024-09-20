import {Controller} from '@hotwired/stimulus';
import Map from 'ol/Map.js';
import OSM from 'ol/source/OSM.js';
import TileLayer from 'ol/layer/Tile.js';
import View from 'ol/View.js';
import {fromLonLat} from 'ol/proj.js';
import Feature from 'ol/Feature.js';
import Point from 'ol/geom/Point.js';
import VectorLayer from 'ol/layer/Vector.js';
import VectorSource from 'ol/source/Vector.js';
import Icon from 'ol/style/Icon.js';
import Style from 'ol/style/Style.js';

export default class extends Controller {
	connect() {
		const lat = parseFloat(this.element.dataset.configBundleLat);
		const long = parseFloat(this.element.dataset.configBundleLong);
		const zoom = this.element.dataset.configBundleZoom;
		const key = this.element.dataset.configBundleKey;
		
		const map = new Map({
			target: 'map-' + key,
			layers: [
				new TileLayer({
					source: new OSM(),
				}),
			],
			view: new View({
				center: fromLonLat([long, lat]),
				zoom: zoom,
			}),
		});

		const marker = new Feature({
			geometry: new Point(fromLonLat([long, lat])),
		});

		marker.setStyle(new Style({
			image: new Icon({
				anchor: [0.5, 1],
				src: 'https://openlayers.org/en/latest/examples/data/icon.png',
			}),
		}));

		const vectorSource = new VectorSource({
			features: [marker],
		});

		const markerLayer = new VectorLayer({
			source: vectorSource,
		});

		map.addLayer(markerLayer);
	}
}
