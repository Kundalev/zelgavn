/* "Простой подбор" (Easy Finder) on /realty-search.
   Loaded only when config('easy_finder.enabled') is true; without the modal markup it does nothing.
   Steps 1, 2, 4, 5 become ordinary search parameters (rooms[], quarters[], price_m_min/max in USD, min/max_square),
   step 3 becomes finishing=with|without (the flat's «Отделка»), step 6 move=soon|this_year|no_rush, and the browser
   opens the usual /realty-search results. Step 7 stays in the browser only.
   Counter (10.11.2026): while the modal is open, /realty-search?ef_count=1&<the same parameters> says how many flats
   match (total) and how many each option would leave (facets); options that would leave none are greyed out with the
   site's own .is-disabled, the counter line uses the modal's existing .ef-progress__label. Any failure: no counter,
   every option enabled - the questionnaire works as without it.
   R3.1 (10.11.2026): the counter counts only the answers so far - steps 1..current (after «Назад» the
   later answers stay in the form and still go into the result URL, they only do not narrow the count); the facets of an answer for steps 1..N
   already hold the right counts for step N+1, so the options are right before the next answer arrives; the trigger
   prefetches the first step's answer on hover / focus / touch, and the last answers are kept in memory, so opening
   the modal and stepping back and forth shows the counts at once (no "everything enabled, then greyed out" flash).
   Every opening starts clean (owner, 10.11.2026): step 1, nothing checked, full price / area bounds, BYN; answers
   live only in the open form, nothing is kept across openings (the old sessionStorage key is removed on load). */
