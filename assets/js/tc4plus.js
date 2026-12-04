/**
 * Scouting TC4 Plus – kleine verbeteringen in de browser.
 * Geen jQuery nodig.
 */
(function () {
	'use strict';

	window.tc4plusReady = true;

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Scroll-animaties: elementen verschijnen zodra ze in beeld komen.
	var items = document.querySelectorAll('.news-item, .gb-callout, .item-archive, .featured-item');
	var show = function (el) { el.classList.add('appear'); };

	if (reduceMotion || !('IntersectionObserver' in window)) {
		Array.prototype.forEach.call(items, show);
	} else {
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					show(entry.target);
					observer.unobserve(entry.target);
				}
			});
		}, { rootMargin: '0px 0px -40px 0px' });
		Array.prototype.forEach.call(items, function (el) { observer.observe(el); });
	}

	// Mobiel menu: niet naar boven springen en aria-expanded bijwerken.
	var toggle = document.getElementById('mobile-menu');
	var menu = document.getElementById('main-menu');
	if (toggle && menu) {
		toggle.addEventListener('click', function (event) {
			event.preventDefault();
			// Het parent-thema wisselt de classes; daarna de status overnemen.
			window.setTimeout(function () {
				toggle.setAttribute('aria-expanded', menu.classList.contains('mobile') ? 'true' : 'false');
			}, 0);
		});
	}

	// Video-header pauzeren voor bezoekers die geen beweging willen.
	if (reduceMotion) {
		Array.prototype.forEach.call(document.querySelectorAll('#container-video video[autoplay]'), function (video) {
			video.pause();
			video.removeAttribute('autoplay');
		});
	}
})();
