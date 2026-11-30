/* W-22: «Вид из окон» - the zoom (+/-) back, as the lab's map had it (owner 28.10: «Верни только его»).
   The flat's picture goes onto the site's own map of the master plan, the tiles the booklet and the lab use: at zoom 7
   they are the 12000 x 4444 render the crops are cut from, so the crop's place on the render (data-genplan-x, -y) puts
   it there. The static picture stays under the map and is all that shows when Leaflet or a tile is missing. */
(function () {
    'use strict';

    var NATIVE = 7;
    var RENDER = [12000, 4444];

    function mean(points, i) {
        return points.reduce(function (s, p) { return s + p[i]; }, 0) / points.length;
    }

    function start(root) {
        var L = window.L;
        var svg = root.querySelector('.b-windows-view__svg--genplan');
        if (root.dataset.genplanMap || !L || !svg || !svg.getBoundingClientRect().width) return;
        root.dataset.genplanMap = 'start';
        var x = Number(root.dataset.genplanX);
        var y = Number(root.dataset.genplanY);
        var vb = svg.viewBox.baseVal;
        var box = document.createElement('div');
        box.className = 'b-windows-view__map';
        svg.parentNode.appendChild(box);
        // on a touch screen one finger scrolls the page; two move and zoom the map
        var touch = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
        var map = L.map(box, {
            attributionControl: false,
            zoomControl: false,
            scrollWheelZoom: false,
            dragging: !touch,
            zoomSnap: 0,
            maxBoundsViscosity: 1,
        });
        var at = function (px, py) { return map.unproject([px, py], NATIVE); };
        var all = L.latLngBounds(at(0, RENDER[1]), at(RENDER[0], 0));
        var crop = L.latLngBounds(at(x, y + vb.height), at(x + vb.width, y));
        // the same framing as the static picture, then out to the whole estate and in a little past the render
        map.fitBounds(crop, {animate: false});
        var z0 = map.getZoom();
        map.setMinZoom(Math.min(z0, Math.max(3, map.getBoundsZoom(all))));
        map.setMaxZoom(Math.max(z0, NATIVE + 2));
        map.setMaxBounds(all);

        // the overlay: the static picture's own wedges, plate and windows, without its image
        var over = svg.cloneNode(true);
        ['class', 'role', 'aria-label'].forEach(function (a) { over.removeAttribute(a); });
        var image = over.querySelector('image');
        if (image) image.parentNode.removeChild(image);
        over.style.overflow = 'visible';
        L.svgOverlay(over, crop, {interactive: false}).addTo(map);

        // the buttons zoom round the flat (its plate: the last polygon) while it is in sight, so it stays there
        var plate = [].slice.call(over.querySelectorAll('polygon')).pop();
        var pts = plate ? plate.getAttribute('points').trim().split(/\s+/).map(function (p) { return p.split(',').map(Number); }) : [];
        var flat = pts.length ? at(x + mean(pts, 0), y + mean(pts, 1)) : crop.getCenter();
        var zoomBy = function (control, d) {
            if (control._disabled) return;
            var z = Math.max(map.getMinZoom(), Math.min(map.getMaxZoom(), map.getZoom() + d));
            if (z === map.getZoom()) return;
            var p = map.latLngToContainerPoint(flat);
            var size = map.getSize();
            if (p.x >= 0 && p.y >= 0 && p.x <= size.x && p.y <= size.y) map.setZoomAround(flat, z);
            else map.setZoom(z);
        };
        var Zoom = L.Control.Zoom.extend({
            _zoomIn: function (e) { zoomBy(this, e.shiftKey ? 3 : 1); },
            _zoomOut: function (e) { zoomBy(this, e.shiftKey ? -3 : -1); },
        });
        new Zoom({position: 'topleft', zoomInTitle: 'Приблизить', zoomOutTitle: 'Отдалить'}).addTo(map);
        // lines and window dots keep their size on the screen while the picture zooms
        var keep = [].slice.call(over.querySelectorAll('[stroke-width], circle')).map(function (el) {
            return {el: el, w: el.getAttribute('stroke-width'), d: el.getAttribute('stroke-dasharray'), r: el.getAttribute('r')};
        });
        map.on('zoom', function () {
            var k = Math.pow(2, map.getZoom() - z0);
            keep.forEach(function (o) {
                if (o.w) o.el.setAttribute('stroke-width', o.w / k);
                if (o.d) o.el.setAttribute('stroke-dasharray', o.d.split(/[\s,]+/).map(function (v) { return v / k; }).join(' '));
                if (o.r) o.el.setAttribute('r', o.r / k);
            });
        });

        var failed = 0;
        var tiles = L.tileLayer('/assets/map/{z}/{x}x{y}.jpg', {minZoom: 3, maxNativeZoom: NATIVE, maxZoom: NATIVE + 2, bounds: all});
        tiles.on('tileerror', function () { failed++; });
        tiles.once('load', function () {
            if (failed) {
                map.remove();
                box.parentNode.removeChild(box);
                root.dataset.genplanMap = 'off';
                return;
            }
            box.classList.add('is-ready');
            root.dataset.genplanMap = 'on';
        });
        tiles.addTo(map);
        root.genplanMap = map;
    }

    // Leaflet needs the map's size: start when the tab shows, fit again when it comes back
    function watch(root) {
        var tab = root.closest('[data-tab-content]');
        var check = function () {
            if (tab && !tab.classList.contains('js-act')) return;
            if (root.genplanMap) root.genplanMap.invalidateSize({pan: false});
            else start(root);
        };
        if (tab && window.MutationObserver) new MutationObserver(check).observe(tab, {attributes: true, attributeFilter: ['class']});
        var link = tab && document.querySelector('[data-tab-link="' + tab.getAttribute('data-tab-content') + '"]');
        if (link) link.addEventListener('click', function () { window.setTimeout(check, 60); });
        check();
    }

    function init() {
        [].forEach.call(document.querySelectorAll('.b-windows-view[data-genplan-x]'), watch);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
}());