(function () {
    'use strict';

    var OLD_STORE_KEY = 'easyFinder.v1'; // answers saved by R1-R3; no longer kept, removed on load
    var STEPS = 7;
    var COUNT_DEBOUNCE = 250;   // ms, sliders and typed numbers
    var COUNT_TIMEOUT = 5000;   // ms, slower than this = treated as a failure (fail open)
    var NO_FLATS_NOTE = 'нет квартир';
    var COUNT_CACHE = 10;       // answers kept in memory (by query string)
    var COUNT_FRESH = 3000;     // ms, a kept answer younger than this is not asked for again

    /* ---------- pure helpers (also loaded by the node test, easy-finder-counter.test.cjs) ---------- */
    function flatsWord(n) {
        n = Math.abs(Math.floor(Number(n) || 0));
        var tens = n % 100;
        var ones = n % 10;
        if (tens >= 11 && tens <= 14) return 'квартир';
        if (ones === 1) return 'квартира';
        if (ones >= 2 && ones <= 4) return 'квартиры';
        return 'квартир';
    }
    function counterText(total) {
        if (total === 0) return 'К сожалению, в данный момент таких квартир нет. Попробуйте изменить условия поиска.';
        return matchVerb(total) + ' ' + String(total).replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' ' + flatsWord(total);
    }
    // the verb agrees with the number: «Подходит 1 / 21 / 101 квартира», «Подходят 2 / 5 / 11 / 14 квартир(ы)»
    function matchVerb(n) {
        n = Math.abs(Math.floor(Number(n) || 0));
        return n % 10 === 1 && n % 100 !== 11 ? 'Подходит' : 'Подходят';
    }
    // the query of the result URL (upTo = 7, also the step 7 counter) or of the counter at step upTo: only the
    // answers of steps 1..upTo. a = {rooms, quarters, finished '1'|'0'|null, priceMin, priceMax (USD, null = not
    // moved), squareMin, squareMax, move, booked, sortField, sortOrder}. Returns [name, value] pairs in a fixed order.
    function queryPairs(a, upTo) {
        upTo = upTo === undefined ? 7 : Number(upTo);
        var out = [];
        if (upTo >= 1) (a.rooms || []).forEach(function (r) { out.push(['rooms[]', String(r)]); });
        if (upTo >= 2) (a.quarters || []).forEach(function (q) { out.push(['quarters[]', String(q)]); });
        // step 3 «Отделка от застройщика?»: the radio keeps 1/0, the URL gets finishing=with|without
        if (upTo >= 3 && a.finished === '1') out.push(['finishing', 'with']);
        else if (upTo >= 3 && a.finished === '0') out.push(['finishing', 'without']);
        // step 6 «Когда хотите переехать?» narrows by the house's delivery year; step 7 stays in the browser only
        if (upTo >= 6 && (a.move === 'soon' || a.move === 'this_year' || a.move === 'no_rush')) out.push(['move', a.move]);
        // price always leaves in USD (ТЗ 2.3); bounds that were not moved are not sent
        if (upTo >= 4 && (a.priceMin != null || a.priceMax != null)) {
            out.push(['currency', 'usd']);
            if (a.priceMin != null) out.push(['price_m_min', String(a.priceMin)]);
            if (a.priceMax != null) out.push(['price_m_max', String(a.priceMax)]);
        }
        if (upTo >= 5 && a.squareMin != null) out.push(['min_square', String(a.squareMin)]);
        if (upTo >= 5 && a.squareMax != null) out.push(['max_square', String(a.squareMax)]);
        // the page's own choices that the questionnaire does not ask about
        if (a.booked) out.push(['booked', '1']);
        if (a.sortField) out.push(['sort_field', String(a.sortField)]);
        if (a.sortOrder) out.push(['sort_order', String(a.sortOrder)]);
        out.push(['easy_finder', '1']);
        return out;
    }
    // the last `limit` counter answers by query string; get() also marks the entry as recently used
    function makeCache(limit) {
        var keys = [];
        var map = {};
        function touch(key) {
            var i = keys.indexOf(key);
            if (i !== -1) keys.splice(i, 1);
            keys.push(key);
        }
        return {
            get: function (key) {
                if (!Object.prototype.hasOwnProperty.call(map, key)) return null;
                touch(key);
                return map[key];
            },
            put: function (key, value) {
                map[key] = value;
                touch(key);
                while (keys.length > limit) delete map[keys.shift()];
            },
            size: function () { return keys.length; }
        };
    }
    // one option card: count = how many flats this option leaves with the other answers (undefined = unknown)
    function optionState(count, checked) {
        var none = count === 0;
        return { disabled: none && !checked, note: none };
    }
    if (typeof module !== 'undefined' && module.exports) {
        module.exports = {
            flatsWord: flatsWord, matchVerb: matchVerb, counterText: counterText, optionState: optionState,
            queryPairs: queryPairs, makeCache: makeCache
        };
        return;
    }

    // answers saved by the earlier versions must not linger (they were restored on every opening)
    try { window.sessionStorage.removeItem(OLD_STORE_KEY); } catch (e) { /* private mode */ }

    function init() {
        var modal = document.getElementById('easy-finder-modal');
        if (!modal || modal.getAttribute('data-ef-ready') === '1') return;
        modal.setAttribute('data-ef-ready', '1');

        var config;
        try {
            config = JSON.parse(modal.getAttribute('data-config') || '{}');
        } catch (e) {
            return;
        }

        var dialog = modal.querySelector('.ef-modal__dialog');
        var form = modal.querySelector('[data-ef-form]');
        var steps = Array.prototype.slice.call(modal.querySelectorAll('[data-ef-step]'));
        var dots = Array.prototype.slice.call(modal.querySelectorAll('[data-ef-dot]'));
        var lines = Array.prototype.slice.call(modal.querySelectorAll('[data-ef-line]'));
        var currentLabel = modal.querySelector('[data-ef-current]');
        var stepsBox = modal.querySelector('.ef-steps');
        var backBtn = modal.querySelector('[data-ef-back]');
        var nextBtn = modal.querySelector('[data-ef-next]');
        var current = 1;
        var submitting = false;
        var lastFocus = null;

        /* ---------- ranges ---------- */
        function formatNumber(n) {
            return String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
        }
        function parseNumber(s) {
            var digits = String(s || '').replace(/[^\d]/g, '');
            return digits === '' ? null : parseInt(digits, 10);
        }

        function Range(root) {
            this.root = root;
            this.inputs = {
                min: root.querySelector('[data-ef-range-input="min"]'),
                max: root.querySelector('[data-ef-range-input="max"]')
            };
            this.thumbs = {
                min: root.querySelector('[data-ef-range-thumb="min"]'),
                max: root.querySelector('[data-ef-range-thumb="max"]')
            };
            this.fill = root.querySelector('[data-ef-range-fill]');
            this.bounds = { min: 0, max: 0 };
            this.lo = 0;
            this.hi = 0;
            var self = this;
            ['min', 'max'].forEach(function (side) {
                self.thumbs[side].addEventListener('input', function () {
                    var v = parseInt(self.thumbs[side].value, 10);
                    if (side === 'min') self.lo = Math.min(v, self.hi);
                    else self.hi = Math.max(v, self.lo);
                    self.render();
                    scheduleCount(COUNT_DEBOUNCE);
                });
                self.inputs[side].addEventListener('change', function () { self.commit(); scheduleCount(0); });
                self.inputs[side].addEventListener('blur', function () { self.commit(); });
                self.inputs[side].addEventListener('input', function () {
                    var n = parseNumber(self.inputs[side].value);
                    var text = n === null ? '' : formatNumber(n);
                    if (text !== self.inputs[side].value) self.inputs[side].value = text;
                });
                self.inputs[side].addEventListener('focus', function () { self.inputs[side].select(); });
            });
        }
        Range.prototype.setBounds = function (min, max) {
            min = Math.floor(Number(min) || 0);
            max = Math.ceil(Number(max) || 0);
            if (max < min) max = min;
            this.bounds = { min: min, max: max };
            ['min', 'max'].forEach(function (side) {
                this.thumbs[side].min = min;
                this.thumbs[side].max = max;
                this.thumbs[side].step = 1;
                this.thumbs[side].disabled = max === min;
            }, this);
        };
        Range.prototype.set = function (lo, hi) {
            var b = this.bounds;
            lo = Math.round(Math.min(Math.max(lo, b.min), b.max));
            hi = Math.round(Math.min(Math.max(hi, b.min), b.max));
            if (lo > hi) { var t = lo; lo = hi; hi = t; }
            this.lo = lo;
            this.hi = hi;
            this.render();
        };
        Range.prototype.reset = function () { this.set(this.bounds.min, this.bounds.max); };
        Range.prototype.commit = function () {
            var lo = parseNumber(this.inputs.min.value);
            var hi = parseNumber(this.inputs.max.value);
            this.set(lo === null ? this.bounds.min : lo, hi === null ? this.bounds.max : hi);
        };
        Range.prototype.isMinMoved = function () { return this.lo > this.bounds.min; };
        Range.prototype.isMaxMoved = function () { return this.hi < this.bounds.max; };
        Range.prototype.render = function () {
            var b = this.bounds;
            var span = b.max - b.min;
            this.thumbs.min.value = this.lo;
            this.thumbs.max.value = this.hi;
            this.inputs.min.value = formatNumber(this.lo);
            this.inputs.max.value = formatNumber(this.hi);
            var a = span > 0 ? (this.lo - b.min) / span : 0;
            var z = span > 0 ? (this.hi - b.min) / span : 1;
            // thumbs are 16px wide: their centres run from 8px to (width - 8px)
            this.fill.style.left = 'calc(8px + (100% - 16px) * ' + a + ')';
            this.fill.style.width = 'calc((100% - 16px) * ' + (z - a) + ')';
            // when both thumbs sit at the right end, the left one must stay draggable
            this.thumbs.min.style.zIndex = a > 0.98 ? '3' : '';
        };

        var priceRange = new Range(modal.querySelector('[data-ef-range="price"]'));
        var squareRange = new Range(modal.querySelector('[data-ef-range="square"]'));
        var rates = config.rates || { usd: 1, byn: 1, rub: 1 };
        var priceBounds = config.price || {};
        var currency = 'byn';

        function currencyBounds(cur) {
            var b = priceBounds[cur] || { min: 0, max: 0 };
            return [b.min, b.max];
        }
        function setCurrency(cur, keepChoice) {
            if (!priceBounds[cur]) return;
            var movedLo = priceRange.isMinMoved();
            var movedHi = priceRange.isMaxMoved();
            var usdLo = priceRange.lo / (rates[currency] || 1);
            var usdHi = priceRange.hi / (rates[currency] || 1);
            currency = cur;
            var b = currencyBounds(cur);
            priceRange.setBounds(b[0], b[1]);
            if (keepChoice) {
                priceRange.set(movedLo ? usdLo * rates[cur] : b[0], movedHi ? usdHi * rates[cur] : b[1]);
            } else {
                priceRange.reset();
            }
        }

        var initial = currencyBounds('byn');
        priceRange.setBounds(initial[0], initial[1]);
        priceRange.reset();
        squareRange.setBounds((config.square || {}).min, (config.square || {}).max);
        squareRange.reset();

        Array.prototype.forEach.call(modal.querySelectorAll('[name="ef_currency"]'), function (input) {
            input.addEventListener('change', function () {
                if (input.checked) { setCurrency(input.value, true); scheduleCount(0); }
            });
        });

        /* ---------- radios that can be unselected (an unanswered step does not filter) ---------- */
        Array.prototype.forEach.call(modal.querySelectorAll('.ef-option__input[type="radio"]'), function (input) {
            var label = input.closest('.ef-option');
            var wasChecked = false;
            label.addEventListener('pointerdown', function () { wasChecked = input.checked; });
            label.addEventListener('click', function (event) {
                if (event.target !== input) return; // the label click re-dispatches to the input
                if (wasChecked) {
                    input.checked = false;
                    scheduleCount(0);
                }
                wasChecked = false;
            });
        });
        form.addEventListener('change', function (event) {
            if (event.target && event.target.classList.contains('ef-option__input')) scheduleCount(0);
        });

        /* ---------- answers: only in the open form; every opening starts clean (owner, 10.11.2026) ---------- */
        function checkedValues(name) {
            return Array.prototype.map.call(form.querySelectorAll('[name="' + name + '"]:checked'), function (el) { return el.value; });
        }
        function checkedValue(name) {
            var el = form.querySelector('[name="' + name + '"]:checked');
            return el ? el.value : null;
        }
        function resetAnswers() {
            Array.prototype.forEach.call(form.querySelectorAll('.ef-option__input'), function (el) { el.checked = false; });
            Array.prototype.forEach.call(form.querySelectorAll('[name="ef_currency"]'), function (el) { el.checked = el.value === 'byn'; });
            currency = 'byn';
            var b = currencyBounds(currency);
            priceRange.setBounds(b[0], b[1]);
            priceRange.reset();
            squareRange.reset();
        }

        /* ---------- steps ---------- */
        function showStep(n, back) {
            current = Math.max(1, Math.min(STEPS, n));
            steps.forEach(function (step) {
                var on = Number(step.getAttribute('data-ef-step')) === current;
                step.hidden = !on;
                step.classList.toggle('is-back', on && !!back);
            });
            dots.forEach(function (dot) {
                var i = Number(dot.getAttribute('data-ef-dot'));
                dot.classList.toggle('is-done', i < current);
                dot.classList.toggle('is-current', i === current);
            });
            lines.forEach(function (line) {
                line.classList.toggle('is-done', Number(line.getAttribute('data-ef-line')) < current);
            });
            currentLabel.textContent = String(current);
            if (stepsBox) stepsBox.scrollTop = 0;
            showCached(current); // an answer kept in memory for these answers: right counts before the request returns
            updateNextButton();
            scheduleCount(0);
        }

        /* ---------- open / close ---------- */
        function isOpen() { return !modal.hidden; }
        function open(event) {
            if (event) event.preventDefault();
            if (isOpen()) return;
            lastFocus = document.activeElement;
            submitting = false;
            backBtn.disabled = false;
            nextBtn.disabled = false;
            resetAnswers();
            // counts of an earlier opening belong to other answers: use the prefetched / kept one, else show none
            if (!showCached(1)) applyCounts(null);
            modal.hidden = false;
            showStep(1);
            document.documentElement.classList.add('ef-modal-open');
            dialog.focus({ preventScroll: true });
        }
        function close() {
            if (!isOpen()) return;
            modal.hidden = true;
            cancelCount();
            document.documentElement.classList.remove('ef-modal-open');
            if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus({ preventScroll: true });
        }

        Array.prototype.forEach.call(document.querySelectorAll('[data-easy-finder-open]'), function (btn) {
            btn.addEventListener('click', open);
            // the first count (a clean opening = no answers) is asked for while the visitor reaches for the button
            btn.addEventListener('pointerenter', prefetchCount);
            btn.addEventListener('focus', prefetchCount);
            btn.addEventListener('touchstart', prefetchCount, { passive: true });
        });
        modal.addEventListener('click', function (event) {
            if (event.target.closest('[data-ef-close]')) close();
        });
        backBtn.addEventListener('click', function () {
            if (submitting) return;
            if (current === 1) close();
            else showStep(current - 1, true);
        });

        /* keyboard: Esc closes, Tab stays inside the dialog */
        document.addEventListener('keydown', function (event) {
            if (!isOpen()) return;
            if (event.key === 'Escape') {
                event.preventDefault();
                close();
                return;
            }
            if (event.key !== 'Tab') return;
            var focusable = Array.prototype.filter.call(
                dialog.querySelectorAll('button, input, [href], [tabindex]:not([tabindex="-1"])'),
                function (el) { return !el.disabled && el.tabIndex !== -1 && el.offsetParent !== null; }
            );
            if (!focusable.length) return;
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            if (!dialog.contains(document.activeElement)) {
                event.preventDefault();
                first.focus();
            } else if (event.shiftKey && (document.activeElement === first || document.activeElement === dialog)) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });

        /* ---------- "Продолжить" / Enter ---------- */
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (submitting) return;
            priceRange.commit();
            squareRange.commit();
            if (current < STEPS) {
                showStep(current + 1);
                return;
            }
            if (counted && counted.total === 0) return; // the button is disabled too; Enter must not get past it
            finish();
        });

        // the answers of the open form, in the shape queryPairs() takes
        function pageExtras(a) {
            var booked = document.querySelector('form[data-js-api="realty-search"] [name="booked"]');
            var here = new URLSearchParams(window.location.search);
            a.booked = !!(booked && booked.checked);
            a.sortField = here.get('sort_field') || null;
            a.sortOrder = here.get('sort_order') || null;
            return a;
        }
        function answers() {
            var map = config.bedroomsToRooms || {};
            var rooms = [];
            checkedValues('ef_bedrooms').forEach(function (b) {
                [].concat(map[b] || []).forEach(function (r) {
                    r = String(r);
                    if (rooms.indexOf(r) === -1) rooms.push(r);
                });
            });
            rooms.sort(function (x, y) { return Number(x) - Number(y); });
            var rate = rates[currency] || 1;
            return pageExtras({
                rooms: rooms,
                quarters: checkedValues('ef_quarters'),
                finished: checkedValue('ef_finished'),
                move: checkedValue('ef_move'),
                priceMin: priceRange.isMinMoved() ? Math.floor(priceRange.lo / rate) : null,
                priceMax: priceRange.isMaxMoved() ? Math.ceil(priceRange.hi / rate) : null,
                squareMin: squareRange.isMinMoved() ? squareRange.lo : null,
                squareMax: squareRange.isMaxMoved() ? squareRange.hi : null
            });
        }
        function toQuery(pairs) {
            var params = new URLSearchParams();
            pairs.forEach(function (p) { params.append(p[0], p[1]); });
            return params.toString();
        }
        function buildUrl() {
            return (config.searchUrl || '/realty-search') + '?' + toQuery(queryPairs(answers(), STEPS));
        }
        // the counter's query at a step: the answers so far (steps 1..step); clean = no answers at all
        function countQuery(step, clean) {
            return toQuery(queryPairs(clean ? pageExtras({}) : answers(), step).concat([['ef_count', '1']]));
        }

        /* ---------- counter: «Подходит N квартир», options that would leave no flats are greyed out ---------- */
        var counter = modal.querySelector('[data-ef-counter]');
        var counted = null;      // last good answer {total, facets}; null = unknown (then nothing is greyed out)
        var countedQuery = null; // the query that answer belongs to
        var countTimer = null;
        var countRequest = null; // {abort} of the request in flight
        var countSeq = 0;
        var answersKept = makeCache(COUNT_CACHE);
        var answeredAt = {};     // query -> when its kept answer came
        function keep(query, data) { answersKept.put(query, data); answeredAt[query] = Date.now(); }
        var prefetch = null;     // {query, waiter} of the trigger's prefetch while it is on its way
        var prefetched = false;  // at most one prefetch per page view
        // option inputs -> facet group and key (the step 3 radio keeps 1/0, the URL says finishing=with|without)
        var FACETS = {
            ef_bedrooms: { group: 'bedrooms', key: function (v) { return v; } },
            ef_quarters: { group: 'quarters', key: function (v) { return v; } },
            ef_finished: { group: 'finishing', key: function (v) { return v === '1' ? 'with' : (v === '0' ? 'without' : null); } },
            ef_move: { group: 'move', key: function (v) { return v; } }
        };

        function updateNextButton() {
            if (submitting) return;
            nextBtn.disabled = current === STEPS && !!counted && counted.total === 0;
        }
        function setCounterText(text) {
            if (counter) counter.textContent = text || '\u00a0'; // an empty line keeps its height: no jump
        }
        function applyCounts(data, query) {
            counted = data;
            countedQuery = data ? query || null : null;
            setCounterText(data ? counterText(data.total) : '');
            Object.keys(FACETS).forEach(function (name) {
                var f = FACETS[name];
                var group = data && data.facets ? data.facets[f.group] : null;
                Array.prototype.forEach.call(form.querySelectorAll('[name="' + name + '"]'), function (input) {
                    var key = f.key(input.value);
                    var count = group && key !== null && Object.prototype.hasOwnProperty.call(group, key) ? Number(group[key]) : undefined;
                    var state = optionState(count, input.checked);
                    var label = input.closest('.ef-option');
                    input.disabled = state.disabled;
                    if (!label) return;
                    label.classList.toggle('is-disabled', state.disabled); // the site's own greyed-out look
                    if (state.disabled) label.setAttribute('aria-disabled', 'true');
                    else label.removeAttribute('aria-disabled');
                    var note = label.querySelector('[data-ef-none]');
                    if (state.note && !note) {
                        note = document.createElement('span');
                        note.className = 'ef-range__prefix'; // the modal's existing small muted text
                        note.setAttribute('data-ef-none', '');
                        note.textContent = NO_FLATS_NOTE;
                        label.insertBefore(note, label.querySelector('.ef-option__mark'));
                    } else if (!state.note && note) {
                        note.parentNode.removeChild(note);
                    }
                });
            });
            updateNextButton();
        }
        // shows the answer kept in memory for the counter query of a step, if there is one; true = it is on screen
        function showCached(step) {
            if (!counter) return false;
            var query = countQuery(step);
            var data = answersKept.get(query);
            if (!data) return false;
            if (countedQuery !== query) applyCounts(data, query);
            return true;
        }
        // one GET; done(data) once with the parsed answer or null (error, timeout, bad JSON); after abort() never
        function sendCount(query, done) {
            var xhr = new XMLHttpRequest();
            var over = false;
            var timer = null;
            function end(data) {
                if (over) return;
                over = true;
                clearTimeout(timer);
                done(data);
            }
            xhr.open('GET', (config.searchUrl || '/realty-search') + '?' + query, true);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.onload = function () {
                var data = null;
                try { data = xhr.status === 200 ? JSON.parse(xhr.responseText) : null; } catch (e) { data = null; }
                if (!data || typeof data.total !== 'number' || !data.facets || typeof data.facets !== 'object') data = null;
                end(data);
            };
            xhr.onerror = function () { end(null); };
            timer = setTimeout(function () {
                if (over) return;
                try { xhr.abort(); } catch (e) { /* ignore */ }
                end(null);
            }, COUNT_TIMEOUT);
            xhr.send();
            return {
                abort: function () {
                    if (over) return;
                    over = true;
                    clearTimeout(timer);
                    try { xhr.abort(); } catch (e) { /* ignore */ }
                }
            };
        }
        function prefetchCount() {
            if (prefetched || !counter || isOpen() || submitting) return;
            var query = countQuery(1, true);
            if (answersKept.get(query)) return;
            prefetched = true;
            var p = { query: query, waiter: null };
            prefetch = p;
            sendCount(query, function (data) {
                if (prefetch === p) prefetch = null;
                if (data) keep(query, data);
                if (p.waiter) p.waiter(data);
            });
        }
        function dropRequest() {
            if (countRequest) { countRequest.abort(); countRequest = null; }
        }
        function cancelCount() {
            if (countTimer) { clearTimeout(countTimer); countTimer = null; }
            dropRequest();
        }
        function scheduleCount(delay) {
            if (!counter || !isOpen() || submitting) return;
            if (countTimer) clearTimeout(countTimer);
            countTimer = setTimeout(requestCount, delay || 0);
        }
        function requestCount() {
            countTimer = null;
            if (!isOpen() || submitting) return;
            dropRequest(); // a newer question makes the one in flight stale
            var query = countQuery(current);
            var kept = answersKept.get(query);
            if (kept && countedQuery !== query) applyCounts(kept, query);
            // just answered (the prefetch before opening, the same answers one step back): no need to ask again
            if (kept && Date.now() - (answeredAt[query] || 0) < COUNT_FRESH) return;
            var seq = ++countSeq;
            var req = null;
            function done(fresh) {
                if (seq !== countSeq || countRequest !== req) return;
                countRequest = null;
                if (!fresh) { applyCounts(null); return; } // fail open: no counter, every option enabled
                keep(query, fresh);
                applyCounts(fresh, query);
            }
            if (prefetch && prefetch.query === query) {
                // the trigger's prefetch of this very query is on its way: wait for it instead of asking twice
                var p = prefetch;
                p.waiter = done;
                req = { abort: function () { p.waiter = null; } };
            } else {
                req = sendCount(query, done);
            }
            countRequest = req;
        }

        function finish() {
            cancelCount();
            submitting = true;
            backBtn.disabled = true;
            nextBtn.disabled = true;
            var url = buildUrl();
            try { window.sessionStorage.setItem('scrollToPropertyListings', 'true'); } catch (e) { /* ignore */ }
            close();
            window.location.assign(url);
        }

        // back/forward cache: the page may come back with the dialog half-sent
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                submitting = false;
                backBtn.disabled = false;
                nextBtn.disabled = false;
                close();
                applyCounts(null);
            }
        });

        showStep(1);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
