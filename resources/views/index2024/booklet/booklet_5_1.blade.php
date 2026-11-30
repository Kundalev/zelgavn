    <header class="b-header"><img class="b-header__logo" src="../img/logo-colored.svg" alt="" role="presentation"/>
      <div class="b-header__items">
        <div class="b-header__item"><span class="b-header__label"> <img class="b-header__icon" src="../img/home-g.svg" alt="" role="presentation"/><span class="b-header__caption">Офис продаж</span></span><span class="b-header__text">ЖК Зеленая гавань, бул. Зеленой гавани, 5</span>
        </div>
        <div class="b-header__item"><span class="b-header__label"><img class="b-header__icon" src="../img/tel-gr.svg" alt="" role="presentation"/></span><span class="b-header__text">+375 (29) 644 60 15</span>
        </div>
      </div>
    </header>
    <div class="b-booklet-wrapper">
      <span class="b-booklet-wrapper__title">{{ $houseType->title }} в квартале {{ $houseType->getQuarterTitleAttribute() }}</span>
      <div class="b-booklet-map b-booklet-map-2">
        <section class="b-s-plan-map" data-plan-map="true">
            <div class="b-map-inner" id="booklet-map-zoomed" data-img-path="/assets/map"></div>
        </section>
      </div>
        
        @if(!empty($tabs[3]['title']) && !empty($tabs[3]['content']))
            <div class="b-booklet-wrapper__flex">
                <div class="b-booklet-wrapper__item">
                    <span class="b-label-title b-label-title b-label-title_green">
                        <img class="b-label-title__icon" src="../img/ico-flower-white.svg" alt="" role="presentation">
                        <span>{!! $tabs[3]['title'] !!}</span>
                    </span>
                    <div class="b-booklet-wrapper__info-wrap">
                        <span class="b-booklet-wrapper__info-text">
                            {!! $tabs[3]['content'] !!}
                        </span>
                    </div>
                </div>
            </div>
        @endif

      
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

<style>
#booklet-map .leaflet-control-zoom,
#booklet-map .leaflet-control-attribution,
#booklet-map-zoomed .leaflet-control-zoom,
#booklet-map-zoomed .leaflet-control-attribution,{
    display: none !important;
}

#booklet-map .leaflet-div-icon,
#booklet-map-zoomed .leaflet-div-icon{
    background: transparent !important;
    border: none !important;
}

#booklet-map .b-s-plan-map__item,
#booklet-map-zoomed .b-s-plan-map__item{
    fill: rgba(255, 255, 255, 0.48) !important;
    stroke: white !important;
    stroke-width: 2 !important;
    opacity: 1 !important;
}

/* Стили для тултипа квартала */
#booklet-map .b-tooltip-plan-container{
    margin-left: 0;
}

#booklet-map .b-tooltip-plan,
#booklet-map-zoomed .b-tooltip-plan{
    display: block;
    background-color: #fff;
    border-radius: 17px 17px 17px 6px;
    padding: 8px 11px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(142, 156, 116, 0.2);
    text-align: left;
    font-family: 'Lack', sans-serif;
}

#booklet-map .b-tooltip-plan__caption,
#booklet-map-zoomed .b-tooltip-plan__caption{
    display: block;
    font-weight: 400;
    font-size: 9px;
    line-height: 1.29;
    color: #504d4f;
    text-transform: capitalize;
}

#booklet-map .b-tooltip-plan__mod,
#booklet-map-zoomed .b-tooltip-plan__mod{
    display: block;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.2;
    color: #504d4f;
    text-transform: capitalize;
}

/* стрелка тултипа */
.leaflet-tooltip-top:before {
    display: none !important;
}

.leaflet-tooltip-top {
    margin-left: 110px;
    margin-top: 0;
}

.leaflet-tooltip {
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
}

/* Стили для метки дома */
.booklet-marker {
    position: relative;
    display: block;
    width: 27px;
    height: 27px;
}

.booklet-marker__icon {
    display: block;
    width: 27px;
    height: 27px;
    filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
}

.booklet-marker__label {
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    margin-bottom: 6px;
    display: block;
    text-decoration: none;
    background-color: #fff;
    border-radius: 17px 17px 17px 6px;
    padding: 8px 11px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(142, 156, 116, 0.2);
    white-space: nowrap;
    z-index: 1001;
}

.booklet-marker__text {
    font-size: 14px;
    color: #504d4f;
    line-height: 20px;
    font-weight: 500;
    display: block;
}

