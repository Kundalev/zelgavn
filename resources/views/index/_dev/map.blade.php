@extends('index.root')

@section('pageTitle', 'awards')

@section('content')
	<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интерактивная карта с Leaflet</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map {
            /*height: 700px; !* Высота карты *!*/
            /*width: 100%; !* Ширина карты *!*/
            width: 1920px; /* Ширина карты */
            height: 711px; /* Ширина карты */
            margin-top: 500px;
            margin-bottom: 500px;
            border: 10px solid #eee;
        }
        .custom-marker {
            background-image: url('/assets/map/pointer.png'); /* Укажите путь к вашему изображению */
            background-size: cover;
            width: 68px; /* Ширина маркера */
            height: 68px; /* Высота маркера */
            border-radius: 50%; /* Закругленные углы */
        }
        .leaflet-popup-content{
        	color: black;
        }
    </style>
</head>
<body>

<div id="map" ></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
	// var map = L.map('map', {
	// 	  crs: L.CRS.Simple, // CRS.Simple, which represents a square grid:
	// 	  minZoom: -2,
	// 	  maxZoom: 1
	// 	})
	//	
	// var bounds = [[0, 0], [12000, 4444]];
	// var image = L.imageOverlay('/ZelGavan_Still_Cam1_D17_12K_pattern.jpg', bounds).addTo(map);


    // Шаг 2: Инициализация карты
    // var map = L.map('map').setView([300, 400], 10); // Координаты центра карты (Москва)
	//
    // // Шаг 3: Добавление тайловой карты
    // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    //     maxZoom: 19,
    //     attribution: '© OpenStreetMap'
    // }).addTo(map);
    // 	// var map = L.map('map', {
	// // 	  crs: L.CRS.Simple, // CRS.Simple, which represents a square grid:
	// // 	  minZoom: -2,
	// // 	  maxZoom: 1
	// // 	})
	//
	//
	// var imageUrl = '/ZelGavan_Still_Cam1_D17_12K_pattern.jpg'; // Путь к вашему изображению
	// var imageBounds =  [[0, 0], [12000, 4444]]; // Координаты углов изображения
	// L.imageOverlay(imageUrl, imageBounds).addTo(map);
	//
    // // Добавление маркера
    // var marker = L.marker([300, 400]).addTo(map); // Установите координаты маркера
    // marker.bindPopup('<b>Центр изображения!</b>').openPopup();


    // // Шаг 4: Добавление маркера
    // var marker = L.marker([55.751244, 37.618423]).addTo(map);
    // marker.bindPopup('<b>Москва!</b><br>Это столица России.').openPopup();
    
    var map = L.map('map', {zoomSnap: 0.1}).setView([0,0],7);

	L.tileLayer('/assets/map/{z}/{x}x{y}.jpg',{
		minZoom: 4,
		maxZoom: 7,
		attribution: '',
		tms: false
	}).addTo(map);

	// Установка границ карты
	var southWest = map.unproject([0, 4444], map.getMaxZoom());
	var northEast = map.unproject([12000, 0], map.getMaxZoom());
	var bounds = L.latLngBounds(southWest, northEast);

	// Ограничение области видимости
	map.setMaxBounds(bounds);
	
	var zoom = (map.getBoundsZoom( map.options.maxBounds )+0.1).toFixed(1);
	map.setMinZoom(zoom);
	map.setView([83, -120], zoom);
	
	// Запрет перемещения карты за пределы заданных границ
	map.on('drag', function() {
		map.panInsideBounds(bounds);
	})
        // Добавление пользовательского маркера
        var customMarker = L.divIcon({
            className: 'custom-marker',
            iconSize: [68, 68], // Размер маркера
            iconAnchor: [34, 34] // Точка привязки маркера
        });

        // Координаты для маркера
        var markerCoordinates = [83, -120]; // Замените на ваши координаты

        // Создание маркера и добавление его на карту
        var marker = L.marker(markerCoordinates, { icon: customMarker }).addTo(map);

        // // Добавление всплывающего балуна
        // marker.bindPopup("Это ваш маркер!");
                // Кастомный HTML для балуна
        var customPopupContent = 
            `<div class="custom-popup" style="color: black!important">
                <h3 style="color: black!important">Заголовок</h3>
                <p style="color: black!important">Это кастомный HTML-балун!</p>
                <a href="https://example.com" target="_blank">Ссылка</a>
            </div>`
        ;

        // Привязка кастомного HTML к маркеру
        marker.bindPopup(customPopupContent);
        

        // Установка события для открытия балуна по наведению
        marker.on('click', function(e) {
            this.openPopup();
        });
        // marker.on('mouseout', function(e) {
        //     this.closePopup();
        // });
        // Добавление обработчика события клика на карту
        map.on('click', function(e) {
            console.log("Координаты клика: ", e.latlng);
            showPixelCoordinates(e);
            // var pixelCoords = map.latLngToContainerPoint(e.latlng);
            // console.log(pixelCoords);
            // console.log('Координаты в пикселях: ' + pixelCoords.x + ', ' + pixelCoords.y);
        });
        
        // Функция для отображения координат в пикселях оригинального изображения
        function showPixelCoordinates(e) {
            var pixelCoords = map.latLngToContainerPoint(e.latlng);
            var originalWidth = 12000; // Ширина оригинального изображения в пикселях
            var originalHeight = 4444; // Высота оригинального изображения в пикселях

            // Преобразование координат в пиксели оригинального изображения
            var xInPixels = (pixelCoords.x / map.getSize().x) * originalWidth;
            var yInPixels = (pixelCoords.y / map.getSize().y) * originalHeight;

            console.log('Координаты в пикселях: X: ' + Math.round(xInPixels) + ', Y: ' + Math.round(yInPixels));
        }
        
              // Функция для отображения координат в пикселях
        // function showPixelCoordinates(e) {
        //     // Получаем координаты в пикселях
        //     var pixelCoords = map.latLngToContainerPoint(e.latlng);
        //     alert('Координаты в пикселях: ' + pixelCoords.x + ', ' + pixelCoords.y);
        // }
		//
        // // Установка события для клика на карте
        // map.on('click', showPixelCoordinates);
</script>

</body>
</html>

@endsection