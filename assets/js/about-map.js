/**
 * About page map: Morocco (handcrafted), Spain (delivery), Estonia (Ilona from).
 * Requires Leaflet (enqueued only on About page).
 */
(function () {
	'use strict';

	var markers = (typeof isemoody_about_map !== 'undefined' && isemoody_about_map.markers)
		? isemoody_about_map.markers
		: [
			{ lat: 21.0079, lng: -10.9408, label: 'Mauritanie', popup: 'Where the tissue came from' },
			{ lat: 31.7917, lng: -7.0926, label: 'Morocco', popup: 'Where our items are handcrafted' },
			{ lat: 40.4168, lng: -3.7038, label: 'Spain', popup: 'Where items are delivered from' },
			{ lat: 58.5953, lng: 25.0136, label: 'Estonia', popup: 'Where Ilona is from' }
		];

	function initMap() {
		var mapIds = ['about-map', 'contact-map'];
		var mapEl = null;
		var activeId = '';

		for (var i = 0; i < mapIds.length; i++) {
			var el = document.getElementById(mapIds[i]);
			if (el) {
				mapEl = el;
				activeId = mapIds[i];
				break;
			}
		}

		if (!mapEl) return;
		if (typeof L === 'undefined') {
			// Leaflet not loaded yet (e.g. slow CDN); retry after load.
			window.addEventListener('load', function retry() {
				window.removeEventListener('load', retry);
				if (typeof L !== 'undefined') initMap();
			});
			return;
		}

		var map = L.map(activeId, {
			scrollWheelZoom: false,
			zoomControl: true
		});

		L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
			attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
		}).addTo(map);

		markers.forEach(function (m) {
			var marker = L.marker([m.lat, m.lng]).addTo(map);
			marker.bindPopup('<strong>' + m.label + '</strong><br>' + m.popup);
		});

		// Bounds that include all four markers (Mauritanie, Morocco, Spain, Estonia) so all are visible on load
		var points = markers.map(function (m) { return [m.lat, m.lng]; });
		var bounds = L.latLngBounds(points);
		map.fitBounds(bounds, { padding: [20, 20], maxZoom: 5 });

		/* All three messages appear in the compact strip below the map on load; popups only on click */
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initMap);
	} else {
		initMap();
	}
})();