/* Корректировка позиции маркера */
.leaflet-marker-icon {
    margin-left: -13px !important;
    margin-top: -27px !important;
    width: 27px !important;
    height: 27px !important;
}

.booklet-marker__label.--overflowed{
    bottom: 0;
    margin-bottom: 0;
    transform: none;
    left: 110%;
}



#booklet-map-zoomed .leaflet-control-zoom,
#booklet-map-zoomed .leaflet-control-attribution {
    display: none !important;
}

#booklet-map-zoomed .leaflet-div-icon {
    background: transparent !important;
    border: none !important;
}

#booklet-map-zoomed .b-s-plan-map__item {
    fill: rgba(255, 255, 255, 0.48) !important;
    stroke: white !important;
    stroke-width: 2 !important;
    opacity: 1 !important;
}

/* Стили для тултипа квартала в zoomed карте */
#booklet-map-zoomed .b-tooltip-plan {
    background-color: #fff;
    border-radius: 17px 17px 17px 6px;
    padding: 8px 11px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(142, 156, 116, 0.2);
    text-align: left;
}

#booklet-map-zoomed .b-tooltip-plan__caption {
    display: block;
    font-weight: 400;
    font-size: 9px;
    line-height: 1.29;
    color: #504d4f;
    text-transform: capitalize;
}

#booklet-map-zoomed .b-tooltip-plan__mod {
    display: block;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.2;
    color: #504d4f;
    text-transform: capitalize;
}

/* Стили для метки дома в zoomed карте */
#booklet-map-zoomed .booklet-marker {
    position: relative;
    display: block;
    width: 27px;
    height: 27px;
}

#booklet-map-zoomed .booklet-marker__icon {
    display: block;
    width: 27px;
    height: 27px;
    filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
}

#booklet-map-zoomed .booklet-marker__label {
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    margin-bottom: 6px;
    display: block;
    text-decoration: none;
    background-color: #fff;
    border-radius: 17px 17px 17px 6px;
    padding: 8px 11px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(142, 156, 116, 0.2);
    white-space: nowrap;
    z-index: 1001;
}

#booklet-map-zoomed .booklet-marker__text {
    font-size: 14px;
    color: #504d4f;
    line-height: 20px;
    font-weight: 500;
    display: block;
}

#booklet-map-zoomed .leaflet-marker-icon {
    margin-left: -13px !important;
    margin-top: -27px !important;
    width: 27px !important;
    height: 27px !important;
}

/* Контейнер для двух попапов в zoomed карте */
#booklet-map-zoomed .booklet-popups-stack {
    position: absolute;
    background: transparent;
    pointer-events: none;
    z-index: 2000;
    transform: translate(-50%, -100%);
    margin-top: -15px;
    margin-left: 15px;
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 10px;
}


/* Скрываем стандартные тултипы когда используем комбинированный */
#booklet-map-zoomed.booklet-use-combined .leaflet-tooltip {
    display: none !important;
}

#booklet-map-zoomed.booklet-use-combined .booklet-marker__label {
    display: none !important;
}

/* Стили для попапа дома */
#booklet-map-zoomed .booklet-house-popup {
    background-color: #fff;
    border-radius: 17px 17px 17px 6px;
    padding: 8px 11px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(142, 156, 116, 0.2);
    white-space: nowrap;
    font-size: 14px;
    color: #504d4f;
    line-height: 20px;
    font-weight: 500;
    display: inline-block;
}

/* Стили для попапа квартала */
#booklet-map-zoomed .booklet-quarter-popup {
    background-color: #fff;
    border-radius: 17px 17px 17px 6px;
    padding: 8px 11px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(142, 156, 116, 0.2);
    text-align: left;
    display: inline-block;
}

#booklet-map-zoomed .booklet-quarter-popup .b-tooltip-plan__caption {
    display: block;
    font-weight: 400;
    font-size: 9px;
    line-height: 1.29;
    color: #504d4f;
    text-transform: capitalize;
}

#booklet-map-zoomed .booklet-quarter-popup .b-tooltip-plan__mod {
    display: block;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.2;
    color: #504d4f;
    text-transform: capitalize;
}
</style>


