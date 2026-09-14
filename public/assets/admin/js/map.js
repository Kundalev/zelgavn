if (document.getElementById('admin-map')) {
	var mapEl = document.getElementById('admin-map');
	const mapWidth = 12000;
	const mapHeight = 4444;

	var map = L.map('admin-map');

	L.tileLayer('/assets/map/{z}/{x}x{y}.jpg', {
		minZoom: 5,
		maxZoom: 7,
		attribution: '',
		tms: false
	}).addTo(map);

	var southWest = map.unproject([0, mapHeight], map.getMaxZoom());
	var northEast = map.unproject([mapWidth, 0], map.getMaxZoom());
	var bounds = L.latLngBounds(southWest, northEast);

	map.setMaxBounds(bounds);
	map.setView([84, -160], 4);

	// Клик по карте
	if (!mapEl.getAttribute('data-quarters')) {
		map.on('click', function (e) {
			var pixelCoords = getpixelCoordinates(e);

			if (document.querySelector('.js-map-active-input:checked')) {
				var row = document.querySelector('.js-map-active-input:checked').closest('.js-row');

				var coordinatesInput = row.querySelector('input.js-map-coordinates');
				var coordinatesRealInput = row.querySelector('input.js-map-coordinates-real');

				coordinatesInput.value = JSON.stringify(e.latlng);
				coordinatesRealInput.value = JSON.stringify(pixelCoords);

				refreshMarkers();
			}
		});
	}

	var markers = [];
	var markerGroup = L.layerGroup().addTo(map);

	function getpixelCoordinates(e) {
		var pixelCoords = map.latLngToContainerPoint(e.latlng);
		var xInPixels = (pixelCoords.x / map.getSize().x) * mapWidth;
		var yInPixels = (pixelCoords.y / map.getSize().y) * mapHeight;
		return { x: Math.round(xInPixels), y: Math.round(yInPixels) };
	}

	function addPointToMarkers(row) {
		var coords = row.querySelector('.js-map-coordinates').value;
		if (!coords) return false;

		var index = row.querySelector('.js-map-active-input').getAttribute('data-index');
		var title = 'Точка №' + index;

		var select = row.querySelector('.js-point-object-select');
		if (select) {
			var option = select.options[select.selectedIndex];
			if (option && option.value) {
				title += ' - ' + option.text;
			}
		}

		var latlng = JSON.parse(coords);
		var marker = L.marker([latlng.lat, latlng.lng]);
		marker.bindPopup(title);

		markers[index] = marker;
	}

	function setMapMarkers() {
		removeAllMarkers();
		if (markers.length > 0) {
			markers.forEach((marker) => {
				marker.addTo(markerGroup);
			});
		}
	}

	function removeAllMarkers() {
		map.removeLayer(markerGroup);
		markerGroup = L.layerGroup().addTo(map);
	}

	function refreshMarkers() {
		rows = document.querySelectorAll('.js-points-wrap .js-row');
		if (!rows.length) {
			markers = [];
			return false;
		}

		removeAllMarkers();
		markers = [];

		rows.forEach((row) => {
			addPointToMarkers(row);
		});

		setMapMarkers();
	}

	refreshMarkers();
}

document.addEventListener('click', (e) => {
	if (e.target.closest('.js-map-add-template-btn')) {
		addNewPointTemplate(e.target.closest('.js-map-add-template-btn'));
	} else if (e.target.closest('.js-btn-delete-row')) {
		removePointRow(e.target.closest('.js-btn-delete-row'));
	}
});

var pointRowIndex = document.querySelectorAll('.js-points-wrap .js-row').length;

function addNewPointTemplate($this) {
	pointRowIndex++;
	var type = $this.getAttribute('data-type');
	var template = document.querySelector('template[data-type="' + type + '"]');
	if (!template) return false;

	var templateHTML = template.innerHTML;
	templateHTML = templateHTML.split('[:INDEX:]').join(pointRowIndex);

	var wrap = document.querySelector('.js-points-wrap');
	var clone = document.createElement('div');
	clone.innerHTML = templateHTML;

	wrap.appendChild(clone);

	if (type === 'group') {
		var groupSelect = clone.querySelector('.js-grouped-infrastructures');
		if (groupSelect && typeof $ !== 'undefined' && $.fn.selectize) {
			if (groupSelect.selectize) {
				groupSelect.selectize.destroy();
			}
			$(groupSelect).selectize({});
		}
	}

	var activeInput = clone.querySelector('.js-map-active-input');
	if (activeInput) {
		activeInput.click();
	}

	refreshMarkers();
}

function removePointRow($this) {
	var row = $this.closest('.js-row');
	var index = row.querySelector('.js-map-active-input').getAttribute('data-index');

	if (index && markers[index]) {
		markers.splice(index, 1);
	}

	row.remove();
	refreshMarkers();
}