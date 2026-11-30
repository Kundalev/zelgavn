    <header class="b-header"><img class="b-header__logo" src="../img/logo-colored.svg" alt="" role="presentation"/>
      <div class="b-header__items">
        <div class="b-header__item"><span class="b-header__label"> <img class="b-header__icon" src="../img/home-g.svg" alt="" role="presentation"/><span class="b-header__caption">Офис продаж</span></span><span class="b-header__text">ЖК Зеленая гавань, бул. Зеленой гавани, 5</span>
        </div>
        <div class="b-header__item"><span class="b-header__label"><img class="b-header__icon" src="../img/tel-gr.svg" alt="" role="presentation"/></span><span class="b-header__text">+375 (29) 644 60 15</span>
        </div>
      </div>
    </header>
    <div class="b-booklet-wrapper">
      <span class="b-booklet-wrapper__title">{{ $houseType->title }} на генплане</span>
      <div class="b-booklet-map">
        <section class="b-s-plan-map" data-plan-map="true">
            <!--<button class="b-btn-circle b-btn-circle_md b-btn-circle_l-beige b-s-plan-map__back" data-back="true">
                <img class="b-btn-circle__icon" src="/assets/index2024/img/arr-l-dust.svg" />
            </button>-->
            <div class="b-map-inner" id="booklet-map" data-img-path="/assets/map"></div>
        </section>
      </div>
    </div>
    <div class="b-bottom-wrap">
      <span class="b-bottom-text">Зеленая гавань — продажа квартир от застройщика. Сайт zelgavan.by</span>
    </div>
    <svg height="0">
  <filter id="blur">
  <feGaussianBlur stdDeviation="6"></feGaussianBlur>
  </filter>
  <mask id="blur-fade" maskUnits="objectBoundingBox" maskContentUnits="objectBoundingBox">
  <linearGradient id="blur-gradient" gradientUnits="objectBoundingBox" x1="0" y1="1" x2="0" y2="0">
  <stop stop-color="white" stop-opacity="1" offset="0.3"></stop>
  <stop stop-color="white" stop-opacity="0" offset="1"></stop>
  </linearGradient>
  <rect x="0" y="0" width="1" height="1" fill="url(#blur-gradient)"></rect>
  </mask>
  </svg>

    
<script>
    var quartersData = JSON.parse(@json($quartersDataJson));
    var pointsData = JSON.parse(@json($mapPointsDataJson));
    var houseTypeTitle = "{{ $houseType->title }}";
    console.log('кварталы', quartersData);
    console.log('точки', pointsData);
    console.log('название', houseTypeTitle);
</script>


