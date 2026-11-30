/* Windows 2.0: existing editor is DOM-relocated (never cloned), publication via guarded switch POST,
   separate GET diagnostics. No extra zoom; preview uses same fixed crop/geometry as public view. */
(function () {
    'use strict';

    var SVG_NS = 'http://www.w3.org/2000/svg';
    var SIDE_LABELS = {N: 'С', NE: 'СВ', E: 'В', SE: 'ЮВ', S: 'Ю', SW: 'ЮЗ', W: 'З', NW: 'СЗ'};
    var SIDE_CODES = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];

    function svgElement(name, attrs) {
        var el = document.createElementNS(SVG_NS, name);
        Object.keys(attrs || {}).forEach(function (key) { el.setAttribute(key, String(attrs[key])); });
        return el;
    }

    function points(coords) {
        if (!Array.isArray(coords) || coords.length < 3) { return ''; }
        var parts = [];
        for (var i = 0; i < coords.length; i++) {
            var pair = coords[i];
            if (!Array.isArray(pair) || pair.length < 2) { return ''; }
            var x = Number(pair[0]);
            var y = Number(pair[1]);
            if (!Number.isFinite(x) || !Number.isFinite(y)) { return ''; }
            parts.push(x + ',' + y);
        }
        return parts.join(' ');
    }

    function textBox(tag, className, text) {
        var el = document.createElement(tag);
        el.className = className;
        el.textContent = text;
        return el;
    }

    function init(root) {
        if (root.dataset.wv2Bound === '1') { return; }
        root.dataset.wv2Bound = '1';

        var state = {data: null, selected: null, loading: false, loaded: false, saving: false};
        var pane = root.closest('.tab-pane');
        // Hide navigation only. Preserve legacy tab panels for the original editor,
        // and preserve the V2 tab slug for existing floor-editor Back links.
        (function hideLegacyWindowTabs() {
            var host = root.closest('.card') || document;
            var nav = host.querySelector('.nav.nav-tabs');
            if (!nav) { return; }
            var v2Anchor = null;
            var hiddenActive = false;
            Array.prototype.forEach.call(nav.querySelectorAll('a.nav-link'), function (anchor) {
                var label = (anchor.textContent || '').trim();
                if (label === 'Окна 2.0 — TEST' || label === 'Окна 2.0') {
                    anchor.textContent = 'Окна 2.0';
                    v2Anchor = anchor;
                } else if (label === 'Окна' || label === 'Ориентация окон — TEST') {
                    if (anchor.classList.contains('active')) { hiddenActive = true; }
                    var item = anchor.closest('.nav-item');
                    if (item) { item.style.display = 'none'; }
                }
            });
            // A legacy bookmarked URL must not leave the user on a hidden active tab.
            if (hiddenActive && v2Anchor) {
                if (window.jQuery && window.jQuery.fn && window.jQuery.fn.tab) {
                    window.jQuery(v2Anchor).tab('show');
                } else { v2Anchor.click(); }
            }
        }());
        var status = root.querySelector('[data-wv2-status]');
        var stats = root.querySelector('[data-wv2-stats]');
        var houses = root.querySelector('[data-wv2-houses]');
        var detail = root.querySelector('[data-wv2-detail]');
        var problems = root.querySelector('[data-wv2-problems]');
        var map = root.querySelector('[data-wv2-map]');
        var mapEmpty = root.querySelector('[data-wv2-map-empty]');
        var filter = root.querySelector('[data-wv2-filter]');
        var mapWrap = root.querySelector('[data-wv2-map-wrap]');
        var visToggle = root.querySelector('[data-wv2-visibility]');
        var visSave = root.querySelector('[data-wv2-save-visibility]');
        var visStatus = root.querySelector('[data-wv2-public-status]');
        var visLabel = root.querySelector('[data-wv2-visibility-label]');
        var editorSlot = root.querySelector('[data-wv2-editor-slot]');
        var editPlaceholder = root.querySelector('[data-wv2-editor-placeholder]');
        // Exactly one instance of the original working module: retain its JS listeners and state.
        var card = root.closest('.card') || document;
        var editor = card.querySelector('[data-windows-house]');
        var restoreMarker = editor ? document.createComment('Windows 2.0: original editor return point') : null;
        if (editor) { editor.parentNode.insertBefore(restoreMarker, editor); }
        else { editPlaceholder.textContent = 'Оригинальный редактор «Окна» не найден. Проверьте настройку windows.enabled.'; }
        var floorTable = editor ? editor.querySelector('[data-wh-floors]') : null;
        // Keep original buttons and click handlers. Only their labels change in V2.
        var computeButtons = editor ? Array.from(editor.querySelectorAll('[data-wh-compute]')) : [];
        var originalComputeLabels = computeButtons.map(function (button) { return button.textContent; });
        function setComputeLabels(inV2) {
            computeButtons.forEach(function (button, index) {
                button.textContent = inV2
                    ? (button.getAttribute('data-force') === '1' ? 'Пересчитать весь дом' : 'Запустить поиск окон')
                    : originalComputeLabels[index];
            });
        }
        var templateBox = root.querySelector('[data-wv2-templates]');
        var templateSummary = root.querySelector('[data-wv2-template-summary]');
        var northInput = editor && editor.querySelector('[data-wh-north]');
        var northSave = editor && editor.querySelector('[data-wh-save]');
        var northMessage = editor && editor.querySelector('[data-wh-settings-msg]');
        var northPreview = editor && editor.querySelector('.wh-preview svg');
        var oldCompassViewBox = northPreview ? northPreview.getAttribute('viewBox') : null;
        var northSavedValue = northInput ? northInput.value : '';

        // The old table remains in the original editor for the old tab and its compute JS.
        // Never remove it from DOM or clone it. In V2, the template table replaces it.
        function toggleFloorTable() {
            if (!floorTable || !editor) { return; }
            floorTable.style.display = editor.parentNode === editorSlot ? 'none' : '';
        }
        function updateNorthAction() {
            if (!northInput || !northSave || !editor) { return; }
            northSave.disabled = editor.parentNode === editorSlot && northInput.value === northSavedValue;
        }
        if (northInput) northInput.addEventListener('input', updateNorthAction);
        if (northMessage && northInput) {
            new MutationObserver(function () {
                if ((northMessage.textContent || '').indexOf('Сохранено.') === 0) {
                    northSavedValue = northInput.value;
                    updateNorthAction();
                }
            }).observe(northMessage, {childList: true, subtree: true, characterData: true});
        }

        function describeGroup(group) {
            var entrances = Array.from(new Set(group.floors.map(function (f) { return Number(f.entrance); })));
            if (entrances.length !== 1) { return 'Несколько подъездов'; }
            return 'Подъезд ' + entrances[0];
        }
        function describeFloors(group) {
            var byEntrance = new Map();
            group.floors.forEach(function (f) {
                var entr = Number(f.entrance);
                if (!byEntrance.has(entr)) byEntrance.set(entr, []);
                byEntrance.get(entr).push(Number(f.floor));
            });
            return Array.from(byEntrance.entries()).map(function (entry) {
                var nums = Array.from(new Set(entry[1])).sort(function (a,b) { return a-b; });
                var contiguous = nums.length > 1 && nums.every(function (n, i) { return n === nums[0] + i; });
                var label = contiguous ? nums[0] + '–' + nums[nums.length-1] : nums.join(', ');
                return (byEntrance.size > 1 ? 'п.' + entry[0] + ': ' : '') + label;
            }).join(' · ');
        }
        function groupStatus(group) {
            var reviewed = group.floors.filter(function (f) { return f.status === 'reviewed'; }).length;
            if (group.confirmed) return {key: 'ok', text: 'Проверено'};
            if (!group.ready) return {key: 'error', text: 'Нужен расчёт / проверка'};
            if (reviewed) return {key: 'partial', text: 'Проверено ' + reviewed + ' из ' + group.count};
            return {key: 'pending', text: 'Не проверено'};
        }
        function renderTemplateGroups() {
            if (!templateBox) return;
            templateBox.replaceChildren();
            var groups = state.data && Array.isArray(state.data.templates) ? state.data.templates : [];
            if (!groups.length) {
                templateBox.textContent = 'Не удалось получить группы планировок.';
                if (templateSummary) templateSummary.textContent = '';
                return;
            }
            var confirmed = groups.filter(function (g) { return groupStatus(g).key === 'ok'; }).length;
            var shared = groups.filter(function (g) { return g.count > 1; }).length;
            if (templateSummary) {
                templateSummary.textContent = 'Всего: ' + groups.length + ' · Проверено: ' + confirmed +
                    ' · Требуют внимания: ' + (groups.length - confirmed) +
                    ' · Общих: ' + shared + ' · Отдельных: ' + (groups.length-shared);
            }
            // Needs attention first; within each priority keep the source ordering stable.
            var order = {error: 0, pending: 1, partial: 2, ok: 3};
            groups = groups.map(function (g,i) { return {group:g, index:i, status:groupStatus(g)}; });
            groups.sort(function (a,b) { return order[a.status.key]-order[b.status.key] || a.index-b.index; });
            var scroll = textBox('div', 'wv2-template-scroll', '');
            var table = document.createElement('table');
            table.className = 'wv2-template-table';
            var thead = document.createElement('thead');
            var header = document.createElement('tr');
            ['Планировка', 'Этажи', 'Статус', ''].forEach(function (title) {
                header.appendChild(textBox('th', '', title));
            });
            thead.appendChild(header);
            table.appendChild(thead);
            var tbody = document.createElement('tbody');
            groups.forEach(function (item) {
                var group = item.group;
                var tr = document.createElement('tr');
                var nameCell = document.createElement('td');
                nameCell.appendChild(textBox('strong', 'wv2-tpl-name', describeGroup(group)));
                nameCell.appendChild(textBox('span', 'wv2-tpl-kind', group.count > 1 ? 'Общий шаблон' : 'Отдельный план'));
                tr.appendChild(nameCell);
                var floorCell = document.createElement('td');
                floorCell.appendChild(textBox('span', 'wv2-tpl-range', describeFloors(group)));
                if (group.count > 1) floorCell.appendChild(textBox('small', 'wv2-tpl-count', ' · ' + group.count + ' эт.'));
                tr.appendChild(floorCell);
                var statusCell = document.createElement('td');
                statusCell.appendChild(textBox('span', 'wv2-tpl-pill wv2-tpl-pill--' + item.status.key, item.status.text));
                tr.appendChild(statusCell);
                var action = document.createElement('td');
                var first = Number(group.representativeFloorId || (group.floors[0] && group.floors[0].id));
                var link = textBox('a', 'wv2-tpl-link', 'Открыть план');
                link.href = fromV2('/admin/windows/floors/' + first);
                link.target = '_blank';
                link.rel = 'noopener';
                link.setAttribute('aria-label', 'Открыть план: ' + describeGroup(group) + ', этажи ' + describeFloors(group));
                action.appendChild(link);
                tr.appendChild(action);
                tbody.appendChild(tr);
            });
            table.appendChild(tbody);
            scroll.appendChild(table);
            templateBox.appendChild(scroll);
        }

        function moveExistingEditor() {
            if (!editor || !restoreMarker || !restoreMarker.parentNode) { return; }
            if (pane && pane.classList.contains('active')) {
                if (editor.parentNode !== editorSlot) { editorSlot.appendChild(editor); }
                editPlaceholder.style.display = 'none';
                decoratePlanStates();
                decorateFloorTable();
                toggleFloorTable();
                setComputeLabels(true);
                if (northPreview) northPreview.setAttribute('viewBox', '865 10 240 240');
                updateNorthAction();
            } else if (editor.parentNode === editorSlot) {
                // Old tab remains exactly as before: diagnostic decorations are removed.
                removeFloorDecorations();
                restoreMarker.parentNode.insertBefore(editor, restoreMarker.nextSibling);
                editPlaceholder.style.display = '';
                toggleFloorTable();
                setComputeLabels(false);
                if (northPreview && oldCompassViewBox) northPreview.setAttribute('viewBox', oldCompassViewBox);
                if (northSave) northSave.disabled = false;
            }
        }

        function collectFloorDiagnostics() {
            var result = new Map();
            if (!state.data) { return result; }
            state.data.apartments.forEach(function (a) {
                var group = result.get(a.floorId);
                if (!group) {
                    group = {windows: [], missing: [], mismatch: [], hidden: [], total: 0};
                    result.set(a.floorId, group);
                }
                group.total++;
                if (a.windowStatus === 'error') { group.windows.push(a.number || a.title); }
                if (a.genplanStatus === 'missing') { group.missing.push(a.number || a.title); }
                if (a.genplanStatus === 'mismatch') { group.mismatch.push(a.number || a.title); }
                if (a.genplanStatus === 'hidden') { group.hidden.push(a.number || a.title); }
            });
            return result;
        }

        // Preserve the original table completely when switching back to the old «Окна» tab.
        // Manual edits (edited) mean neither a failed calculation nor human approval.
        function fromV2(href) {
            if (!href) { return href; }
            try {
                var url = new URL(href, window.location.href);
                if (url.origin !== window.location.origin || !/\/admin\/windows\/floors\/\d+(?:\/|$)/.test(url.pathname)) {
                    return href;
                }
                url.searchParams.set('from', 'windows-v2');
                return url.href;
            } catch (e) { return href; }
        }

        function removeFloorDecorations() {
            if (!floorTable) { return; }
            floorTable.querySelectorAll('[data-wv2-diagnostic-cell], [data-wv2-diagnostic-heading], [data-wv2-review-badge]').forEach(function (element) {
                element.remove();
            });
            floorTable.querySelectorAll('[data-wv2-original-status]').forEach(function (badge) {
                badge.textContent = badge.getAttribute('data-wv2-original-status');
                badge.setAttribute('class', badge.getAttribute('data-wv2-original-class'));
                var oldTitle = badge.getAttribute('data-wv2-original-title');
                if (oldTitle === null || oldTitle === '') { badge.removeAttribute('title'); }
                else { badge.setAttribute('title', oldTitle); }
                badge.removeAttribute('data-wv2-original-status');
                badge.removeAttribute('data-wv2-original-class');
                badge.removeAttribute('data-wv2-original-title');
            });
            floorTable.querySelectorAll('a[data-wv2-original-href]').forEach(function (link) {
                link.setAttribute('href', link.getAttribute('data-wv2-original-href'));
                link.removeAttribute('data-wv2-original-href');
            });
        }

        // A recently opened floor editor may have changed its reviewed/edited flag.
        // Re-read this state from the GET-only diagnostics response; no POST or DB updates here.
        function decoratePlanStates() {
            if (!floorTable || !editor || editor.parentNode !== editorSlot || !pane || !pane.classList.contains('active')) { return; }
            var currentPlans = new Map();
            if (state.data && Array.isArray(state.data.apartments)) {
                state.data.apartments.forEach(function (apartment) {
                    if (apartment.floorPlanStatus && !currentPlans.has(Number(apartment.floorId))) {
                        currentPlans.set(Number(apartment.floorId), apartment.floorPlanStatus);
                    }
                });
            }
            floorTable.querySelectorAll('tbody tr').forEach(function (row) {
                var link = row.querySelector('a[href*="/floors/"]');
                if (!link) { return; }
                if (!link.hasAttribute('data-wv2-original-href')) {
                    link.setAttribute('data-wv2-original-href', link.getAttribute('href'));
                }
                var sourceHref = link.getAttribute('data-wv2-original-href');
                link.href = fromV2(sourceHref);
                var match = sourceHref.match(/\/floors\/(\d+)(?:\/|\?|$)/);
                var planStatus = match ? currentPlans.get(Number(match[1])) : null;
                var badge = row.querySelector('td:nth-child(4) .badge');
                if (!badge) { return; }
                if (!badge.hasAttribute('data-wv2-original-status')) {
                    badge.setAttribute('data-wv2-original-status', badge.textContent);
                    badge.setAttribute('data-wv2-original-class', badge.getAttribute('class') || 'badge');
                    badge.setAttribute('data-wv2-original-title', badge.getAttribute('title') || '');
                }
                var originalClass = badge.getAttribute('data-wv2-original-class') || '';
                var isSafeToRefresh = /badge-(?:info|warning|success)/.test(originalClass);
                var labelType = isSafeToRefresh && /^(auto|edited|reviewed)$/.test(planStatus || '')
                    ? planStatus
                    : (originalClass.indexOf('badge-warning') !== -1 ? 'edited' :
                        originalClass.indexOf('badge-success') !== -1 ? 'reviewed' :
                        originalClass.indexOf('badge-info') !== -1 ? 'auto' : 'other');
                // Keep stale/error/uncalculated states visible; never replace them with a green badge.
                badge.setAttribute('class', badge.getAttribute('data-wv2-original-class'));
                row.querySelectorAll('[data-wv2-review-badge]').forEach(function (existing) { existing.remove(); });
                if (labelType === 'edited') {
                    badge.classList.remove('badge-info', 'badge-success');
                    badge.classList.add('badge-warning');
                    badge.textContent = 'Исправлено вручную · не проверено';
                    badge.title = 'Окна добавлялись, удалялись или разворачивались вручную. План ещё не подтверждён человеком.';
                } else if (labelType === 'auto') {
                    badge.classList.remove('badge-warning', 'badge-success');
                    badge.classList.add('badge-info');
                    badge.textContent = 'Найдено автоматически';
                    badge.title = 'Результат автоматического поиска. Полнота окон человеком ещё не подтверждена.';
                } else if (labelType === 'reviewed') {
                    badge.classList.remove('badge-warning', 'badge-info');
                    badge.classList.add('badge-success');
                    badge.textContent = 'Проверено';
                    badge.title = 'Человек подтвердил план. После изменения окна подтверждение будет сброшено.';
                    var mark = textBox('span', 'badge badge-success ml-2', '✓ Проверено');
                    mark.setAttribute('data-wv2-review-badge', '');
                    mark.title = 'План проверен и подтверждён вручную. Это не гарантия актуальности отдельного JSON генплана.';
                    link.parentNode.appendChild(mark);
                }
            });
        }

        function floorBadge(cell, kind, title, flats) {
            var badge = textBox('span', 'wv2-floor-badge wv2-floor-badge--' + kind, title);
            badge.title = flats.length ? 'Квартиры: ' + flats.join(', ') : title;
            cell.appendChild(badge);
        }

        // The original houseOverview() labels are PLAN processing states. Our column
        // adds independent apartment-level checks and never overwrites those labels.
        function decorateFloorTable() {
            if (!floorTable || !state.data || !pane || !pane.classList.contains('active') || editor.parentNode !== editorSlot) { return; }
            var head = floorTable.querySelector('thead tr');
            if (head && !head.querySelector('[data-wv2-diagnostic-heading]')) {
                var heading = textBox('th', '', 'Диагностика квартир');
                heading.setAttribute('data-wv2-diagnostic-heading', '');
                head.insertBefore(heading, head.lastElementChild);
            }
            decoratePlanStates();
            var groups = collectFloorDiagnostics();
            floorTable.querySelectorAll('tbody tr').forEach(function (row) {
                if (row.querySelector('[data-wv2-diagnostic-cell]')) { return; }
                var link = row.querySelector('a[href*="/floors/"]');
                if (!link) { return; }
                var match = link.getAttribute('href').match(/\/floors\/(\d+)(?:\/|\?|$)/);
                if (!match) { return; }
                var group = groups.get(Number(match[1]));
                if (!group) { return; }
                var cell = document.createElement('td');
                cell.setAttribute('data-wv2-diagnostic-cell', '');
                if (group.windows.length) { floorBadge(cell, 'error', 'Ошибки окон: ' + group.windows.length, group.windows); }
                if (group.missing.length) { floorBadge(cell, 'error', 'Нет в JSON: ' + group.missing.length, group.missing); }
                if (group.mismatch.length) {
                    var title = 'JSON генплана отличается от текущих окон: ' + group.mismatch.length;
                    floorBadge(cell, 'warning', title, group.mismatch);
                    cell.lastChild.title = 'Квартиры ' + group.mismatch.join(', ') + '. Направления в старом JSON генплана и в текущей БД отличаются. Это НЕ означает ошибку ручной разметки. После правок окон может потребоваться пересборка JSON.';
                }
                if (group.hidden.length) { floorBadge(cell, 'hidden', 'Не видно на кадре: ' + group.hidden.length, group.hidden); }
                if (!cell.childNodes.length) { floorBadge(cell, 'ok', 'Проблем нет', []); }
                row.insertBefore(cell, row.lastElementChild);
            });
        }

        function setPublicControls(enabled) {
            visToggle.disabled = false;
            visToggle.checked = !!enabled;
            if (visSave) visSave.disabled = false;
            if (visLabel) visLabel.textContent = enabled ? 'Включено' : 'Выключено';
        }
        visToggle.addEventListener('change', saveVisibility);

        function updateStats() {
            if (!state.data) { return; }
            var data = state.data;
            var all = data.apartments;
            var count = function (predicate) { return all.filter(predicate).length; };
            var ok = count(function (a) { return a.status === 'ok'; });
            var w21 = count(function (a) { return a.windowStatus === 'error'; });
            var missing = count(function (a) { return a.genplanStatus === 'missing'; });
            var mismatch = count(function (a) { return a.genplanStatus === 'mismatch'; });
            var hidden = count(function (a) { return a.genplanStatus === 'hidden'; });
            stats.textContent = 'Квартир: ' + all.length + ' · совпадает с JSON и видно: ' + ok +
                ' · ошибки поиска окон: ' + w21 + ' · нет в JSON генплана: ' + missing +
                ' · расхождений с JSON: ' + mismatch + ' · не видно с ракурса: ' + hidden +
                ' · север: ' + (data.north == null ? 'не задан' : data.north + '°') +
                ' · публикация: ' + (data.publicEnabled ? 'включена' : 'выключена');
        }

        function saveVisibility() {
            if (!state.data || state.saving) { return; }
            var enabled = visToggle.checked;
            if (enabled === Boolean(state.data.publicEnabled)) {
                visStatus.textContent = 'Настройка уже сохранена.';
                return;
            }
            var question = enabled
                ? 'ВКЛЮЧИТЬ «Вид из окон» на ПУБЛИЧНОМ сайте для этого дома? Изменение вступит в силу сразу.'
                : 'ВЫКЛЮЧИТЬ «Вид из окон» на ПУБЛИЧНОМ сайте для этого дома? Изменение вступит в силу сразу.';
            if (!window.confirm(question)) { setPublicControls(state.data.publicEnabled); return; }
            state.saving = true;
            visToggle.disabled = true;
            if (visSave) visSave.disabled = true;
            visStatus.textContent = 'Сохраняю настройку публикации…';
            var csrf = document.querySelector('meta[name="csrf-token"]');
            fetch(root.dataset.publicationUrl, {
                method: 'POST', credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json', 'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                },
                body: JSON.stringify({public_enabled: enabled})
            }).then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    if (!response.ok || !data || data.ok !== true || typeof data.publicEnabled !== 'boolean') {
                        throw new Error(data.message || ('HTTP ' + response.status));
                    }
                    return data;
                });
            }).then(function (data) {
                state.data.publicEnabled = data.publicEnabled;
                visStatus.textContent = 'Сохранено. Публикация ' + (data.publicEnabled ? 'включена' : 'выключена') + '.';
                updateStats();
            }).catch(function (error) {
                visStatus.textContent = 'Не удалось сохранить: ' + error.message + '. Перезагрузите данные для проверки состояния.';
            }).finally(function () {
                state.saving = false;
                setPublicControls(state.data.publicEnabled);
            });
        }
        // Legacy hidden button remains for compatibility; the switch itself saves immediately.
        if (visSave) visSave.addEventListener('click', saveVisibility);

        function mapSize() {
            var data = state.data && state.data.genplan;
            return data && data.width > 0 && data.height > 0 ? data : null;
        }

        // Public static SVG uses viewBox 0 0 cropWidth cropHeight. Never zoom to an apartment.
        function applyStaticFrame() {
            var size = mapSize();
            if (!size) { return; }
            map.setAttribute('viewBox', '0 0 ' + size.width + ' ' + size.height);
            mapWrap.style.aspectRatio = size.width + ' / ' + size.height;
        }

        function drawMap() {
            while (map.firstChild) { map.removeChild(map.firstChild); }
            var size = mapSize();
            if (!size) {
                map.style.display = 'none';
                mapEmpty.textContent = 'Для этого дома пока нет подготовленной геометрии 3D-генплана. Ничего не рисуем приблизительно.';
                mapEmpty.style.display = 'flex';
                return;
            }
            map.style.display = 'block';
            mapEmpty.style.display = 'none';
            map.setAttribute('preserveAspectRatio', 'xMidYMid meet');
            var image = svgElement('image', {href: size.url, x: 0, y: 0, width: size.width,
                height: size.height, preserveAspectRatio: 'none'});
            image.addEventListener('error', function () {
                status.textContent = 'Не удалось загрузить изображение 3D-генплана. Проверьте наличие файла на сервере.';
            });
            map.appendChild(image);

            if (state.selected && state.selected.genplan) {
                var gp = state.selected.genplan;
                var unit = Math.max(size.width, size.height) / 100;
                (gp.sides || []).forEach(function (side) {
                    // Precisely the same prepared overlay as resources/views/index2024/apartments/partials/windows_view.blade.php.
                    // Mismatching current calculated directions are highlighted as errors in the details, not concealed.
                    var fanPoints = points(side.fan);
                    if (!fanPoints) { return; }
                    var shown = !!side.seen;
                    map.appendChild(svgElement('polygon', {
                        points: fanPoints, fill: shown ? '#7d9a4e' : 'none',
                        'fill-opacity': shown ? '0.38' : '0',
                        stroke: shown ? '#5f7a36' : '#6f8c44',
                        'stroke-width': (0.35 * unit).toFixed(2),
                        'stroke-dasharray': shown ? 'none' : (1.4 * unit).toFixed(1) + ' ' + (0.9 * unit).toFixed(1),
                        'stroke-linejoin': 'round'
                    }));
                });
                var ringPoints = points(gp.ring);
                if (ringPoints) {
                    map.appendChild(svgElement('polygon', {
                        points: ringPoints, fill: '#6e8c46',
                        'fill-opacity': gp.seen ? '0.85' : '0.3', stroke: '#fff',
                        'stroke-width': (0.4 * unit).toFixed(2),
                        'stroke-dasharray': gp.seen ? 'none' : (1.4 * unit).toFixed(1) + ' ' + (0.9 * unit).toFixed(1),
                        'stroke-linejoin': 'round'
                    }));
                }
                (gp.wins || []).forEach(function (win) {
                    if (!Array.isArray(win) || win.length < 3 || !Number.isFinite(Number(win[0])) || !Number.isFinite(Number(win[1]))) { return; }
                    map.appendChild(svgElement('circle', {
                        cx: Number(win[0]), cy: Number(win[1]), r: (0.6 * unit).toFixed(2),
                        fill: win[2] ? '#6e8c46' : '#fff',
                        'fill-opacity': win[2] ? '1' : '0.7', stroke: '#fff',
                        'stroke-width': (0.25 * unit).toFixed(2)
                    }));
                });
            }
            applyStaticFrame();
        }

        function selectApartment(apartment) {
            state.selected = apartment;
            root.querySelectorAll('.wv2-flat').forEach(function (el) {
                el.classList.toggle('wv2-flat--selected', Number(el.dataset.apartmentId) === apartment.id);
            });
            detail.replaceChildren();
            detail.appendChild(textBox('strong', 'wv2-detail-title', 'Квартира ' + (apartment.number || apartment.title)));
            detail.appendChild(textBox('div', '', 'Подъезд ' + (apartment.entrance == null ? '—' : apartment.entrance) +
                ' · этаж ' + apartment.floorNumber));
            detail.appendChild(textBox('div', '', 'По текущему алгоритму «Окна»: ' + apartment.windowsCount +
                ' окон; стороны: ' + (apartment.sides.length ? apartment.sides.map(function (s) {
                    return SIDE_LABELS[s] || s;
                }).join(' + ') : 'нет данных')));
            detail.appendChild(textBox('div', '', 'В подготовленной 3D-геометрии: ' + apartment.genplanWindowCount +
                ' окон, видны с этого ракурса: ' + apartment.visibleGenplanWindows));
            if (apartment.genplanStatus === 'hidden') {
                detail.appendChild(textBox('div', 'wv2-hidden-note',
                    'Серый статус: окна в 3D-данных есть, но они не видны с текущего ракурса генплана. На публичном генплане контур и сектор обзора отображаются пунктиром.'));
            }
            detail.appendChild(textBox('div', apartment.wouldShowOnSite ? 'wv2-good' : 'wv2-issues-title',
                apartment.wouldShowOnSite
                    ? 'Блок «Вид из окон» сейчас доступен на публичной странице квартиры.'
                    : 'Публичный блок сейчас недоступен (или квартира отключена); ниже — предпросмотр имеющихся 3D-данных.'));
            if (apartment.genplanStatus === 'mismatch') {
                var snapshotSides = (apartment.genplan && apartment.genplan.sides || []).map(function (x) {
                    return SIDE_CODES[Number(x.key)];
                }).filter(Boolean);
                detail.appendChild(textBox('div', 'wv2-issues-title',
                    'Расхождение с файлом генплана: сейчас в БД — ' +
                    (apartment.sides.length ? apartment.sides.map(function (x) { return SIDE_LABELS[x] || x; }).join(', ') : 'нет') +
                    '; в JSON — ' + (snapshotSides.length ? snapshotSides.map(function (x) { return SIDE_LABELS[x] || x; }).join(', ') : 'нет') + '.'));
                detail.appendChild(textBox('div', 'wv2-muted-note',
                    'Это сравнение текущих окон со статическим JSON Claude. Не означает, что ваша разметка неправильна. Если окна менялись после генерации JSON — пересоберите файл дома и обновите диагностику.'));
            }
            if (apartment.issues.length) {
                var list = document.createElement('ul');
                list.className = 'wv2-issues';
                apartment.issues.forEach(function (issue) { list.appendChild(textBox('li', '', issue)); });
                detail.appendChild(list);
            } else if (apartment.status === 'ok') {
                detail.appendChild(textBox('div', 'wv2-good', 'Направления совпали и окна видны с текущего ракурса. Точное положение каждой 3D-точки отдельно не подтверждено.'));
            }
            (apartment.notes || []).forEach(function (note) {
                if (apartment.genplanStatus !== 'hidden' || note.indexOf('3D-точки') < 0) {
                    detail.appendChild(textBox('div', 'wv2-muted-note', note));
                }
            });
            var link = document.createElement('a');
            link.href = fromV2(apartment.floorUrl);
            link.target = '_blank';
            link.rel = 'noopener';
            link.textContent = 'Проверить этаж в существующем редакторе';
            detail.appendChild(link);
            drawMap();
        }

        function renderProblemList() {
            if (!problems || !state.data) { return; }
            problems.replaceChildren();
            var problematic = state.data.apartments.filter(function (a) {
                return a.status === 'error' || a.status === 'warning';
            });
            if (!problematic.length) {
                problems.appendChild(textBox('div', 'wv2-problems-empty', 'Ошибок и несовпадений не обнаружено. Серые квартиры — отдельная категория: окна не видны с этого ракурса.'));
                return;
            }
            problems.appendChild(textBox('strong', 'wv2-problems-title',
                'Квартиры с ошибками или несовпадениями (' + problematic.length + '):'));
            var list = textBox('div', 'wv2-problems-list', '');
            problematic.forEach(function (a) {
                var btn = textBox('button', 'wv2-problem-chip wv2-problem-chip--' + a.status,
                    '№' + (a.number || a.title) + ' · под. ' + a.entrance + ', эт. ' + a.floorNumber);
                btn.type = 'button';
                btn.title = a.issues.join('; ');
                btn.addEventListener('click', function () {
                    filter.value = 'all';
                    drawHouse();
                    selectApartment(a);
                    var tile = houses.querySelector('[data-apartment-id="' + a.id + '"]');
                    if (tile) { tile.scrollIntoView({block: 'nearest', inline: 'nearest'}); }
                });
                list.appendChild(btn);
            });
            problems.appendChild(list);
        }

        function drawHouse() {
            houses.replaceChildren();
            if (!state.data) { return; }
            var selectedFilter = filter.value;
            var flats = state.data.apartments.filter(function (a) {
                if (selectedFilter === 'unmapped') { return a.genplanStatus === 'missing'; }
                if (selectedFilter === 'mismatch') { return a.genplanStatus === 'mismatch'; }
                if (selectedFilter === 'without-windows') { return a.windowStatus === 'error'; }
                if (selectedFilter === 'hidden') { return a.genplanStatus === 'hidden'; }
                return selectedFilter === 'all' || a.status === selectedFilter;
            });
            var entrances = new Map();
            flats.forEach(function (a) {
                var entr = a.entrance === null ? 'Без подъезда' : String(a.entrance);
                if (!entrances.has(entr)) { entrances.set(entr, new Map()); }
                var floors = entrances.get(entr);
                if (!floors.has(a.floorNumber)) { floors.set(a.floorNumber, []); }
                floors.get(a.floorNumber).push(a);
            });
            Array.from(entrances.keys()).sort(function (a, b) { return Number(a) - Number(b); }).forEach(function (entr) {
                var col = textBox('div', 'wv2-entrance', '');
                col.appendChild(textBox('h5', '', 'Подъезд ' + entr));
                var floors = entrances.get(entr);
                Array.from(floors.keys()).sort(function (a, b) { return b - a; }).forEach(function (floorNum) {
                    var row = textBox('div', 'wv2-floor', '');
                    var floorFlats = floors.get(floorNum);
                    var floorLabel = textBox('a', 'wv2-floor-label', String(floorNum));
                    floorLabel.href = fromV2(floorFlats[0].floorUrl);
                    floorLabel.target = '_blank';
                    floorLabel.rel = 'noopener';
                    floorLabel.title = 'Проверить этаж ' + floorNum + ' в редакторе окон';
                    row.appendChild(floorLabel);
                    var cells = textBox('div', 'wv2-floor-cells', '');
                    floors.get(floorNum).sort(function (a, b) {
                        return Number(a.number) - Number(b.number);
                    }).forEach(function (a) {
                        var btn = textBox('button', 'wv2-flat wv2-flat--' + a.status, a.number || a.title);
                        btn.type = 'button';
                        btn.title = a.title + (a.issues.length ? ' — ' + a.issues.join('; ') : ' — готово');
                        btn.dataset.apartmentId = String(a.id);
                        btn.setAttribute('aria-label', btn.title);
                        btn.addEventListener('mouseenter', function () { selectApartment(a); });
                        btn.addEventListener('focus', function () { selectApartment(a); });
                        btn.addEventListener('click', function () { selectApartment(a); });
                        cells.appendChild(btn);
                    });
                    row.appendChild(cells);
                    col.appendChild(row);
                });
                houses.appendChild(col);
            });
            if (!flats.length) {
                houses.appendChild(textBox('div', 'text-muted', 'Нет квартир с выбранным статусом.'));
            }
        }

        function showData(data) {
            state.data = data;
            updateStats();
            setPublicControls(Boolean(data.publicEnabled));
            visStatus.textContent = 'Текущее состояние: ' + (data.publicEnabled ? 'Да — опубликовано' : 'Нет — не опубликовано') + '.';
            status.textContent = data.genplan
                ? 'Данные прочитаны. Наведите курсор на квартиру слева.'
                : 'Данные квартир прочитаны. Подготовленный 3D-генплан для этого дома не найден.';
            drawMap();
            drawHouse();
            renderProblemList();
            renderTemplateGroups();
            decorateFloorTable();
            toggleFloorTable();
        }

        function loadIfVisible() {
            if (pane && !pane.classList.contains('active')) { return; }
            if (state.loading || state.loaded) { return; }
            state.loading = true;
            status.textContent = 'Загрузка результатов актуального алгоритма…';
            fetch(root.dataset.previewUrl, {
                method: 'GET', credentials: 'same-origin', headers: {'Accept': 'application/json'}
            }).then(function (response) {
                if (!response.ok) { throw new Error('HTTP ' + response.status); }
                return response.json();
            }).then(function (data) {
                if (!data || !data.ok || !Array.isArray(data.apartments)) {
                    throw new Error('Некорректный ответ сервера');
                }
                state.loaded = true;
                showData(data);
            }).catch(function (err) {
                status.textContent = 'Диагностика не загрузилась: ' + err.message + '. Старые вкладки не затронуты.';
            }).finally(function () { state.loading = false; });
        }

        // The legacy buttons replace tbody after computing. Keep the diagnostic column
        // in sync without touching their POST handlers or the source table renderer.
        if (floorTable && floorTable.tBodies.length) {
            new MutationObserver(function () {
                if (pane && pane.classList.contains('active') && state.data) { decorateFloorTable(); }
            }).observe(floorTable.tBodies[0], {childList: true});
        }
        if (editor) {
            var computeStatus = editor.querySelector('[data-wh-compute-msg]');
            var northStatus = editor.querySelector('[data-wh-settings-msg]');
            [computeStatus, northStatus].filter(Boolean).forEach(function (message) {
                new MutationObserver(function () {
                    var value = (message.textContent || '').trim();
                    if (value.indexOf('Готово:') === 0 || value.indexOf('Сохранено.') === 0) {
                        state.loaded = false;
                        loadIfVisible();
                    }
                }).observe(message, {childList: true});
            });
        }
        window.addEventListener('focus', function () {
            if (pane && pane.classList.contains('active') && !state.loading) {
                state.loaded = false;
                loadIfVisible();
            }
        });
        filter.addEventListener('change', drawHouse);
        root.querySelector('[data-wv2-refresh]').addEventListener('click', function () {
            state.loaded = false;
            state.selected = null;
            detail.textContent = 'Данные будут повторно прочитаны из текущего расчёта.';
            loadIfVisible();
        });
        if (pane) {
            new MutationObserver(function () {
                moveExistingEditor();
                loadIfVisible();
            }).observe(pane, {attributes: true, attributeFilter: ['class']});
        }
        moveExistingEditor();
        loadIfVisible();
    }

    function scan() { document.querySelectorAll('[data-windows-v2-preview]').forEach(init); }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', scan); }
    else { scan(); }
    document.addEventListener('pjax:end', scan);
    document.addEventListener('pjax:complete', scan);
    if (window.jQuery) { window.jQuery(document).on('pjax:complete.windowsV2', scan); }
})();
