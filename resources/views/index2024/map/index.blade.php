@extends('index2024.layouts.layout', ['body_class' => 'p-plan'])

@section('content')
    <style>
        .p-plan .b-title-big-2_content:not(:last-child) {
            margin-bottom: 32px;
        }

        .p-plan .b-s-presintation {
            margin-bottom: 24px !important;
        }

        .p-plan .b-s-plan-map__filter {
            display: none !important;
        }

        .p-plan .b-s-plan-map__back {
            display: flex !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        .p-plan .b-genplan-house-marker {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            overflow: hidden;
            border-radius: 50%;
            background: #8e9c74;
            color: #fff;
        }

        .p-plan .b-s-choose-housing__point-link,
        .p-plan .b-s-choose-housing__point-link:hover,
        .p-plan .b-s-choose-housing__point-link:focus,
        .p-plan .b-s-choose-housing__point-link:active {
            text-decoration: none !important;
        }

        .p-plan .b-genplan-house-marker_custom {
            position: relative;
            left: 50%;
            transform: translateX(-50%);
            width: max-content;
            min-width: 100%;
            max-width: none;
            padding: 0 6px;
            box-sizing: border-box;
            overflow: visible;
            border-radius: 28px;
            box-shadow: inset 0 0 0 3px #fff;
        }

        .p-plan .b-genplan-house-marker__number {
            font-size: 16px;
            font-weight: 600;
            line-height: 1;
            letter-spacing: -0.03em;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .p-plan .b-genplan-house-marker__icon {
            width: 28px;
            height: 28px;
            border-radius: 0;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
    </style>

    <div class="l-container-fix-r">
        {{ Breadcrumbs::render('gen-plan.index') }}
        <h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">
            {!! $article->custom_attributes->title !!}
        </h1>
    </div>

    <section class="b-s-presintation mb-96">
        <div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
            <svg class="icon icon-scroll ">
                <use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
            </svg>
        </div>
        <div class="l-container-fix">
            <a class="b-btn b-btn_md b-btn_brand" href="{{ route('index.infrastructure.index') }}">
                Смотреть инфраструктуру
            </a>
            <div class="b-text">
                {!! $article->custom_attributes->content !!}
            </div>
        </div>
    </section>
    <section class="b-s-plan-map" data-plan-map="true">
        <button class="b-btn-circle b-btn-circle_md b-btn-circle_l-beige b-s-plan-map__back" data-back="true">
            <img class="b-btn-circle__icon" src="/assets/index2024/img/arr-l-dust.svg" />
        </button>
        <div class="b-map-inner" id="plan-map" data-img-path="/assets/map"></div>
        <div class="custom-zoomist-zoomer">
            <button class="custom-zoomer-out" data-zoom-out="true">
                <svg class="icon icon-minus ">
                    <use xlink:href="/assets/index2024/img/sprite.svg#minus"></use>
                </svg>
            </button>
            <button class="custom-zoomer-in" data-zoom-in="true">
                <svg class="icon icon-plus ">
                    <use xlink:href="/assets/index2024/img/sprite.svg#plus"></use>
                </svg>
            </button>
        </div>
    </section>
    @if (!request()->all())
        @prepend('scripts')
            <script>
                var quartersData = JSON.parse(@json($quartersDataJson));
                var pointsData = JSON.parse(@json($mapPointsDataJson));
                console.log(quartersData);
                console.log(pointsData);
            </script>
        @endprepend
    @else
        @prepend('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    window.addEventListener('load', function() {
                        const targetElement = document.querySelector('.b-s-plan-map');
                        if (targetElement) {
                            targetElement.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });

                        }
                    });
                });



                // 1. Уничтожение существующей карты (ядерный вариант)
                function destroyMap() {
                    const container = document.getElementById('plan-map');
                    if (!container) return;

                    // Полностью пересоздаем контейнер
                    const newContainer = container.cloneNode(false);
                    container.parentNode.replaceChild(newContainer, container);

                    // Удаляем все экземпляры карт
                    if (typeof L !== 'undefined' && L.Map && L.Map._instances) {
                        Object.values(L.Map._instances).forEach(map => map.remove());
                    }
                }

                // 2. Получаем данные из шаблона
                const quartersData = @json($quartersDataJson ?: 'null');
                const pointsData = @json($mapPointsDataJson ?: 'null');

                // 3. Основная функция инициализации
                function initMap() {
                    // Уничтожаем предыдущую карту
                    destroyMap();

                    const container = document.getElementById('plan-map');
                    if (!container) {
                        console.error('Контейнер карты не найден');
                        return;
                    }

                    // Парсим данные
                    const quarters = quartersData ? JSON.parse(quartersData) : null;
                    const points = pointsData ? JSON.parse(pointsData) : null;

                    // Создаем карту
                    const map = L.map(container, {
                        zoomSnap: 0.1,
                        doubleClickZoom: false,
                        gestureHandling: true
                    });

                    // Базовый слой
                    const imgPath = container.getAttribute('data-img-path') || '/assets/map';
                    L.tileLayer(`${imgPath}/{z}/{x}x{y}.jpg`, {
                        minZoom: 3,
                        maxZoom: 7,
                        attribution: '',
                        tms: false
                    }).addTo(map);

                    // Установка границ
                    const southWest = map.unproject([0, 4444], map.getMaxZoom());
                    const northEast = map.unproject([12000, 0], map.getMaxZoom());
                    const bounds = L.latLngBounds(southWest, northEast);
                    map.setMaxBounds(bounds);
                    map.scrollWheelZoom.disable();

                    // Начальный зум
                    const zoom = (map.getBoundsZoom(bounds) + 0.1).toFixed(1);
                    map.setMinZoom(zoom);

                    // 4. Обработка координат из URL
                    const urlParams = new URLSearchParams(window.location.search);
                    const urlLat = parseFloat(urlParams.get('lat'));
                    const urlLng = parseFloat(urlParams.get('lng'));
                    const urlZoom = parseInt(urlParams.get('zoom')) || zoom;

                    // Установка начального вида
                    if (!isNaN(urlLat) && !isNaN(urlLng)) {
                        map.setView([urlLat, urlLng], urlZoom);
                    } else {
                        map.setView([83, -120], zoom);
                    }



                    points.forEach(point => {
                        const marker = L.marker(point.coordinates, {
                            icon: L.divIcon({
                                iconSize: [56, 56],
                                iconAnchor: [34, 34],
                                html: point.html
                            }),
                            autoClose: false,
                            closeOnClick: false
                        }).addTo(map);

                        // Создаем popup с изображением стрелки
                        const arrowImage = `<svg width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.6665 19.0918C9.37365 19.3846 8.89886 19.3846 8.60596 19.0918L0.225097 10.7109L1.28564 9.65039L8.38525 16.75L8.38525 0.751953L9.88525 0.751953L9.88525 16.752L16.9868 9.65039L18.0474 10.7109L9.6665 19.0918Z" fill="white"/>`;

                        marker.bindPopup(arrowImage, {
                            autoClose: false,
                            closeOnEscapeKey: false,
                            closeButton: false,
                            offset: L.point(-6, 0),
                            className: 'arrow-down-popup'
                        });

                        // Открываем для нужного маркера
                        if (!isNaN(urlLat) && !isNaN(urlLng) &&
                            Math.abs(point.coordinates[0] - urlLat) < 0.0001 &&
                            Math.abs(point.coordinates[1] - urlLng) < 0.0001) {

                            setTimeout(() => {
                                marker.openPopup();
                                marker.off('mouseover');
                                marker.off('mouseout');
                            }, 100);
                        }
                    });

                    // Стили для стрелки
                    const style = document.createElement('style');
                    style.textContent = `
                        .arrow-down-popup .leaflet-popup-content-wrapper {
                            background: transparent !important;
                            border: none !important;
                            box-shadow: none !important;
                            padding: 0 !important;
                        }
                        .arrow-down-popup .leaflet-popup-content {
                            margin: 0 !important;
                            text-align: center;
                            width: 44px !important;
                            height: 44px !important;
                            border: 3px solid white;
                            border-radius: 50%;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            background-color: #8e9c74;

                        }
                        .arrow-down-popup .leaflet-popup-tip {
                            display: none !important;
                        }
                    `;
                    document.head.appendChild(style);



                    // 5. Добавление маркеров
                    if (points && points.length) {
                        points.forEach(point => {
                            const marker = L.marker(point.coordinates, {
                                icon: L.divIcon({
                                    iconSize: [56, 56],
                                    iconAnchor: [34, 34],
                                    html: point.html
                                })
                            }).addTo(map);

                            // Если маркер соответствует URL-координатам
                            if (!isNaN(urlLat) && !isNaN(urlLng) &&
                                point.coordinates[0] === urlLat &&
                                point.coordinates[1] === urlLng) {
                                marker.openPopup(); // Показываем popup если есть
                            }
                        });
                    }

                    // 6. Кнопки управления
                    document.querySelector('[data-zoom-out]')?.addEventListener('click', () => map.zoomOut());
                    document.querySelector('[data-zoom-in]')?.addEventListener('click', () => map.zoomIn());
                    document.querySelector('[data-back]')?.addEventListener('click', () => {
                        map.setView([83, -120], zoom);
                    });

                    // 7. Обновление URL при перемещении
                    map.on('moveend', () => {
                        const center = map.getCenter();
                        const url = new URL(window.location);
                        url.searchParams.set('lat', center.lat.toFixed(6));
                        url.searchParams.set('lng', center.lng.toFixed(6));
                        url.searchParams.set('zoom', map.getZoom());
                        window.history.pushState({}, '', url);
                    });

                    // Сохраняем ссылку на карту
                    window._leafletMap = map;
                }

                // Инициализация при загрузке
                document.addEventListener('DOMContentLoaded', initMap);

                // Функция для обновления координат
                window.updateMapCoords = function(lat, lng, zoom) {
                    if (!window._leafletMap) return;

                    window._leafletMap.setView([lat, lng], zoom || window._leafletMap.getZoom());

                    // Обновляем URL
                    const url = new URL(window.location);
                    url.searchParams.set('lat', lat);
                    url.searchParams.set('lng', lng);
                    if (zoom) url.searchParams.set('zoom', zoom);
                    window.history.pushState({}, '', url);
                };
            </script>
        @endprepend
    @endif

    @include('index2024.partials.callback')

    @include('index2024.inc.about_developer')
@endsection
