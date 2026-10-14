(function (root, factory) {
	const api = factory();

	if (typeof module === 'object' && module.exports) {
		module.exports = api;
	}

	if (root) {
		root.ContactsDirections = api;
	}
}(typeof window !== 'undefined' ? window : globalThis, function () {
	'use strict';

	function buildTransitLinks(options) {
		const destination = options.latitude + ',' + options.longitude;
		const twoGisPoint = '|' + options.longitude + ',' + options.latitude + ';' + options.twoGisObjectId;

		return {
			google: 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(destination) + '&travelmode=transit',
			twoGis: 'https://2gis.by/minsk/directions/tab/bus/points/' + encodeURIComponent(twoGisPoint),
			yandex: 'https://yandex.by/maps/?rtext=~' + encodeURIComponent(destination) + '&rtt=mt',
		};
	}

	function createTabGroup(options) {
		function activate(target) {
			options.buttons.forEach(function (button) {
				const active = button.dataset.target === target;
				button.classList[active ? 'add' : 'remove'](options.activeClass);
				button.setAttribute('aria-selected', active ? 'true' : 'false');
			});

			options.panels.forEach(function (panel) {
				panel.hidden = panel.dataset.panel !== target;
			});
		}

		options.buttons.forEach(function (button) {
			button.addEventListener('click', function (event) {
				event.preventDefault();
				activate(button.dataset.target);
			});
		});

		return { activate: activate };
	}

	function createImageSwitcher(options) {
		function activate(button) {
			options.buttons.forEach(function (item) {
				const active = item === button;
				item.classList[active ? 'add' : 'remove'](options.activeClass);
				item.setAttribute('aria-pressed', active ? 'true' : 'false');
			});

			options.image.src = button.dataset.image;
			options.image.alt = button.dataset.alt;

			if (options.link) {
				options.link.href = button.dataset.image;
			}
		}

		options.buttons.forEach(function (button) {
			button.addEventListener('click', function (event) {
				event.preventDefault();
				activate(button);
			});
		});

		return { activate: activate };
	}

	function applyResponsiveMapView(options) {
		options.map.invalidateSize({ pan: false });

		if (options.viewportWidth <= 767) {
			options.map.fitBounds(
				options.leaflet.latLngBounds(options.markerCoordinates),
				{
					padding: [56, 56],
					maxZoom: 19,
				},
			);
			return;
		}

		options.map.setView([53.892874788079105, 27.742674947791496], 19);
	}

	function initComponent(component) {
		const links = buildTransitLinks({
			latitude: 53.8927333,
			longitude: 27.7419323,
			twoGisObjectId: '70030076194802854',
		});
		const twoGisLink = component.querySelector('[data-transit-provider="2gis"]');
		const googleLink = component.querySelector('[data-transit-provider="google"]');
		const yandexLink = component.querySelector('[data-transit-provider="yandex"]');

		if (twoGisLink) {
			twoGisLink.href = links.twoGis;
		}

		if (googleLink) {
			googleLink.href = links.google;
		}

		if (yandexLink) {
			yandexLink.href = links.yandex;
		}

		createTabGroup({
			buttons: Array.from(component.querySelectorAll('[data-directions-tab]')),
			panels: Array.from(component.querySelectorAll('[data-directions-panel]')),
			activeClass: 'is-active',
		});

		const imageSwitcher = component.querySelector('[data-directions-images]');

		if (imageSwitcher) {
			createImageSwitcher({
				buttons: Array.from(imageSwitcher.querySelectorAll('[data-image]')),
				image: imageSwitcher.querySelector('[data-directions-image]'),
				link: imageSwitcher.querySelector('[data-directions-image-link]'),
				activeClass: 'is-active',
			});
		}
	}

	function init() {
		document.querySelectorAll('[data-contacts-directions]').forEach(initComponent);
	}

	if (typeof document !== 'undefined') {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', init);
		} else {
			init();
		}
	}

	return {
		applyResponsiveMapView: applyResponsiveMapView,
		buildTransitLinks: buildTransitLinks,
		createImageSwitcher: createImageSwitcher,
		createTabGroup: createTabGroup,
		init: init,
	};
}));
