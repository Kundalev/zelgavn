/* W-13: the house's «Окна» tab (north, side labels, reading the floors) and the floor review screen. */
(function () {
    'use strict';

    var SVGNS = 'http://www.w3.org/2000/svg';
    var SIDE_COLOR = {N: '#2f6fd6', NE: '#1aa3a3', E: '#7cb342', SE: '#f2a516', S: '#e5532d', SW: '#d0418f', W: '#8e44ad', NW: '#3d4f9e'};
    var SIDE_RU = {N: 'север', NE: 'северо-восток', E: 'восток', SE: 'юго-восток', S: 'юг', SW: 'юго-запад', W: 'запад', NW: 'северо-запад'};
    var STATES = {none: ['не посчитан', 'secondary'], auto: ['найдено автоматически', 'info'], edited: ['есть правки', 'warning'],
        reviewed: ['проверено', 'success'], stale: ['план сменился, пересчитать', 'danger'], error: ['ошибка', 'danger']};

    function csrf() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }

    function send(method, url, body) {
        return fetch(url, {
            method: method,
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest'},
            credentials: 'same-origin',
            body: body ? JSON.stringify(body) : undefined
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (data) {
                if (!r.ok) {
                    var msg = (data && (data.message || (data.errors && Object.values(data.errors)[0]))) || ('Ошибка ' + r.status);
                    throw new Error(msg);
                }
                return data;
            });
        });
    }

    function el(tag, attrs, parent) {
        var e = document.createElementNS(SVGNS, tag);
        Object.keys(attrs || {}).forEach(function (k) { e.setAttribute(k, attrs[k]); });
        if (parent) parent.appendChild(e);
        return e;
    }

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c];
        });
    }

    // --- the house's tab ---

    function initHouse(root) {
        if (root.__windows) return;
        root.__windows = true;
        var north = root.querySelector('[data-wh-north]');
        var rose = root.querySelector('[data-wh-rose]');
        var msg = root.querySelector('[data-wh-settings-msg]');
        var cmsg = root.querySelector('[data-wh-compute-msg]');
        var floorUrl = root.getAttribute('data-floor-url');

        function turn() {
            var v = parseFloat(north.value);
            rose.setAttribute('transform', 'rotate(' + (isFinite(v) ? v : 0) + ')');
        }
        north.addEventListener('input', turn);

        root.querySelector('[data-wh-save]').addEventListener('click', function () {
            var labels = {};
            root.querySelectorAll('[data-wh-label]').forEach(function (i) {
                var e = i.getAttribute('data-entrance');
                labels[e] = labels[e] || {};
                labels[e][i.getAttribute('data-side')] = i.value;
            });
            msg.textContent = 'Сохраняю…';
            send('POST', root.getAttribute('data-settings-url'), {north: north.value === '' ? null : north.value, labels: labels})
                .then(function () { msg.textContent = 'Сохранено. Стороны света на сайте пересчитаются сами.'; })
                .catch(function (e) { msg.textContent = 'Не сохранилось: ' + e.message; });
        });

        root.querySelectorAll('[data-wh-compute]').forEach(function (b) {
            b.addEventListener('click', function () {
                var force = b.getAttribute('data-force') === '1';
                if (force && !confirm('Найти окна заново на всех этажах дома? Все правки и отметки «проверено» в этом доме пропадут.')) return;
                cmsg.textContent = 'Ищу окна на планах этажей… (до минуты)';
                root.querySelectorAll('[data-wh-compute]').forEach(function (x) { x.disabled = true; });
                send('POST', root.getAttribute('data-compute-url'), {force: force})
                    .then(function (r) {
                        var s = r.stats;
                        cmsg.textContent = 'Готово: этажей ' + s.floors + ', планов ' + s.plans + ', прочитано квартир ' + s.read + ', окон ' + s.windows +
                            (s.errors.length ? '; ошибки: ' + s.errors.join('; ') : '');
                        var tb = root.querySelector('[data-wh-floors] tbody');
                        tb.innerHTML = r.floors.map(function (f) {
                            var st = STATES[f.state] || [f.state, 'secondary'];
                            return '<tr><td>' + esc(f.entrance) + '</td><td>' + esc(f.title) + '</td><td>' + (f.plan ? f.windows : '') + '</td>' +
                                '<td><span class="badge badge-' + st[1] + '" title="' + esc(f.error || '') + '">' + esc(st[0]) + '</span></td>' +
                                '<td><a href="' + floorUrl + '/' + f.id + '" target="_blank" rel="noopener">Проверить</a></td></tr>';
                        }).join('');
                    })
                    .catch(function (e) { cmsg.textContent = 'Не получилось: ' + e.message; })
                    .then(function () { root.querySelectorAll('[data-wh-compute]').forEach(function (x) { x.disabled = false; }); });
            });
        });
    }

    // --- the floor review screen ---

    function initReview(root) {
        if (root.__windows) return;
        root.__windows = true;
        var base = root.getAttribute('data-base-url');
        var data = JSON.parse(root.querySelector('[data-wr-payload]').textContent);
        var canvas = root.querySelector('[data-wr-canvas]');
        var menu = root.querySelector('[data-wr-menu]');
        var status = root.querySelector('[data-wr-status]');
        var reviewed = root.querySelector('[data-wr-reviewed]');
        var widthSel = root.querySelector('[data-wr-width]');
        var svg = null;
        var current = null; // the window the menu is for
        var busy = false;
        // Explicit human confirmation. Manual window edits only save their geometry;
        // they never set reviewed=true. The existing reviewed endpoint does that.
        var confirmBtn = root.querySelector('[data-wr-save-review]');
        var unreviewBtn = root.querySelector('[data-wr-unreview]');
        var reviewBadge = root.querySelector('[data-wr-review-badge]');
        var syncBtn = root.querySelector('[data-wr-sync]');
        var replaceAuto = root.querySelector('[data-wr-replace-auto]');
        var syncCount = root.querySelector('[data-wr-sync-count]');
        var targetBoxes = Array.prototype.slice.call(root.querySelectorAll('[data-wr-target-id]'));
        function editUrl(path) { return path + (confirmBtn ? (path.indexOf('?') >= 0 ? '&' : '?') + 'from=windows-v2' : ''); }

        // UI-only zoom. SVG viewBox and backend window coordinates stay unchanged.
        var zoom = 1;
        var zoomIn = root.querySelector('[data-wr-zoom-in]');
        var zoomOut = root.querySelector('[data-wr-zoom-out]');
        var zoomFit = root.querySelector('[data-wr-zoom-fit]');
        var zoomValue = root.querySelector('[data-wr-zoom-value]');

        function clamp(value, low, high) {
            return Math.max(low, Math.min(high, value));
        }

        function viewportCenter() {
            if (!svg || !svg.getBoundingClientRect().width) return {x: 0.5, y: 0.5};
            var box = svg.getBoundingClientRect();
            var frame = canvas.getBoundingClientRect();
            return {
                x: clamp((frame.left + canvas.clientWidth / 2 - box.left) / box.width, 0, 1),
                y: clamp((frame.top + canvas.clientHeight / 2 - box.top) / box.height, 0, 1)
            };
        }

        function applyZoom(center) {
            // Older "Окна" edit view must retain its original full-width rendering.
            if (!zoomFit || !svg || !data.width || !data.height) return;
            // Fit both dimensions into the remaining physical browser viewport.
            var canvasTop = canvas.getBoundingClientRect().top;
            var freeHeight = Math.max(220, Math.min(770, window.innerHeight - canvasTop - 24));
            canvas.style.height = Math.round(freeHeight) + 'px';
            var fit = Math.min(Math.max(150, canvas.clientWidth - 12) / data.width,
                Math.max(190, canvas.clientHeight - 10) / data.height);
            var width = Math.max(1, Math.round(data.width * fit * zoom));
            var height = Math.max(1, Math.round(data.height * fit * zoom));
            svg.style.width = width + 'px';
            svg.style.height = height + 'px';
            var c = center || {x: 0.5, y: 0.5};
            canvas.scrollLeft = Math.max(0, svg.offsetLeft + c.x * width - canvas.clientWidth / 2);
            canvas.scrollTop = Math.max(0, svg.offsetTop + c.y * height - canvas.clientHeight / 2);
            if (zoomValue) zoomValue.textContent = Math.round(zoom * 100) + '%';
            if (zoomOut) zoomOut.disabled = zoom <= 1.001;
            if (zoomIn) zoomIn.disabled = zoom >= 5.999;
        }

        if (zoomIn) zoomIn.addEventListener('click', function () {
            var center = viewportCenter();
            zoom = Math.min(6, zoom * 1.35);
            applyZoom(center);
        });
        if (zoomOut) zoomOut.addEventListener('click', function () {
            var center = viewportCenter();
            zoom = Math.max(1, zoom / 1.35);
            applyZoom(center);
        });
        if (zoomFit) zoomFit.addEventListener('click', function () {
            zoom = 1;
            applyZoom({x: 0.5, y: 0.5});
        });
        window.addEventListener('resize', function () {
            if (zoomFit && root.isConnected && svg) applyZoom(viewportCenter());
        });

        function selectedTargets() {
            return targetBoxes.filter(function (b) { return b.checked && !b.disabled; });
        }
        function updateSyncControls() {
            if (!syncBtn) return;
            var sourceReviewed = !!(data.plan && data.plan.status === 'reviewed');
            targetBoxes.forEach(function (b) {
                var mode = b.getAttribute('data-wr-mode');
                var allowed = mode === 'same' || (mode === 'auto_replace' && !!(replaceAuto && replaceAuto.checked));
                b.disabled = busy || !allowed;
                if (!allowed) b.checked = false;
            });
            var chosen = selectedTargets();
            syncBtn.disabled = busy || !sourceReviewed || chosen.length === 0;
            if (syncCount) syncCount.textContent = chosen.length + ' этаж(ей) выбрано. ' +
                (sourceReviewed ? 'Будут затронуты только они.' : 'Сначала сохраните проверку текущего этажа.');
        }
        function updateReviewControls() {
            if (!confirmBtn) return; // Legacy tab keeps the original checkbox.
            var hasPlan = !!data.plan;
            var isReviewed = hasPlan && data.plan.status === 'reviewed';
            var editable = hasPlan && !data.stale && !data.error;
            confirmBtn.disabled = busy || !editable || (isReviewed && !root.querySelector('[data-wr-layout-group]'));
            confirmBtn.textContent = root.querySelector('[data-wr-layout-group]') ? 'Подтвердить шаблон для всей группы' : (isReviewed ? '✓ Проверка сохранена' : 'Сохранить проверку');
            if (reviewBadge) {
                reviewBadge.className = 'badge badge-' + (isReviewed ? 'success' : 'warning');
                reviewBadge.textContent = isReviewed ? '✓ Проверено' : 'Не проверено';
                reviewBadge.title = isReviewed ? 'Подтверждено ' + (data.plan.reviewedAt || '') : 'Ручные правки сохраняются отдельно от подтверждения';
            }
            if (unreviewBtn) {
                unreviewBtn.style.display = isReviewed ? '' : 'none';
                unreviewBtn.disabled = busy || !editable;
            }
            updateSyncControls();
        }

        if (replaceAuto) replaceAuto.addEventListener('change', updateSyncControls);
        targetBoxes.forEach(function (b) { b.addEventListener('change', updateSyncControls); });
        if (confirmBtn) confirmBtn.addEventListener('click', function () {
            if (busy || !data.plan || data.stale || data.error) return;
            var groupBox = root.querySelector('[data-wr-layout-group]');
            if (groupBox) {
                var fingerprint = groupBox.getAttribute('data-wr-fingerprint');
                if (!fingerprint || !data.plan.hash) {
                    status.textContent = 'Не удалось получить отпечаток шаблона. Обновите страницу.';
                    return;
                }
                var floorText = groupBox.querySelector('strong');
                var label = floorText ? floorText.textContent.trim() : 'все этажи группы';
                if (!window.confirm('Вы проверили все окна этого шаблона?\n\n' + label +
                    '\n\nЕго разметка будет сохранена для ВСЕХ этажей с одинаковыми SVG-контурами, ' +
                    'включая замену отличающихся ручных и автоматических окон. ' +
                    'Перед изменением будет создана резервная копия.\n\nПодтвердить?')) return;
                act('POST', base + '/reviewed?from=windows-v2', {
                    reviewed: true, template_group: true,
                    expected_fingerprint: fingerprint, expected_plan_hash: data.plan.hash
                }).then(function (response) {
                    if (response && response.layoutSync) window.location.reload();
                });
                return;
            }
            if (data.plan.status === 'reviewed') return;
            if (!window.confirm('Сохранить проверку этого плана?')) return;
            act('POST', base + '/reviewed', {reviewed: true});
        });
        if (unreviewBtn) unreviewBtn.addEventListener('click', function () {
            if (busy || !data.plan || data.plan.status !== 'reviewed') return;
            if (!window.confirm('Снять «Проверено»? Если другие этажи были подтверждены одной синхронизацией, их общая отметка также снимется. Окна останутся без изменений.')) return;
            act('POST', base + '/reviewed?from=windows-v2', {reviewed: false});
        });

        function act(method, url, body) {
            if (busy) return Promise.resolve();
            busy = true;
            updateReviewControls();
            status.textContent = 'Сохраняю…';
            return send(method, url, body).then(function (r) {
                data = r.review || r;
                draw();
                status.textContent = r.layoutSync ?
                    (r.layoutSync.revoked ? 'Подтверждение снято с ' + r.layoutSync.revoked + ' связанных планов.' :
                    'Успешно: синхронизировано ' + r.layoutSync.reviewed + ' выбранных этажей; перенесено окон: ' + r.layoutSync.copied + '.') :
                    'Сохранено. ' + status.textContent;
                return r;
            }).catch(function (e) {
                status.textContent = 'Не получилось: ' + e.message;
                return null;
            }).then(function (r) { busy = false; updateReviewControls(); return r; });
        }

        function scale() {
            return (data.plan && data.plan.scale) || 0.025;
        }

        function draw() {
            var center = svg ? viewportCenter() : {x: 0.5, y: 0.5};
            menu.style.display = 'none';
            if (svg) svg.remove();
            svg = el('svg', {viewBox: '0 0 ' + data.width + ' ' + data.height});
            canvas.insertBefore(svg, menu);
            applyZoom(center);
            if (data.image) el('image', {href: data.image, x: 0, y: 0, width: data.width, height: data.height, preserveAspectRatio: 'none'}, svg);
            var arrow = Math.min(120, Math.max(45, 1.8 / scale()));
            var gFlats = el('g', {}, svg);
            var gWin = el('g', {}, svg);
            data.flats.forEach(function (f) {
                el('polygon', {points: f.poly.map(function (q) { return q[0] + ',' + q[1]; }).join(' '),
                    fill: f.read ? 'rgba(142,156,116,0.12)' : 'rgba(200,60,60,0.12)', stroke: '#6b7a52', 'stroke-width': 2}, gFlats);
                f.windows.forEach(function (w) {
                    var color = w.side ? SIDE_COLOR[w.side] : '#555';
                    var mx = (w.a[0] + w.b[0]) / 2, my = (w.a[1] + w.b[1]) / 2;
                    var ex = mx + w.n[0] * arrow, ey = my + w.n[1] * arrow;
                    var g = el('g', {'class': 'wr-win'}, gWin);
                    el('line', {'class': 'wr-seg', x1: w.a[0], y1: w.a[1], x2: w.b[0], y2: w.b[1], stroke: color, 'stroke-width': 8, 'stroke-linecap': 'round'}, g);
                    el('line', {x1: mx, y1: my, x2: ex, y2: ey, stroke: color, 'stroke-width': 4}, g);
                    var px = -w.n[1], py = w.n[0];
                    el('polygon', {points: [ex + w.n[0] * 16, ey + w.n[1] * 16, ex + px * 9, ey + py * 9, ex - px * 9, ey - py * 9].join(','), fill: color}, g);
                    var t = el('text', {x: ex + w.n[0] * 22, y: ey + w.n[1] * 22 + 7, 'font-size': 20, 'font-weight': 700, fill: color, stroke: '#fff', 'stroke-width': 4,
                        'paint-order': 'stroke', 'text-anchor': w.n[0] > 0.35 ? 'start' : (w.n[0] < -0.35 ? 'end' : 'middle')}, g);
                    t.textContent = w.side ? w.side.replace('N', 'С').replace('S', 'Ю').replace('E', 'В').replace('W', 'З') : '?';
                    // a wide invisible target
                    el('line', {x1: w.a[0], y1: w.a[1], x2: ex, y2: ey, stroke: 'transparent', 'stroke-width': 26}, g);
                    g.addEventListener('click', function (ev) {
                        ev.stopPropagation();
                        openMenu(ev, w, f);
                    });
                });
            });
            svg.addEventListener('click', onCanvasClick);
            reviewed.checked = !!(data.plan && data.plan.status === 'reviewed');
            reviewed.disabled = !data.plan;
            updateReviewControls();
            var parts = [];
            if (!data.plan) parts.push('Этаж ещё не посчитан: нажмите «Найти окна».');
            if (data.error) parts.push('Ошибка: ' + data.error);
            if (data.stale) parts.push('Картинка плана сменилась после расчёта - нажмите «Найти окна».');
            if (data.north == null) parts.push('Север дома не задан (вкладка «Окна» дома): стороны света не считаются.');
            if (data.plan) {
                parts.push('План ' + data.plan.hash.slice(0, 8) + ': ' + ({auto: 'найдено автоматически', edited: 'есть правки', reviewed: 'проверено ' + (data.plan.reviewedAt || '')}[data.plan.status] || data.plan.status) +
                    (data.plan.floors > 1 ? '; эта картинка у ' + data.plan.floors + ' этажей - правка действует на все' : '') +
                    '; масштаб ' + (data.plan.scale ? (1 / data.plan.scale).toFixed(1) + ' px на метр' : '?'));
            }
            status.textContent = parts.join(' ');
            root.querySelector('[data-wr-legend]').innerHTML = Object.keys(SIDE_COLOR).map(function (k) {
                return '<span><i style="background:' + SIDE_COLOR[k] + '"></i>' + SIDE_RU[k] + '</span>';
            }).join('');
            root.querySelector('[data-wr-flats]').innerHTML = '<table class="table table-sm"><thead><tr><th>Квартира</th><th>м²</th><th>Окна</th></tr></thead><tbody>' +
                data.flats.map(function (f) {
                    return '<tr><td>' + esc(f.title) + '</td><td>' + esc(f.area) + '</td><td>' +
                        (f.read ? (f.windows.length ? f.windows.map(function (w) { return esc(w.text || '?'); }).join(', ') : 'окон не найдено') : 'не посчитана') + '</td></tr>';
                }).join('') + '</tbody></table>';
        }

        function toLocal(ev) {
            var p = svg.createSVGPoint();
            p.x = ev.clientX;
            p.y = ev.clientY;
            return p.matrixTransform(svg.getScreenCTM().inverse());
        }

        function openMenu(ev, w, f) {
            current = w;
            var r = canvas.getBoundingClientRect();
            // Account for canvas scrolling when the user zooms in.
            menu.style.left = Math.max(canvas.scrollLeft + 4,
                Math.min(ev.clientX - r.left + canvas.scrollLeft + 8, canvas.scrollLeft + canvas.clientWidth - 260)) + 'px';
            menu.style.top = Math.max(canvas.scrollTop + 4,
                Math.min(ev.clientY - r.top + canvas.scrollTop + 8, canvas.scrollTop + canvas.clientHeight - 95)) + 'px';
            menu.querySelector('[data-wr-menu-title]').textContent = f.title + ': ' + (w.text || 'сторона не задана') + (w.source === 'manual' ? ' (поправлено руками)' : '');
            menu.style.display = 'block';
        }

        // a click on an apartment's wall adds a window of the chosen width there
        function onCanvasClick(ev) {
            if (menu.style.display === 'block') {
                menu.style.display = 'none';
                return;
            }
            if (!data.plan) return;
            var p = toLocal(ev);
            var best = null;
            data.flats.forEach(function (f) {
                var n = f.poly.length;
                for (var i = 0; i < n; i++) {
                    var a = f.poly[i], b = f.poly[(i + 1) % n];
                    var dx = b[0] - a[0], dy = b[1] - a[1], L = Math.hypot(dx, dy);
                    if (L < 1) continue;
                    var t = ((p.x - a[0]) * dx + (p.y - a[1]) * dy) / (L * L);
                    if (t < 0 || t > 1) continue;
                    var d = Math.abs((p.x - a[0]) * dy - (p.y - a[1]) * dx) / L;
                    if (d < 14 && (!best || d < best.d)) best = {d: d, f: f, a: a, dx: dx / L, dy: dy / L, L: L, t: t * L};
                }
            });
            if (!best) {
                status.textContent = 'Щёлкните ближе к стене квартиры, чтобы добавить окно.';
                return;
            }
            var half = Math.min(parseFloat(widthSel.value) / scale() / 2, best.L / 2);
            var c = Math.max(half, Math.min(best.L - half, best.t));
            var a = [best.a[0] + best.dx * (c - half), best.a[1] + best.dy * (c - half)];
            var b = [best.a[0] + best.dx * (c + half), best.a[1] + best.dy * (c + half)];
            act('POST', editUrl(base + '/windows'), {apartment_id: best.f.id, a: a, b: b});
        }

        menu.querySelector('[data-wr-flip]').addEventListener('click', function () {
            if (current) act('POST', editUrl(base + '/windows/' + current.id + '/flip'));
        });
        menu.querySelector('[data-wr-remove]').addEventListener('click', function () {
            if (current) act('DELETE', editUrl(base + '/windows/' + current.id));
        });
        menu.querySelector('[data-wr-close]').addEventListener('click', function () {
            menu.style.display = 'none';
        });
        reviewed.addEventListener('change', function () {
            act('POST', base + '/reviewed', {reviewed: reviewed.checked});
        });
        root.querySelectorAll('[data-wr-compute]').forEach(function (b) {
            b.addEventListener('click', function () {
                var force = b.getAttribute('data-force') === '1';
                if (force && !confirm('Найти окна этого плана заново? Правки этого плана пропадут на всех этажах с ним.')) return;
                status.textContent = 'Ищу окна…';
                act('POST', base + '/compute', {force: force});
            });
        });
        draw();
    }

    function initAll() {
        document.querySelectorAll('[data-windows-house]').forEach(initHouse);
        document.querySelectorAll('[data-windows-review]').forEach(initReview);
    }

    document.addEventListener('DOMContentLoaded', initAll);
    document.addEventListener('pjax:complete', initAll);
    if (window.jQuery) window.jQuery(document).on('pjax:complete.windows', initAll);
    if (document.readyState !== 'loading') initAll();
}());
