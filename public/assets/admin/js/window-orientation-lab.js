(function () {
    'use strict';

    const instances = new WeakMap();
    const SVG_NS = 'http://www.w3.org/2000/svg';

    function csrfToken() {
        const element = document.querySelector('meta[name="csrf-token"]');
        return element ? element.content : '';
    }

    async function request(url, options) {
        const response = await fetch(url, Object.assign({
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
        }, options || {}));
        let payload = null;
        try {
            payload = await response.json();
        } catch (error) {
            throw new Error('Сервер вернул некорректный ответ (' + response.status + ').');
        }
        if (!response.ok || !payload.ok) {
            const message = payload.errors && payload.errors[0]
                ? (payload.errors[0].message || Object.values(payload.errors[0]).join(' '))
                : 'Ошибка запроса (' + response.status + ').';
            const exception = new Error(message);
            exception.status = response.status;
            throw exception;
        }
        return payload.data;
    }

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>'"]/g, function (character) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'}[character];
        });
    }

    function setStatus(root, message, isError) {
        const status = root.querySelector('[data-wol-status]');
        if (!status) return;
        status.textContent = message || '';
        status.classList.toggle('wol-status--error', Boolean(isError));
    }

    function stepState(root, current, completeThrough) {
        root.querySelectorAll('[data-wol-step]').forEach(function (step) {
            const number = Number(step.dataset.wolStep);
            step.classList.toggle('wol-step--done', number <= completeThrough);
            step.classList.toggle('wol-step--current', number === current);
            step.classList.toggle('wol-step--locked', number > current);
        });
    }

    function dashboardProgress(data) {
        if (!data.compassesComplete) {
            return {current: 1, completeThrough: 0, message: 'Укажите и сохраните угол севера для дома.'};
        }
        const groups = data.layoutGroups || [];
        const allReady = groups.length > 0 && groups.every(function (group) { return group.status === 'ready'; });
        if (allReady) {
            return {current: 5, completeThrough: 5, message: 'Все типовые схемы размечены и рассчитаны. Макет дома готов.'};
        }
        if (!groups.length || groups.some(function (group) { return group.status === 'new'; })) {
            return {current: 3, completeThrough: 2, message: 'Выберите и разметьте необработанные типовые схемы.'};
        }
        if (groups.some(function (group) { return group.status === 'stale'; })) {
            return {current: 4, completeThrough: 3, message: 'Обновите разметку устаревших типовых схем.'};
        }

        return {current: 5, completeThrough: 4, message: 'Разметка сохранена. Завершите расчёт типовых схем со статусом «Черновик».'};
    }

    function houseFloorSvgMarkup(root, floor, northAngle, x, y, width, height) {
        const title = floor.title || ('Этаж ' + floor.floorNumber);
        const status = floor.stale ? 'Устарело' : (floor.status === 'ready' ? 'Готово' : (floor.status === 'new' ? 'Не размечено' : 'Черновик'));
        const statusClass = floor.stale ? 'stale' : floor.status;
        const meta = title + ' · ' + status + ' · ' + floor.apartmentCount + ' кв./мест · ' + floor.markedWallCount + ' стен · ' + floor.calculatedApartmentCount + ' расч.';
        const frame = '<rect class="wol-house-floor__frame" x="' + x + '" y="' + y + '" width="' + width + '" height="' + height + '" rx="7"></rect>' +
            '<text class="wol-house-floor__title" x="' + (x + 10) + '" y="' + (y + 18) + '">' + escapeHtml(meta) + '</text>';
        if (!floor.preview || !floor.preview.viewBox) {
            return '<a class="wol-house-floor wol-house-floor--error" href="' + escapeHtml(root.dataset.editorBaseUrl + '/' + floor.id) + '"><title>' + escapeHtml(meta) + '</title>' + frame + '<text class="wol-house-floor__empty" x="' + (x + width / 2) + '" y="' + (y + height / 2) + '">Схема недоступна</text></a>';
        }
        const preview = floor.preview;
        const viewBox = preview.viewBox;
        const polygons = preview.apartments.flatMap(function (apartment) {
            return apartment.polygons.map(function (points) {
                return '<polygon class="wol-house-floor__apartment" points="' + points.map(function (point) { return point.x + ',' + point.y; }).join(' ') + '"></polygon>';
            });
        }).join('');
        const labels = preview.apartments.map(function (apartment) {
            const bbox = apartment.bbox;
            return '<text class="wol-house-floor__apartment-label" x="' + (bbox.minX + bbox.width / 2) + '" y="' + (bbox.minY + bbox.height / 2) + '">' + escapeHtml(apartment.label) + '</text>';
        }).join('');
        const walls = preview.markedWalls.map(function (wall) {
            return '<line class="wol-house-floor__marked-wall" x1="' + wall.x1 + '" y1="' + wall.y1 + '" x2="' + wall.x2 + '" y2="' + wall.y2 + '"></line>';
        }).join('');
        const directions = preview.directions.map(function (direction) {
            const azimuth = direction.azimuth == null ? '' : ' · ' + Number(direction.azimuth).toFixed(0) + '°';
            return '<text class="wol-house-floor__direction" x="' + direction.midpoint.x + '" y="' + direction.midpoint.y + '">' + escapeHtml(direction.direction + azimuth) + '</text>';
        }).join('');
        const nestedY = y + 25;
        const nestedHeight = height - 31;
        return '<a class="wol-house-floor wol-house-floor--' + escapeHtml(statusClass) + '" href="' + escapeHtml(root.dataset.editorBaseUrl + '/' + floor.id) + '">' +
            '<title>' + escapeHtml(meta + ' · Север ' + Number(northAngle || 0) + '°' + (floor.geometryErrorCount ? ' · Ошибок ' + floor.geometryErrorCount : '')) + '</title>' + frame +
            '<svg class="wol-house-floor__svg" x="' + (x + 6) + '" y="' + nestedY + '" width="' + (width - 12) + '" height="' + nestedHeight + '" viewBox="' + [viewBox.minX, viewBox.minY, viewBox.width, viewBox.height].join(' ') + '" preserveAspectRatio="xMidYMid meet">' + polygons + labels + walls + directions + '</svg>' +
            '</a>';
    }

    function houseAssemblyMarkup(root, data) {
        const northAngle = data.compass && data.compass.northAngleDeg != null ? data.compass.northAngleDeg : 0;
        const columnWidth = 330;
        const columnGap = 18;
        const headerHeight = 42;
        const floorHeight = 158;
        const maxFloorCount = Math.max.apply(null, data.entrances.map(function (entrance) { return entrance.floors.length; }).concat([1]));
        const totalWidth = data.entrances.length * columnWidth + Math.max(0, data.entrances.length - 1) * columnGap;
        const totalHeight = headerHeight + maxFloorCount * floorHeight;
        const drawing = data.entrances.map(function (entrance, entranceIndex) {
            const x = entranceIndex * (columnWidth + columnGap);
            const floors = entrance.floors.slice().sort(function (left, right) {
                return Number(right.floorNumber || 0) - Number(left.floorNumber || 0);
            });
            const floorOffset = maxFloorCount - floors.length;
            const floorDrawing = floors.map(function (floor, floorIndex) {
                const y = headerHeight + (floorOffset + floorIndex) * floorHeight;
                return houseFloorSvgMarkup(root, floor, northAngle, x, y, columnWidth, floorHeight - 8);
            }).join('');
            return '<g class="wol-house-assembly__entrance"><text class="wol-house-assembly__entrance-title" x="' + (x + columnWidth / 2) + '" y="25">' + escapeHtml(entrance.label) + '</text>' + floorDrawing + '</g>';
        }).join('');
        const svg = '<svg class="wol-house-assembly__svg" width="' + totalWidth + '" height="' + totalHeight + '" viewBox="0 0 ' + totalWidth + ' ' + totalHeight + '" role="img" aria-label="Единая служебная схема дома">' + drawing + '</svg>';

        return '<section class="wol-section wol-house-assembly-section"><h3 class="wol-section__title">Итог. Служебная схема дома</h3><p class="text-muted">Единый технический чертёж: подъезды расположены рядом, этажи выровнены по нижнему уровню. Это не архитектурный фасад. Нажмите на этаж, чтобы открыть его.</p><div class="wol-house-assembly">' + svg + '</div></section>';
    }

    function dashboardMarkup(root, data) {
        const compass = data.compass || {};
        const angle = compass.northAngleDeg == null ? 0 : Number(compass.northAngleDeg);
        const references = (compass.references || []).length
            ? compass.references.map(function (reference) {
                return '<div class="wol-reference"><img src="' + escapeHtml(reference.url) + '" alt="Старый компас: ' + escapeHtml(reference.floorTitle) + '"><small>' + escapeHtml(reference.floorTitle) + '</small></div>';
            }).join('')
            : '<span class="text-muted">Старых изображений компаса нет</span>';
        const compassCard = '<article class="wol-card" data-wol-house-compass>' +
            '<div class="wol-card__head"><h4 class="wol-card__title">Компас дома</h4>' +
            (compass.configured ? '<span class="wol-badge wol-badge--done">Сохранён</span>' : '<span class="wol-badge wol-badge--warning">Нужно сохранить</span>') + '</div>' +
            (compass.suggestedFromLegacy ? '<p class="text-muted">Подставлен одинаковый угол из прежних настроек подъездов. Подтвердите его кнопкой ниже.</p>' : '') +
            '<div class="wol-compass-row"><div class="wol-compass-control" data-wol-compass-drag title="Поверните мышью"><img src="' + escapeHtml(root.dataset.compassImageUrl) + '" alt="Компас дома" style="transform:rotate(' + angle + 'deg)"></div>' +
            '<div><label>Угол севера для всего дома, °</label><div class="wol-angle-controls"><input type="range" min="0" max="359" step="1" value="' + angle + '" data-wol-angle-range><input type="number" min="0" max="359.999" step="1" value="' + angle + '" data-wol-angle-number></div>' +
            '<div class="wol-card__meta"><span>Подъездов: ' + data.entrances.length + '</span></div></div></div>' +
            '<div class="wol-references">' + references + '</div></article>';

        let laterSteps = '<section class="wol-section"><h3 class="wol-section__title">После сохранения компаса здесь появятся подъезды и типовые схемы</h3><p class="text-muted">Один угол севера наследуется всеми подъездами и этажами дома только внутри лаборатории.</p></section>';
        if (data.compassesComplete) {
            const entrances = data.entrances.map(function (entrance) {
                const stack = entrance.floors.map(function (floor) {
                    const status = floor.stale ? 'STALE' : (floor.status === 'new' ? 'Не размечен' : floor.status);
                    return '<div class="wol-floor-stack__item"><span>' + escapeHtml(floor.title || ('Этаж ' + floor.floorNumber)) + '</span><span class="wol-badge ' + (floor.stale ? 'wol-badge--error' : 'wol-badge--test') + '">' + escapeHtml(status) + '</span></div>';
                }).join('');
                return '<article class="wol-card"><div class="wol-card__head"><h4 class="wol-card__title">' + escapeHtml(entrance.label) + '</h4></div><div class="wol-card__meta"><span>Этажей: ' + entrance.floorCount + '</span><span>Квартир/мест: ' + entrance.apartmentCount + '</span></div><div class="wol-floor-stack" aria-label="Служебная схема этажей">' + stack + '</div></article>';
            }).join('');
            const layouts = data.layoutGroups.map(function (group, index) {
                const floors = group.floors.map(function (floor) {
                    return escapeHtml(floor.entranceLabel + ' · ' + (floor.title || ('Этаж ' + floor.floorNumber)));
                }).join(', ');
                const representative = group.floors.find(function (floor) { return floor.id === group.representativeFloorId; }) || group.floors[0];
                const badges = [
                    '<span class="wol-badge ' + ({ready: 'wol-badge--done', draft: 'wol-badge--warning', stale: 'wol-badge--error', new: 'wol-badge--test'}[group.status] || 'wol-badge--test') + '">' + escapeHtml(group.statusLabel) + '</span>',
                    representative.geometryStatus !== 'valid' ? '<span class="wol-badge wol-badge--warning">Ошибок: ' + representative.geometryErrorCount + '</span>' : '<span class="wol-badge wol-badge--done">Геометрия OK</span>',
                ].join(' ');
                return '<a class="wol-card wol-floor-card wol-layout-card--' + escapeHtml(group.status) + '" href="' + escapeHtml(root.dataset.editorBaseUrl + '/' + group.representativeFloorId) + '"><div class="wol-card__head"><h4 class="wol-card__title">Типовая схема ' + (index + 1) + '</h4><span class="wol-badge wol-badge--test">Этажей: ' + group.floorCount + '</span></div><div>' + badges + '</div><div class="wol-card__meta"><span>Сохранено: ' + group.savedFloorCount + '/' + group.floorCount + ' · рассчитано: ' + group.calculatedFloorCount + '/' + group.floorCount + '</span><span>Представитель: ' + escapeHtml(group.representativeLabel) + '</span><span>' + floors + '</span></div><strong>' + (group.status === 'ready' ? 'Открыть готовую схему →' : 'Разметить эту типовую схему →') + '</strong></a>';
            }).join('');
            const invalidFloors = data.entrances.flatMap(function (entrance) {
                return entrance.floors.filter(function (floor) { return !floor.layoutFingerprint; }).map(function (floor) {
                    const badges = [
                        floor.geometryStatus !== 'valid' ? '<span class="wol-badge wol-badge--warning">Ошибок: ' + floor.geometryErrorCount + '</span>' : '<span class="wol-badge wol-badge--done">Геометрия OK</span>',
                    ].join(' ');
                    return '<article class="wol-card"><div class="wol-card__head"><h4 class="wol-card__title">' + escapeHtml(entrance.label + ' · ' + (floor.title || ('Этаж ' + floor.floorNumber))) + '</h4></div><div>' + badges + '</div><p class="text-muted">Этаж не включён в типовые схемы из-за ошибки геометрии.</p></article>';
                });
            }).join('');
            laterSteps = '<section class="wol-section"><h3 class="wol-section__title">Шаг 2. Сформированные подъезды</h3><div class="wol-grid">' + entrances + '</div></section>' +
                '<section class="wol-section"><h3 class="wol-section__title">Шаг 3. Выберите представителя типовой схемы</h3><p class="text-muted">Этажи объединены только при полном совпадении координат. Разметка представителя применяется ко всей группе.</p><div class="wol-grid">' + layouts + invalidFloors + '</div></section>' +
                '<section class="wol-section wol-panel"><h3 class="wol-section__title">Шаги 4–5</h3><p>В редакторе отметьте фасадные стены с окнами один раз для одинаковой типовой схемы, выполните расчёт и нажмите «Сохранить макет».</p></section>' +
                houseAssemblyMarkup(root, data);
        }

        return '<section class="wol-section"><h3 class="wol-section__title">Шаг 1. Укажите север для всего дома</h3><div class="wol-grid">' + compassCard + '</div><div class="wol-actions"><button type="button" class="btn btn-success" data-wol-save-compasses>Сохранить компас и продолжить</button><button type="button" class="btn btn-secondary" data-wol-reload>Обновить данные</button></div></section>' + laterSteps;
    }

    function normalizeAngle(value) {
        let angle = Number(value);
        if (!Number.isFinite(angle)) angle = 0;
        angle %= 360;
        if (angle < 0) angle += 360;
        return Math.round(angle * 1000) / 1000;
    }

    function bindCompass(card, signal) {
        const range = card.querySelector('[data-wol-angle-range]');
        const number = card.querySelector('[data-wol-angle-number]');
        const drag = card.querySelector('[data-wol-compass-drag]');
        const image = drag.querySelector('img');
        const update = function (value) {
            const angle = normalizeAngle(value);
            range.value = String(Math.round(angle));
            number.value = String(angle);
            image.style.transform = 'rotate(' + angle + 'deg)';
        };
        range.addEventListener('input', function () { update(range.value); }, {signal: signal});
        number.addEventListener('input', function () { update(number.value); }, {signal: signal});
        const pointerAngle = function (event) {
            const rect = drag.getBoundingClientRect();
            const dx = event.clientX - (rect.left + rect.width / 2);
            const dy = event.clientY - (rect.top + rect.height / 2);
            update(Math.atan2(dx, -dy) * 180 / Math.PI);
        };
        drag.addEventListener('pointerdown', function (event) {
            drag.setPointerCapture(event.pointerId);
            pointerAngle(event);
        }, {signal: signal});
        drag.addEventListener('pointermove', function (event) {
            if (drag.hasPointerCapture(event.pointerId)) pointerAngle(event);
        }, {signal: signal});
    }

    async function loadDashboard(root, controller) {
        setStatus(root, 'Загрузка данных дома…');
        try {
            const data = await request(root.dataset.dashboardUrl);
            const container = root.querySelector('[data-wol-dashboard]');
            container.innerHTML = dashboardMarkup(root, data);
            bindCompass(root.querySelector('[data-wol-house-compass]'), controller.signal);
            const progress = dashboardProgress(data);
            stepState(root, progress.current, progress.completeThrough);
            setStatus(root, progress.message);

            root.querySelector('[data-wol-reload]').addEventListener('click', function () { loadDashboard(root, controller); }, {signal: controller.signal});
            root.querySelector('[data-wol-save-compasses]').addEventListener('click', async function () {
                const card = root.querySelector('[data-wol-house-compass]');
                const angle = normalizeAngle(card.querySelector('[data-wol-angle-number]').value);
                setStatus(root, 'Сохраняю компас дома…');
                try {
                    await request(root.dataset.compassesUrl, {method: 'POST', body: JSON.stringify({north_angle_deg: angle})});
                    await loadDashboard(root, controller);
                } catch (error) {
                    setStatus(root, error.message, true);
                }
            }, {signal: controller.signal});
        } catch (error) {
            setStatus(root, error.message, true);
            root.querySelector('[data-wol-dashboard]').innerHTML = '<button type="button" class="btn btn-secondary" data-wol-retry>Повторить загрузку</button>';
            root.querySelector('[data-wol-retry]').addEventListener('click', function () { loadDashboard(root, controller); }, {signal: controller.signal});
        }
    }

    function svgElement(name, attributes) {
        const element = document.createElementNS(SVG_NS, name);
        Object.keys(attributes || {}).forEach(function (key) { element.setAttribute(key, attributes[key]); });
        return element;
    }

    function editorKey(apartmentId, segmentKey) {
        return apartmentId + ':' + segmentKey;
    }

    function renderEditorSvg(state) {
        const svg = state.svg;
        const geometry = state.geometry;
        const viewBox = geometry.viewBox;
        svg.replaceChildren();
        svg.setAttribute('viewBox', [viewBox.minX, viewBox.minY, viewBox.width, viewBox.height].join(' '));

        if (geometry.backgroundUrl) {
            svg.appendChild(svgElement('image', {href: geometry.backgroundUrl, x: viewBox.minX, y: viewBox.minY, width: viewBox.width, height: viewBox.height, opacity: '.35', preserveAspectRatio: 'xMidYMid meet'}));
        }

        geometry.apartments.forEach(function (apartment) {
            apartment.polygons.forEach(function (polygon) {
                svg.appendChild(svgElement('polygon', {class: 'wol-apartment-shape', points: polygon.points.map(function (point) { return point.x + ',' + point.y; }).join(' ')}));
                if (state.debug.points) {
                    polygon.points.forEach(function (point) { svg.appendChild(svgElement('circle', {class: 'wol-debug-point', cx: point.x, cy: point.y, r: Math.max(viewBox.width, viewBox.height) * .002})); });
                }
            });
            if (state.debug.bbox) {
                svg.appendChild(svgElement('rect', {class: 'wol-debug-bbox', x: apartment.bbox.minX, y: apartment.bbox.minY, width: apartment.bbox.width, height: apartment.bbox.height}));
            }
            const label = svgElement('text', {class: 'wol-apartment-label', x: apartment.bbox.minX + apartment.bbox.width / 2, y: apartment.bbox.minY + apartment.bbox.height / 2});
            label.textContent = apartment.label;
            svg.appendChild(label);

            apartment.segments.forEach(function (segment, index) {
                const key = editorKey(apartment.apartmentId, segment.segment_key);
                const classes = ['wol-wall'];
                if (segment.shared) classes.push('wol-wall--shared');
                if (state.selected.has(key)) classes.push('wol-wall--selected');
                svg.appendChild(svgElement('line', {class: classes.join(' '), x1: segment.x1, y1: segment.y1, x2: segment.x2, y2: segment.y2}));

                const hit = svgElement('line', {class: 'wol-wall-hit' + (segment.shared && !state.debug.internal ? ' wol-wall-hit--disabled' : ''), x1: segment.x1, y1: segment.y1, x2: segment.x2, y2: segment.y2, tabindex: '0'});
                hit.addEventListener('mouseenter', function () { showDiagnostics(state, apartment, segment, index); });
                hit.addEventListener('focus', function () { showDiagnostics(state, apartment, segment, index); });
                hit.addEventListener('click', function () {
                    if (segment.shared && !state.debug.internal) return;
                    state.selected.has(key) ? state.selected.delete(key) : state.selected.add(key);
                    renderEditorSvg(state);
                });
                svg.appendChild(hit);

                if (state.debug.numbers) {
                    const text = svgElement('text', {class: 'wol-segment-number', x: (segment.x1 + segment.x2) / 2, y: (segment.y1 + segment.y2) / 2});
                    text.textContent = String(index + 1);
                    svg.appendChild(text);
                }
            });
        });

        if (state.debug.normals) drawNormals(state);
    }

    function drawNormals(state) {
        Object.keys(state.results || {}).forEach(function (apartmentId) {
            (state.results[apartmentId] || []).forEach(function (item) {
                const source = state.segmentMap.get(editorKey(Number(apartmentId), item.segment_key));
                if (!source) return;
                const length = Math.max(state.geometry.viewBox.width, state.geometry.viewBox.height) * .035;
                state.svg.appendChild(svgElement('line', {
                    class: 'wol-normal',
                    x1: item.midpoint.x,
                    y1: item.midpoint.y,
                    x2: item.midpoint.x + item.normal.x * length,
                    y2: item.midpoint.y + item.normal.y * length,
                }));
            });
        });
    }

    function showDiagnostics(state, apartment, segment, index) {
        state.diagnostics.textContent = JSON.stringify({
            apartmentId: apartment.apartmentId,
            label: apartment.label,
            svgHash: apartment.svgHash,
            bbox: apartment.bbox,
            wallCount: apartment.wallCount,
            segmentNumber: index + 1,
            segmentKey: segment.segment_key,
            coordinates: [segment.x1, segment.y1, segment.x2, segment.y2],
            shared: segment.shared,
            sharedWith: segment.shared_with,
            selected: state.selected.has(editorKey(apartment.apartmentId, segment.segment_key)),
            result: (state.results[apartment.apartmentId] || []).find(function (item) { return item.segment_key === segment.segment_key; }) || null,
        }, null, 2);
    }

    function renderResults(state, errors) {
        const rows = [];
        Object.keys(state.results || {}).forEach(function (apartmentId) {
            const apartment = state.geometry.apartments.find(function (item) { return item.apartmentId === Number(apartmentId); });
            (state.results[apartmentId] || []).forEach(function (item) {
                rows.push('<div class="wol-result-row"><span>' + escapeHtml(apartment ? apartment.label : apartmentId) + ' · ' + escapeHtml(item.direction_8) + '</span><strong>' + Number(item.azimuth).toFixed(2) + '°</strong></div>');
            });
        });
        (errors || []).forEach(function (error) { rows.push('<div class="wol-result-row"><span>Объект ' + error.apartmentId + '</span><strong class="text-danger">' + escapeHtml(error.message) + '</strong></div>'); });
        state.resultsContainer.innerHTML = rows.length ? rows.join('') : 'Нет рассчитанных стен.';
    }

    function marksPayload(state) {
        return Array.from(state.selected).map(function (key) {
            const separator = key.indexOf(':');
            return {apartment_id: Number(key.slice(0, separator)), segment_key: key.slice(separator + 1)};
        });
    }

    async function saveMarks(state) {
        const data = await request(state.root.dataset.marksUrl, {
            method: 'POST',
            body: JSON.stringify({geometry_hash: state.geometry.geometryHash, marks: marksPayload(state)}),
        });
        setStatus(state.root, 'Стены сохранены: ' + data.markedWallCount + '. Обновлено этажей: ' + data.layoutGroup.floorCount + '.');
        return data;
    }

    async function calculate(state) {
        await saveMarks(state);
        const data = await request(state.root.dataset.calculateUrl, {method: 'POST', body: '{}'});
        state.results = data.results || {};
        renderResults(state, data.errors || []);
        renderEditorSvg(state);
        setStatus(state.root, data.errors && data.errors.length ? 'Расчёт завершён частично. Ошибки показаны справа.' : 'Расчёт выполнен. Макет готов к сохранению.', Boolean(data.errors && data.errors.length));
        return data;
    }

    async function loadEditor(root, controller) {
        setStatus(root, 'Загрузка геометрии этажа…');
        try {
            const geometry = await request(root.dataset.geometryUrl);
            const layoutSummary = root.querySelector('[data-wol-layout-group]');
            if (layoutSummary) {
                const floors = geometry.layoutGroup.floors.map(function (item) {
                    return (item.entranceNumber == null ? 'Без подъезда' : 'Подъезд ' + item.entranceNumber) + ' · ' + (item.title || ('Этаж ' + item.floorNumber));
                }).join(', ');
                layoutSummary.textContent = 'Типовая схема используется на ' + geometry.layoutGroup.floorCount + ' этажах: ' + floors + '.';
            }
            const selected = new Set((geometry.saved.marks || []).map(function (mark) { return editorKey(mark.apartment_id, mark.segment_key); }));
            const state = {
                root: root,
                geometry: geometry,
                selected: selected,
                results: geometry.saved.results || {},
                svg: root.querySelector('[data-wol-svg]'),
                diagnostics: root.querySelector('[data-wol-diagnostics]'),
                resultsContainer: root.querySelector('[data-wol-results]'),
                segmentMap: new Map(),
                debug: {internal: false, numbers: false, normals: false, bbox: false, points: false},
                locked: Boolean(geometry.saved.stale),
            };
            geometry.apartments.forEach(function (apartment) {
                apartment.segments.forEach(function (segment) { state.segmentMap.set(editorKey(apartment.apartmentId, segment.segment_key), {apartment: apartment, segment: segment}); });
            });
            instances.set(root, {controller: controller, state: state});
            renderEditorSvg(state);
            renderResults(state, geometry.diagnostics || []);
            setStatus(root, state.locked ? 'Геометрия изменилась. Старые результаты заблокированы; обновите разметку.' : 'Схема готова. Выберите стены с окнами.', state.locked);

            root.querySelectorAll('[data-wol-debug]').forEach(function (input) {
                input.addEventListener('change', function () { state.debug[input.dataset.wolDebug] = input.checked; renderEditorSvg(state); }, {signal: controller.signal});
            });
            const guarded = async function (action) {
                if (state.locked) return setStatus(root, 'Сначала сбросьте устаревшие экспериментальные данные типовой схемы.', true);
                try { await action(); } catch (error) {
                    if (error.status === 409) state.locked = true;
                    setStatus(root, error.message, true);
                }
            };
            root.querySelector('[data-wol-save-marks]').addEventListener('click', function () { guarded(function () { return saveMarks(state); }); }, {signal: controller.signal});
            root.querySelector('[data-wol-save-layout]').addEventListener('click', function () { guarded(async function () { await calculate(state); setStatus(root, 'Макет сохранён в экспериментальном модуле.'); }); }, {signal: controller.signal});
            const confirmation = root.querySelector('[data-wol-reset-confirm]');
            const reset = root.querySelector('[data-wol-reset]');
            confirmation.addEventListener('change', function () { reset.disabled = !confirmation.checked; }, {signal: controller.signal});
            reset.addEventListener('click', function () {
                guarded(async function () {
                    await request(root.dataset.resetUrl, {method: 'DELETE', body: '{}'});
                    window.location.reload();
                });
            }, {signal: controller.signal});
        } catch (error) {
            setStatus(root, error.message, true);
        }
    }

    function init(root) {
        const current = instances.get(root);
        if (current) current.controller.abort();
        const controller = new AbortController();
        instances.set(root, {controller: controller});
        if (root.matches('[data-window-orientation-lab]')) loadDashboard(root, controller);
        if (root.matches('[data-window-orientation-editor]')) loadEditor(root, controller);
    }

    function initAll() {
        document.querySelectorAll('[data-window-orientation-lab], [data-window-orientation-editor]').forEach(init);
    }

    window.WindowOrientationLab = {init: init, initAll: initAll};
    document.addEventListener('DOMContentLoaded', initAll);
    document.addEventListener('pjax:complete', initAll);
    if (window.jQuery) window.jQuery(document).on('pjax:complete.windowOrientationLab', initAll);
    if (document.readyState !== 'loading') initAll();
}());