<script>
// ========== КАРТА (booklet-map) ==========
(function() {
    'use strict';
    
    function initBookletMap() {
        var container = document.getElementById('booklet-map');
        if (!container) return;
        
        console.log('📖 Инициализация карты для PDF');
        
        if (typeof L === 'undefined') {
            setTimeout(initBookletMap, 100);
            return;
        }
        
        if (!window.quartersData || !window.quartersData.length) {
            console.error('Нет данных квартала');
            return;
        }
        
        // ========== 1. ЖЕСТКИЕ РАЗМЕРЫ ДО ИНИЦИАЛИЗАЦИИ ==========
        container.style.width = '1019px';
        container.style.height = '400px';
        container.style.margin = '0';
        container.style.padding = '0';
        container.style.position = 'relative';
        container.style.overflow = 'hidden';
        container.style.background = 'white';
        
        // ========== 2. УНИЧТОЖАЕМ СТАРУЮ КАРТУ ==========
        if (window.bookletMap) {
            window.bookletMap.remove();
            window.bookletMap = null;
        }
        
        container.innerHTML = '';
        container.className = 'b-map-inner';
        
        var imgPath = container.getAttribute('data-img-path') || '/assets/map';
        
        // ========== 3. ЖДЕМ РЕАЛЬНЫЙ РАЗМЕР ==========
        setTimeout(function() {
            var rect = container.getBoundingClientRect();
            console.log('Размер контейнера:', rect.width, 'x', rect.height);
            
            try {
                // ========== 4. СОЗДАЕМ КАРТУ ЗАНОВО ==========
                var map = L.map(container, {
                    zoomControl: false,
                    attributionControl: false,
                    doubleClickZoom: false,
                    scrollWheelZoom: false,
                    touchZoom: false,
                    dragging: false,
                    zoomSnap: 0.1,
                    fadeAnimation: false,
                    zoomAnimation: false,
                    markerZoomAnimation: false
                });
                
                window.bookletMap = map;
                
                // ========== 5. ТРОЙНОЙ RESIZE ==========
                map.invalidateSize(true);
                
                // ========== 6. ТАЙЛЫ ==========
                L.tileLayer(imgPath + '/{z}/{x}x{y}.jpg', {
                    minZoom: 3,
                    maxZoom: 7,
                    attribution: '',
                    tms: false,
                    keepBuffer: 10
                }).addTo(map);
                
                // ========== 7. БАУНДЫ ==========
                var southWest = map.unproject([0, 4444], 7);
                var northEast = map.unproject([12000, 0], 7);
                var bounds = L.latLngBounds(southWest, northEast);
                map.setMaxBounds(bounds);
                
                // ========== 8. RESIZE И VIEW ==========
                setTimeout(function() {
                    map.invalidateSize(true);
                    map.setView([83, -120], 3.8);
                    
                    // ========== 9. КВАРТАЛ ==========
                    var quarter = window.quartersData[0];
                    
                    var polygon = L.polygon(quarter.geometry.coordinates[0], {
                        fillColor: 'white',
                        fillOpacity: 0.48,
                        color: 'white',
                        weight: 2,
                        opacity: 1,
                        className: 'b-s-plan-map__item',
                        interactive: false
                    }).addTo(map);
                    
                    // ========== 10. ПОДГОТОВКА ДАННЫХ ТОЧКИ ==========
                    var pointData = window.pointsData;
                    var pointTitle = window.houseTypeTitle || 'Ситихаус 7.9';
                    var point = null;
                    
                    if (pointData) {
                        if (Array.isArray(pointData) && pointData.length) {
                            point = pointData[0].coordinates;
                        } else if (pointData.lat && pointData.lng) {
                            point = [pointData.lat, pointData.lng];
                        }
                    }
                    
                    // ========== 11. ДИНАМИЧЕСКИЙ OFFSET ТУЛТИПА ==========
                    var name = (quarter.properties?.name || '').replace(/"/g, '');
                    var caption = quarter.properties?.caption || 'Квартал';
                    var center = polygon.getBounds().getCenter();
                    
                    var tooltipContent = '<div class="b-tooltip-plan">' +
                        '<span class="b-tooltip-plan__caption">' + caption + '</span>' +
                        '<span class="b-title-5 b-tooltip-plan__mod">' + name + '</span>' +
                        '</div>';
                    
                    // базовый offset
                    var tooltipOffsetX = 60;
                    var tooltipOffsetY = -20;
                    
                    // проверяем близость маркера к центру тултипа
                    if (point) {
                        var centerPx = map.latLngToContainerPoint(center);
                        var pointPx = map.latLngToContainerPoint(L.latLng(point));
                        var dx = Math.abs(centerPx.x - pointPx.x);
                        var dy = Math.abs(centerPx.y - pointPx.y);
                        
                        console.log('Расстояние тултип↔маркер (px):', dx, dy);
                        
                        // если маркер близко — поднимаем тултип выше
                        if (dx < 140 && dy < 80) {
                            tooltipOffsetY = -90;
                        }
                    }
                    
                    // ========== 12. ТУЛТИП ==========
                    L.tooltip({
                        permanent: true,
                        direction: 'top',
                        opacity: 1,
                        offset: [tooltipOffsetX, tooltipOffsetY],
                        className: 'b-tooltip-plan-container'
                    })
                    .setContent(tooltipContent)
                    .setLatLng(center)
                    .addTo(map);
                    
                    // ========== 13. МАРКЕР ==========
                    if (point) {
                        var markerHtml = '<div class="booklet-marker">' +
                            '<svg class="booklet-marker__icon" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                            '<path d="M13.1428 0.92779C8.14457 1.10316 3.99231 5.00268 3.51261 9.98023C3.41461 10.9757 3.47135 11.9403 3.64672 12.8636C3.64672 12.8636 3.6622 12.9719 3.71378 13.1782C3.86852 13.8694 4.10063 14.54 4.38949 15.1693C5.39531 17.5523 7.72161 21.5395 12.9416 25.8775C13.2614 26.1457 13.7308 26.1457 14.0557 25.8775C19.2757 21.5447 21.602 17.5575 22.613 15.1641C22.907 14.5348 23.134 13.8694 23.2887 13.1731C23.3351 12.9719 23.3558 12.8584 23.3558 12.8584C23.4744 12.2395 23.5363 11.605 23.5363 10.9551C23.5363 5.29153 18.8476 0.726624 13.1428 0.92779ZM13.4987 15.9481C10.8061 15.9481 8.62427 13.7663 8.62427 11.0737C8.62427 8.38123 10.8061 6.19936 13.4987 6.19936C16.1912 6.19936 18.3731 8.38123 18.3731 11.0737C18.3731 13.7663 16.1912 15.9481 13.4987 15.9481Z" fill="white" stroke="#8E9C74" stroke-width="1.5"/>' +
                            '</svg>' +
                            '<div class="booklet-marker__label">' +
                            '<span class="booklet-marker__text">' + pointTitle + '</span>' +
                            '</div>' +
                            '</div>';
                        
                        var icon = L.divIcon({
                            iconSize: [27, 27],
                            iconAnchor: [13, 27],
                            popupAnchor: [0, -27],
                            html: markerHtml,
                            className: 'leaflet-div-icon'
                        });
                        
                        L.marker(point, {
                            icon: icon,
                            zIndexOffset: 1000,
                            interactive: false
                        }).addTo(map);
                    }
                    
                    // ========== 14. ФИНАЛЬНЫЙ RESIZE ==========
                    map.invalidateSize(true);
                    console.log('PDF карта готова');
                    
                }, 150);
                
            } catch(e) {
                console.error('Ошибка:', e);
            }
        }, 100);
    }
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBookletMap);
    } else {
        initBookletMap();
    }
    
})();
</script>
