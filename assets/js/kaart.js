/**
 * Google Maps-blok met een eigen API-sleutel (alleen geladen als TC4PLUS_GOOGLE_MAPS_KEY
 * in wp-config.php staat). Werkt verder hetzelfde als kaart.js van het parent-thema.
 */
var scoutingnl_kaart = (function () {
	'use strict';
	var kaarten = [];

	function initialiseer(el) {
		var lat = parseFloat(el.getAttribute('data-lat'));
		var lng = parseFloat(el.getAttribute('data-lng'));
		var zoom = parseInt(el.getAttribute('data-zoom'), 10) || 14;
		if (isNaN(lat) || isNaN(lng)) {
			return;
		}
		var positie = new google.maps.LatLng(lat, lng);
		var kaart = new google.maps.Map(el, {
			scrollwheel: false,
			zoom: zoom,
			center: positie,
			mapTypeId: google.maps.MapTypeId.ROADMAP,
			zoomControl: true
		});
		new google.maps.Marker({ position: positie, map: kaart });
	}

	return {
		laden: function () {
			var script = document.createElement('script');
			script.src = 'https://maps.googleapis.com/maps/api/js?language=nl&callback=scoutingnl_kaart.load_me&key=' +
				encodeURIComponent((window.tc4plusMaps && window.tc4plusMaps.key) || '');
			script.async = true;
			document.body.appendChild(script);
		},
		load_me: function () {
			kaarten.forEach(initialiseer);
		},
		zoek: function () {
			kaarten = Array.prototype.slice.call(document.querySelectorAll('.gb-gmap'));
			return kaarten.length;
		}
	};
})();

document.addEventListener('DOMContentLoaded', function () {
	if (scoutingnl_kaart.zoek() > 0) {
		scoutingnl_kaart.laden();
	}
});