<script>
// ========== КАРТА С ПРИБЛИЖЕНИЕМ (booklet-map-zoomed) ==========
(function() {
    'use strict';
    
    function initBookletMapZoomed() {
        var container = document.getElementById('booklet-map-zoomed');
        if (!container) return;
        
        console.log('Инициализация карты booklet-map-zoomed');
        
        if (typeof L === 'undefined') {
            setTimeout(initBookletMapZoomed, 100);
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
        
        // Добавляем класс для скрытия стандартных элементов
        container.classList.add('booklet-use-combined');
        
        // ========== 2. УНИЧТОЖАЕМ СТАРУЮ КАРТУ ==========
        if (window.bookletMapZoomed) {
            window.bookletMapZoomed.remove();
            window.bookletMapZoomed = null;
        }
        
        container.innerHTML = '';
        container.className = 'b-map-inner booklet-use-combined';
        
        var imgPath = container.getAttribute('data-img-path') || '/assets/map';
        
        // ========== 3. ЖДЕМ РЕАЛЬНЫЙ РАЗМЕР ==========
        setTimeout(function() {
            var rect = container.getBoundingClientRect();
            console.log('Размер контейнера:', rect.width, 'x', rect.height);
            
            try {
                // ========== 4. СОЗДАЕМ КАРТУ ==========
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
                
                window.bookletMapZoomed = map;
                
                // ========== 5. ТАЙЛЫ ==========
                L.tileLayer(imgPath + '/{z}/{x}x{y}.jpg', {
                    minZoom: 3,
                    maxZoom: 7,
                    attribution: '',
                    tms: false,
                    keepBuffer: 10
                }).addTo(map);
                
                // ========== 6. БАУНДЫ ==========
                var southWest = map.unproject([0, 4444], 7);
                var northEast = map.unproject([12000, 0], 7);
                var bounds = L.latLngBounds(southWest, northEast);
                map.setMaxBounds(bounds);
                
                // ========== 7. УСТАНАВЛИВАЕМ МИНИМАЛЬНЫЙ ЗУМ КАК В ПРИМЕРЕ ==========
                var zoomNumb = 1.2;
                var initialZoom = (map.getBoundsZoom(map.options.maxBounds) + zoomNumb).toFixed(1);
                map.setMinZoom(initialZoom);
                map.setView([83, -120], initialZoom);
                
                // ========== 8. ПОЛУЧАЕМ ДАННЫЕ КВАРТАЛА ==========
                var quarter = window.quartersData[0];
                
                // ========== 9. ПРИБЛИЖАЕМСЯ К КВАРТАЛУ КАК В ПРИМЕРЕ ==========
                setTimeout(function() {
                    map.invalidateSize(true);
                    
                    var tempPolygon = L.polygon(quarter.geometry.coordinates[0]);
                    var quarterBounds = tempPolygon.getBounds();
                    
                    console.log('Приближаемся к границам квартала:', quarterBounds);
                    
                    map.fitBounds(quarterBounds, {
                        padding: [20, 20], 
                        maxZoom: 6.5 
                    });
                    
                    setTimeout(function() {
                        // ========== 10. КВАРТАЛ ==========
                        var polygon = L.polygon(quarter.geometry.coordinates[0], {
                            fillColor: 'white',
                            fillOpacity: 0.48,
                            color: '#8E9C74',
                            weight: 3,
                            opacity: 1,
                            className: 'b-s-plan-map__item',
                            interactive: false
                        }).addTo(map);
                        
                        polygon.redraw();
                        
                        console.log('✅ Полигон добавлен, текущий зум:', map.getZoom());
                        
                        // ========== 11. МАРКЕР ==========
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
                        
                        if (point) {
                            // Создаем маркер (без лейбла)
                            var markerHtml = '<div class="booklet-marker">' +
                                '<svg class="booklet-marker__icon" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                                '<path d="M13.1428 0.92779C8.14457 1.10316 3.99231 5.00268 3.51261 9.98023C3.41461 10.9757 3.47135 11.9403 3.64672 12.8636C3.64672 12.8636 3.6622 12.9719 3.71378 13.1782C3.86852 13.8694 4.10063 14.54 4.38949 15.1693C5.39531 17.5523 7.72161 21.5395 12.9416 25.8775C13.2614 26.1457 13.7308 26.1457 14.0557 25.8775C19.2757 21.5447 21.602 17.5575 22.613 15.1641C22.907 14.5348 23.134 13.8694 23.2887 13.1731C23.3351 12.9719 23.3558 12.8584 23.3558 12.8584C23.4744 12.2395 23.5363 11.605 23.5363 10.9551C23.5363 5.29153 18.8476 0.726624 13.1428 0.92779ZM13.4987 15.9481C10.8061 15.9481 8.62427 13.7663 8.62427 11.0737C8.62427 8.38123 10.8061 6.19936 13.4987 6.19936C16.1912 6.19936 18.3731 8.38123 18.3731 11.0737C18.3731 13.7663 16.1912 15.9481 13.4987 15.9481Z" fill="white" stroke="#8E9C74" stroke-width="1.5"/>' +
                                '</svg>' +
                                '</div>';
                            
                            var icon = L.divIcon({
                                iconSize: [27, 27],
                                iconAnchor: [13, 27],
                                popupAnchor: [0, -27],
                                html: markerHtml,
                                className: 'leaflet-div-icon'
                            });
                            
                            var marker = L.marker(point, {
                                icon: icon,
                                zIndexOffset: 1000,
                                interactive: false
                            }).addTo(map);
                            
                            // ========== 12. СОЗДАЕМ ДВА ОТДЕЛЬНЫХ ПОПАПА ==========
                            var name = (quarter.properties?.name || '').replace(/"/g, '');
                            var caption = quarter.properties?.caption || 'Квартал';
                            
                            // Контейнер для стека попапов
                            var popupsStack = document.createElement('div');
                            popupsStack.className = 'booklet-popups-stack';
                            
                            // Попап квартала
                            var quarterPopup = document.createElement('div');
                            quarterPopup.className = 'booklet-quarter-popup';
                            quarterPopup.innerHTML = 
                                '<span class="b-tooltip-plan__caption">' + caption + '</span>' +
                                '<span class="b-title-5 b-tooltip-plan__mod">' + name + '</span>';
                            
                            // Попап дома
                            var housePopup = document.createElement('div');
                            housePopup.className = 'booklet-house-popup';
                            housePopup.innerHTML = '<span class="booklet-marker__text">' + pointTitle + '</span>';
                            
                            // Собираем стек
                            popupsStack.appendChild(housePopup);
                            popupsStack.appendChild(quarterPopup);
                            container.appendChild(popupsStack);
                            
                            // Функция обновления позиции стека попапов
                            function updatePopupsPosition() {
                                try {
                                    // Получаем позицию маркера в пикселях
                                    var markerPoint = map.latLngToContainerPoint(point);
                                    
                                    // Позиционируем стек над маркером
                                    popupsStack.style.left = markerPoint.x + 'px';
                                    popupsStack.style.top = markerPoint.y + 'px';
                                    
                                    // Проверяем выход за границы
                                    var stackRect = popupsStack.getBoundingClientRect();
                                    var containerRect = container.getBoundingClientRect();
                                    
                                    // Корректировка по горизонтали если выходит за края
                                    if (stackRect.left < containerRect.left) {
                                        popupsStack.style.left = (markerPoint.x + (containerRect.left - stackRect.left) + 10) + 'px';
                                    }
                                    if (stackRect.right > containerRect.right) {
                                        popupsStack.style.left = (markerPoint.x - (stackRect.right - containerRect.right) - 10) + 'px';
                                    }
                                    
                                    // Корректировка по вертикали если слишком высоко
                                    if (stackRect.top < containerRect.top) {
                                        popupsStack.style.marginTop = '10px';
                                        popupsStack.style.transform = 'translate(-50%, 0)';
                                    } else {
                                        popupsStack.style.marginTop = '-15px';
                                        popupsStack.style.transform = 'translate(0, -100%)';
                                    }
                                    
                                } catch(e) {
                                    console.error('Ошибка при обновлении позиции попапов:', e);
                                }
                            }
                            
                            // Обновляем позицию при изменении карты
                            map.on('zoomend moveend', updatePopupsPosition);
                            
                            // Первоначальное обновление
                            setTimeout(updatePopupsPosition, 500);
                            setTimeout(updatePopupsPosition, 1000);
                            
                            // Наблюдатель за изменениями размера
                            if (window.ResizeObserver) {
                                var resizeObserver = new ResizeObserver(function() {
                                    updatePopupsPosition();
                                });
                                resizeObserver.observe(popupsStack);
                            }
                        }
                        
                        // ========== 13. ФИНАЛЬНЫЙ RESIZE ==========
                        map.invalidateSize(true);
                        
                        setTimeout(function() {
                            polygon.redraw();
                            console.log('зум:', map.getZoom());
                        }, 200);
                        
                    }, 300);
                    
                }, 150);
                
            } catch(e) {
                console.error('Ошибка:', e);
            }
        }, 100);
    }
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBookletMapZoomed);
    } else {
        initBookletMapZoomed();
    }
    
})();
</script>