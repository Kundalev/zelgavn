const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

function loadPublicViewMath() {
    const scriptPath = path.resolve(__dirname, '../../public/assets/index2024/js/window-orientation-public-view.js');
    if (!fs.existsSync(scriptPath)) return null;
    const source = fs.readFileSync(scriptPath, 'utf8');
    const context = {
        console,
        document: {
            addEventListener() {},
            querySelectorAll() { return []; },
            readyState: 'loading',
        },
        Promise,
        ResizeObserver: class { observe() {} disconnect() {} },
        setTimeout,
        window: {},
    };
    vm.runInNewContext(source, context, {filename: scriptPath});
    return context.window.WindowOrientationPublicViewMath;
}

test('public composition maps the saved house and selected apartment into one plane', () => {
    const geometry = loadPublicViewMath();
    assert.ok(geometry, 'public view math API must be available');

    const composed = geometry.composePlane([{
        entranceKey: 'number:3',
        topFloorNumber: 6,
        x: 0,
        y: 0,
        rotation: 0,
        scale: 1,
        flipX: false,
        flipY: false,
        viewBox: {minX: 0, minY: 0, width: 100, height: 100},
        polygons: [[{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}]],
    }], {
        entranceKey: 'number:3',
        polygons: [[{x: 20, y: 20}, {x: 40, y: 20}, {x: 40, y: 40}, {x: 20, y: 40}]],
        directions: [{midpoint: {x: 30, y: 20}, normal: {x: 0, y: -1}}],
    });

    assert.equal(composed.housePolygons.length, 1);
    assert.equal(composed.houseLayers.length, 1);
    assert.equal(composed.houseLayers[0].topFloorNumber, 6);
    assert.equal(composed.houseLayers[0].polygons.length, 1);
    assert.equal(composed.apartmentPolygons.length, 1);
    assert.ok(Math.abs(composed.housePolygons[0][0].x - 91.0526315789) < 0.0001);
    assert.ok(Math.abs(composed.housePolygons[0][0].y - 70.5263157895) < 0.0001);
    assert.ok(Math.abs(composed.apartmentPolygons[0][0].x - 122.6315789474) < 0.0001);
    assert.ok(Math.abs(composed.directions[0].origin.x - 138.4210526316) < 0.0001);
    assert.ok(composed.directions[0].normalPoint.y < composed.directions[0].origin.y);
});

test('floor offset uses the global physical floor number', () => {
    const geometry = loadPublicViewMath();
    assert.ok(geometry, 'public view math API must be available');

    // the whole wall: plinth 0.6 m + 8 floors × 3.1 m + parapet 1.0 m; a flat is drawn at its floor
    const wall = 0.6 + 8 * 3.1 + 1.0;
    const measured = geometry.floorOffset(8, {x: 0, y: 0}, {x: 8, y: 80}, 8);
    const fallback = geometry.floorOffset(1, {x: 0, y: 0}, {x: 8, y: 80}, 8);
    assert.ok(Math.abs(measured.x - 8 * (wall - (0.6 + 7 * 3.1)) / wall) < 1e-9);
    assert.ok(Math.abs(measured.y - 80 * (wall - (0.6 + 7 * 3.1)) / wall) < 1e-9);
    assert.ok(Math.abs(fallback.x - 8 * (wall - 0.6) / wall) < 1e-9);
    assert.ok(Math.abs(fallback.y - 80 * (wall - 0.6) / wall) < 1e-9);
});

test('public apartment map opens one level farther out and only blocks zooming closer', () => {
    const geometry = loadPublicViewMath();
    assert.equal(geometry.viewZoom({minZoom: 3, maxZoom: 7}, 8), 7);
    assert.equal(geometry.viewZoom({minZoom: 3, maxZoom: 7}, 10), 9);
    assert.equal(geometry.viewZoom({minZoom: 3, maxZoom: 7}, 3), 3);
});

test('public perspective maps the house plane onto the four saved roof corners', () => {
    const geometry = loadPublicViewMath();
    const corners = [
        {x: 12, y: 18},
        {x: 286, y: 4},
        {x: 318, y: 196},
        {x: 35, y: 228},
    ];
    const matrix = geometry.matrixFromCorners(340, 220, corners);
    const sources = [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}];

    sources.forEach((point, index) => {
        const projected = geometry.projectPoint(matrix, point);
        assert.ok(Math.abs(projected.x - corners[index].x) < 0.001);
        assert.ok(Math.abs(projected.y - corners[index].y) < 0.001);
    });
});

test('view cone starts on the projected window wall and opens away from it', () => {
    const geometry = loadPublicViewMath();
    const matrix = geometry.matrixFromCorners(340, 220, [
        {x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220},
    ]);
    const cone = geometry.viewCone(matrix, {x: 100, y: 80}, {x: 100, y: 20}, 78, 31);

    assert.ok(Math.abs(cone.start.x - 100) < 0.001);
    assert.ok(Math.abs(cone.start.y - 80) < 0.001);
    assert.ok(cone.end.y < cone.start.y);
    assert.ok(cone.left.x !== cone.right.x);
});

test('projected apartment and view cones use the full overlay canvas instead of a clipped 1px svg', () => {
    const geometry = loadPublicViewMath();
    assert.equal(typeof geometry.renderOverlay, 'function');

    const rendered = geometry.renderOverlay({
        house: {layers: [{
            entranceKey: 'number:3', x: 0, y: 0, rotation: 0, scale: 1,
            flipX: false, flipY: false,
            viewBox: {minX: 0, minY: 0, width: 100, height: 100},
            polygons: [[{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}]],
        }]},
        placement: {
            zoom: 8,
            corners: [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}],
            heightTop: {x: 0, y: 0}, heightBottom: {x: 0, y: 80},
        },
        apartment: {
            id: 99, entranceKey: 'number:3', floorNumber: 2, topFloorNumber: 8,
            polygons: [[{x: 20, y: 20}, {x: 40, y: 20}, {x: 40, y: 40}, {x: 20, y: 40}]],
            directions: [{direction: 'W', midpoint: {x: 30, y: 20}, normal: {x: 0, y: -1}}],
        },
    }, 8);

    assert.ok(rendered.width > 1);
    assert.ok(rendered.height > 1);
    assert.match(rendered.html, new RegExp('wopv-overlay__apartment[^>]+width="' + rendered.width + '"[^>]+height="' + rendered.height + '"'));
    assert.match(rendered.html, new RegExp('wopv-overlay__cones[^>]+width="' + rendered.width + '"[^>]+height="' + rendered.height + '"'));
    assert.doesNotMatch(rendered.html, /class="wopv-overlay__(?:apartment|cones)" width="1" height="1"/);
});

test('public overlay renders only the selected apartment and its view cones', () => {
    const geometry = loadPublicViewMath();
    const rendered = geometry.renderOverlay({
        house: {layers: [{
            entranceKey: 'number:3', x: 0, y: 0, rotation: 0, scale: 1,
            flipX: false, flipY: false,
            viewBox: {minX: 0, minY: 0, width: 100, height: 100},
            polygons: [[{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}]],
        }]},
        placement: {
            zoom: 8,
            corners: [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}],
            heightTop: {x: 0, y: 0}, heightBottom: {x: 0, y: 80},
        },
        apartment: {
            id: 99, entranceKey: 'number:3', floorNumber: 2, topFloorNumber: 8,
            polygons: [[{x: 20, y: 20}, {x: 40, y: 20}, {x: 40, y: 40}, {x: 20, y: 40}]],
            directions: [{direction: 'W', midpoint: {x: 30, y: 20}, normal: {x: 0, y: -1}}],
        },
    }, 8);

    assert.doesNotMatch(rendered.html, /wopv-overlay__plane/);
    assert.match(rendered.html, /wopv-overlay__apartment/);
    assert.match(rendered.html, /wopv-overlay__cones/);
});

test('projected building volume covers the roof, base and vertical faces', () => {
    const geometry = loadPublicViewMath();
    assert.equal(typeof geometry.projectVolume, 'function');

    const matrix = geometry.matrixFromCorners(340, 220, [
        {x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220},
    ]);
    const volume = geometry.projectVolume(matrix, [[
        {x: 20, y: 30}, {x: 120, y: 30}, {x: 120, y: 90}, {x: 20, y: 90},
    ]], {x: 5, y: 80});
    const normalized = JSON.parse(JSON.stringify(volume));

    assert.equal(normalized.length, 6);
    assert.deepEqual(normalized[0], [
        {x: 20, y: 30}, {x: 120, y: 30}, {x: 120, y: 90}, {x: 20, y: 90},
    ]);
    assert.deepEqual(normalized[1], [
        {x: 25, y: 110}, {x: 125, y: 110}, {x: 125, y: 170}, {x: 25, y: 170},
    ]);
    assert.deepEqual(normalized[2], [
        {x: 20, y: 30}, {x: 120, y: 30}, {x: 125, y: 110}, {x: 25, y: 110},
    ]);
});

test('public occlusion follows the selected floor slice instead of projected wall faces', () => {
    const geometry = loadPublicViewMath();
    assert.equal(typeof geometry.projectSlice, 'function');
    const matrix = geometry.matrixFromCorners(340, 220, [
        {x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220},
    ]);
    const slice = geometry.projectSlice(matrix, [[
        {x: 20, y: 30}, {x: 120, y: 30}, {x: 120, y: 90}, {x: 20, y: 90},
    ]], {x: 5, y: 40});
    const normalized = JSON.parse(JSON.stringify(slice));

    assert.equal(normalized.length, 1);
    assert.deepEqual(normalized[0], [
        {x: 25, y: 70}, {x: 125, y: 70}, {x: 125, y: 130}, {x: 25, y: 130},
    ]);
});

test('public view turns separated roof hits into one continuous hidden segment', () => {
    const geometry = loadPublicViewMath();
    const cone = {start: {x: 0, y: 0}, end: {x: 100, y: 0}, left: {x: 100, y: -20}, right: {x: 100, y: 20}};
    const blockers = [
        [{x: 20, y: -10}, {x: 30, y: -10}, {x: 30, y: 10}, {x: 20, y: 10}],
        [{x: 50, y: -10}, {x: 60, y: -10}, {x: 60, y: 10}, {x: 50, y: 10}],
    ];
    const ratio = geometry.occlusionRatio(cone, blockers);
    const split = geometry.splitCone(cone, ratio);

    assert.equal(ratio, 0.6);
    assert.match(split.hidden, /^M 0\.00 0\.00 L 60\.00 -12\.00/);
    assert.match(split.visible, /^M 60\.00 -12\.00 L 100\.00 -20\.00/);
});

test('public building envelope includes the outer wall beyond apartment polygons', () => {
    const geometry = loadPublicViewMath();
    const apartments = [[
        {x: 0, y: 0}, {x: 10, y: 0}, {x: 10, y: 10}, {x: 0, y: 10},
    ]];

    assert.equal(geometry.insideEnvelope({x: -8, y: 5}, apartments, 7), false);
    assert.equal(geometry.insideEnvelope({x: -8, y: 5}, apartments, 8), true);
});

test('public view merges repeated windows on one facade into a single overview direction', () => {
    const geometry = loadPublicViewMath();
    const merged = geometry.mergeDirections([
        {direction: 'W', origin: {x: 0, y: 50}, normalPoint: {x: -100, y: 50}},
        {direction: 'N', origin: {x: 40, y: 0}, normalPoint: {x: 40, y: -100}},
        {direction: 'N', origin: {x: 60, y: 0}, normalPoint: {x: 60, y: -100}},
    ]);

    assert.equal(merged.length, 2);
    assert.equal(JSON.stringify(merged[1]), JSON.stringify({
        direction: 'N',
        origin: {x: 50, y: 0},
        normalPoint: {x: 50, y: -100},
    }));
});

test('a cone hidden by the building extends until its center emerges beyond the volume', () => {
    const geometry = loadPublicViewMath();
    assert.equal(typeof geometry.coneBeyondVolume, 'function');
    const matrix = geometry.matrixFromCorners(340, 220, [
        {x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220},
    ]);
    const cone = geometry.coneBeyondVolume(
        matrix,
        {x: 50, y: 80},
        {x: 50, y: 0},
        30,
        10,
        {x: 0, y: 0},
        [[{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}]],
    );

    assert.equal(JSON.stringify(cone.end), JSON.stringify({x: 50, y: -14}));
});

test('public overlay clips cones by the selected floor slice and keeps a strong outline inside the building', () => {
    const geometry = loadPublicViewMath();
    // no height line: the overlay cannot tell which walls the picture shows and draws every window as seen
    const rendered = geometry.renderOverlay({
        house: {layers: [{
            entranceKey: 'number:2', x: 0, y: 0, rotation: 0, scale: 1,
            flipX: false, flipY: false,
            viewBox: {minX: 0, minY: 0, width: 100, height: 100},
            polygons: [[{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}]],
        }]},
        placement: {
            zoom: 8,
            corners: [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}],
            heightTop: {x: 0, y: 0}, heightBottom: {x: 0, y: 0},
        },
        apartment: {
            id: 43, entranceKey: 'number:2', floorNumber: 1, topFloorNumber: 1,
            polygons: [[{x: 65, y: 10}, {x: 95, y: 10}, {x: 95, y: 60}, {x: 65, y: 60}]],
            directions: [{direction: 'E', midpoint: {x: 0, y: 70}, normal: {x: 1, y: 0}}],
        },
    }, 8);

    assert.match(rendered.html, /class="wopv-overlay__cones-ghost" opacity="1" fill-opacity="0" stroke="#5f7f34" stroke-width="3\.5" stroke-dasharray="7 4" stroke-linecap="round"/);
    assert.match(rendered.html, /class="wopv-overlay__cones-visible"/);
    assert.doesNotMatch(rendered.html, /<mask|mask="url/);
    assert.equal((rendered.html.match(/class="wopv-overlay__cone-hidden"/g) || []).length, 1);
    assert.equal((rendered.html.match(/class="wopv-overlay__cone-visible"/g) || []).length, 1);
});


test('public overlay uses one global physical-floor scale for apartment and blockers', () => {
    const geometry = loadPublicViewMath();
    const payload = (heightBottomY) => ({
        house: {
            topFloorNumber: 8,
            layers: [{
                entranceKey: 'number:2',
                sourceFloorId: 201,
                levelFloorId: 203,
                levelFloorNumber: 3,
                activeAtLevel: true,
                topFloorNumber: 6,
                x: 0, y: 0, rotation: 0, scale: 1, flipX: false, flipY: false,
                viewBox: {minX: 0, minY: 0, width: 100, height: 100},
                polygons: [[{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}]],
                levelPolygons: [[{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}]],
            }],
        },
        placement: {
            zoom: 8,
            corners: [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}],
            heightTop: {x: 0, y: 0},
            heightBottom: {x: 0, y: heightBottomY},
        },
        apartment: {
            id: 43,
            entranceKey: 'number:2',
            floorNumber: 3,
            topFloorNumber: 6,
            polygons: [[{x: 20, y: 20}, {x: 40, y: 20}, {x: 40, y: 40}, {x: 20, y: 40}]],
            directions: [{direction: 'N', midpoint: {x: 40, y: 30}, normal: {x: 1, y: 0}}],
        },
    });
    const firstApartmentPoint = (rendered) => {
        const match = rendered.html.match(/class="wopv-overlay__apartment"[\s\S]*?<polygon points="(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/);
        assert.ok(match, 'selected apartment polygon must be rendered');
        return {x: Number(match[1]), y: Number(match[2])};
    };

    const flat = firstApartmentPoint(geometry.renderOverlay(payload(0), 8));
    const raised = firstApartmentPoint(geometry.renderOverlay(payload(80), 8));

    // 80 px is the whole wall of the 8-floor reference entrance (26.4 m); one ground: the third floor of the
    // six-floor entrance is drawn two even steps above its first floor (0.6 m) towards its roof (20.2 m), 8.44 m up,
    // 17.96 m under the reference roof
    assert.ok(Math.abs(raised.x - flat.x) < .02);
    assert.ok(
        Math.abs((raised.y - flat.y) - 80 * (26.4 - (0.6 + 2 * (20.2 - 0.6) / 5)) / 26.4) < .02,
        'the third floor must lie 17.96 m under the reference roof'
    );
});

test('a window is seen only when its wall faces the viewer and nothing higher stands in front of it', () => {
    const geometry = loadPublicViewMath();
    const down = {x: 0, y: 10};
    const block = (x, y, w, h) => [{x, y}, {x: x + w, y}, {x: x + w, y: y + h}, {x, y: y + h}];
    const house = [{entranceKey: 'number:1', roofHeight: 20, polygons: [block(0, 0, 100, 60)]}];

    assert.equal(geometry.windowSeen({x: 50, y: 60}, {x: 0, y: 1}, 8, 20, 'number:1', house, down), true);
    assert.equal(geometry.windowSeen({x: 50, y: 0}, {x: 0, y: -1}, 8, 20, 'number:1', house, down), false);
    assert.equal(geometry.windowSeen({x: 100, y: 30}, {x: 1, y: 0}, 8, 20, 'number:1', house, down), false);

    const front = (roofHeight) => house.concat([{entranceKey: 'number:2', roofHeight, polygons: [block(0, 75, 100, 60)]}]);
    assert.equal(geometry.windowSeen({x: 50, y: 60}, {x: 0, y: 1}, 8, 20, 'number:1', front(30), down), false);
    assert.equal(geometry.windowSeen({x: 50, y: 60}, {x: 0, y: 1}, 8, 20, 'number:1', front(6), down), true);
});

test('public overlay draws a flat whose windows the picture cannot show dashed, with a note', () => {
    const geometry = loadPublicViewMath();
    const square = [{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}];
    const payload = (direction) => ({
        house: {topFloorNumber: 8, layers: [{
            entranceKey: 'number:1', topFloorNumber: 8, activeAtLevel: true,
            x: 0, y: 0, rotation: 0, scale: 1, flipX: false, flipY: false,
            viewBox: {minX: 0, minY: 0, width: 100, height: 100},
            polygons: [square],
            levelPolygons: [square],
        }]},
        placement: {
            zoom: 8,
            corners: [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}],
            heightTop: {x: 0, y: 0}, heightBottom: {x: 0, y: 160},
        },
        apartment: {
            id: 7, entranceKey: 'number:1', floorNumber: 2, topFloorNumber: 8,
            polygons: [[{x: 20, y: 80}, {x: 40, y: 80}, {x: 40, y: 100}, {x: 20, y: 100}]],
            directions: [direction],
        },
    });

    const back = geometry.renderOverlay(payload({direction: 'N', midpoint: {x: 30, y: 0}, normal: {x: 0, y: -1}}), 8);
    assert.equal(back.apartmentHidden, true);
    assert.match(back.html, /class="wopv-overlay__apartment-hidden"/);
    assert.doesNotMatch(back.html, /wopv-overlay__cone-visible/);

    const front = geometry.renderOverlay(payload({direction: 'S', midpoint: {x: 30, y: 100}, normal: {x: 0, y: 1}}), 8);
    assert.equal(front.apartmentHidden, false);
    assert.equal(front.windowsHidden, false);
    assert.doesNotMatch(front.html, /wopv-overlay__apartment-hidden/);
    assert.match(front.html, /wopv-overlay__cone-visible/);
});

test('inactive entrance is excluded from blockers but keeps the reference bbox stable', () => {
    const geometry = loadPublicViewMath();
    const square = [{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}];
    const selectedApartment = {
        entranceKey: 'number:1',
        polygons: [[{x: 20, y: 20}, {x: 40, y: 20}, {x: 40, y: 40}, {x: 20, y: 40}]],
        directions: [{direction: 'N', midpoint: {x: 30, y: 20}, normal: {x: 0, y: -1}}],
    };
    const layers = (secondActive) => [{
        entranceKey: 'number:1', sourceFloorId: 101,
        levelFloorId: 103, levelFloorNumber: 3, activeAtLevel: true, topFloorNumber: 8,
        x: 0, y: 0, rotation: 0, scale: 1, flipX: false, flipY: false,
        viewBox: {minX: 0, minY: 0, width: 100, height: 100},
        polygons: [square],
        levelPolygons: [square],
    }, {
        entranceKey: 'number:2', sourceFloorId: 201,
        levelFloorId: secondActive ? 203 : null,
        levelFloorNumber: secondActive ? 3 : null,
        activeAtLevel: secondActive,
        topFloorNumber: 2,
        x: 300, y: 0, rotation: 0, scale: 1, flipX: false, flipY: false,
        viewBox: {minX: 0, minY: 0, width: 100, height: 100},
        polygons: [square],
        levelPolygons: secondActive ? [square] : [],
    }];

    const inactive = geometry.composePlane(layers(false), selectedApartment);
    const active = geometry.composePlane(layers(true), selectedApartment);

    assert.equal(inactive.housePolygons.length, 1, 'inactive entrance must not occlude the view');
    assert.equal(active.housePolygons.length, 2);
    assert.equal(JSON.stringify(inactive.apartmentPolygons), JSON.stringify(active.apartmentPolygons));
    assert.equal(JSON.stringify(inactive.directions), JSON.stringify(active.directions));
});

test('an entrance outline closes the corridors and the stairwell between its flats and keeps a wide notch', () => {
    const geometry = loadPublicViewMath();
    const block = (x, y, w, h) => [{x, y}, {x: x + w, y}, {x: x + w, y: y + h}, {x, y: y + h}];
    const inside = (point, loops) => loops.some((loop) => {
        let hit = false;
        for (let i = 0, j = loop.length - 1; i < loop.length; j = i++) {
            const a = loop[i], b = loop[j];
            if ((a.y > point.y) !== (b.y > point.y) && point.x < (b.x - a.x) * (point.y - a.y) / (b.y - a.y) + a.x) hit = !hit;
        }
        return hit;
    });

    // two flats with a 6-unit corridor between them: one outline, the corridor inside
    const corridor = geometry.bodyOutline([block(0, 0, 40, 100), block(46, 0, 54, 100)]);
    assert.equal(corridor.length, 1);
    assert.ok(inside({x: 43, y: 50}, corridor));
    const xs = corridor[0].map((p) => p.x), ys = corridor[0].map((p) => p.y);
    assert.ok(Math.abs(Math.min(...xs)) < 1 && Math.abs(Math.max(...xs) - 100) < 1);
    assert.ok(Math.abs(Math.min(...ys)) < 1 && Math.abs(Math.max(...ys) - 100) < 1);

    // flats around a stairwell: the stairwell is filled
    const ring = geometry.bodyOutline([block(0, 0, 100, 30), block(0, 70, 100, 30), block(0, 30, 30, 40), block(70, 30, 30, 40)]);
    assert.equal(ring.length, 1);
    assert.ok(inside({x: 50, y: 50}, ring));

    // an L-shaped entrance keeps its 50×50 notch
    const notch = geometry.bodyOutline([block(0, 0, 100, 50), block(0, 50, 50, 50)]);
    assert.equal(notch.length, 1);
    assert.ok(inside({x: 25, y: 75}, notch));
    assert.ok(!inside({x: 75, y: 75}, notch));
    assert.equal(geometry.bodyOutline([]).length, 0);
});

test('the visible share counts what is inside the entrance and not under a higher entrance', () => {
    const geometry = loadPublicViewMath();
    const block = (x, y, w, h) => [{x, y}, {x: x + w, y}, {x: x + w, y: y + h}, {x, y: y + h}];
    const flat = [block(0, 0, 10, 10)];
    assert.equal(geometry.visibleShare(flat, [block(-5, -5, 20, 20)], []), 1);
    assert.ok(Math.abs(geometry.visibleShare(flat, [block(-5, -5, 20, 20)], [block(-5, -5, 10, 20)]) - .5) < .05);
    assert.ok(Math.abs(geometry.visibleShare(flat, [block(5, -5, 20, 20)], []) - .5) < .05);
    assert.equal(geometry.visibleShare(flat, [block(-5, -5, 20, 20)], [block(-5, -5, 20, 20)]), 0);

    const cut = geometry.cutMarkup('cut-1', [block(0, 0, 10, 10)], [block(0, 0, 5, 5)]);
    assert.match(cut.definitions, /<clipPath id="cut-1-body">/);
    assert.match(cut.definitions, /<mask id="cut-1-cover"/);
    assert.equal(cut.open, '<g clip-path="url(#cut-1-body)"><g mask="url(#cut-1-cover)">');
    assert.equal(cut.close, '</g></g>');
    assert.equal(JSON.stringify(geometry.cutMarkup('cut-2', [], [])), JSON.stringify({definitions: '', open: '', close: ''}));
});

test('a flat hidden behind a higher entrance is drawn as a plan on its roof, a flat in front stays on its floor', () => {
    const geometry = loadPublicViewMath();
    const square = [{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}];
    const terrace = [{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 140}, {x: 0, y: 140}];
    const layer = (entranceKey, topFloorNumber, y, drawn) => ({
        entranceKey, topFloorNumber, activeAtLevel: true,
        x: 0, y, rotation: 0, scale: 1, flipX: false, flipY: false,
        viewBox: {minX: 0, minY: 0, width: 100, height: 140},
        polygons: [drawn], levelPolygons: [drawn], bodyPolygons: [square],
    });
    // entrance 1 (6 floors) behind, entrance 2 (8 floors) in front of it, lower on the picture
    const payload = (entranceKey, floorNumber, polygon, direction) => ({
        house: {topFloorNumber: 8, layers: [layer('number:1', 6, 0, square), layer('number:2', 8, 120, terrace)]},
        placement: {
            zoom: 8,
            corners: [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}],
            heightTop: {x: 0, y: 0}, heightBottom: {x: 0, y: 160},
        },
        apartment: {
            id: 9, entranceKey, floorNumber, topFloorNumber: entranceKey === 'number:1' ? 6 : 8,
            polygons: [polygon], directions: [direction],
        },
    });

    const behind = geometry.renderOverlay(payload('number:1', 1, square, {direction: 'N', midpoint: {x: 50, y: 0}, normal: {x: 0, y: -1}}), 8);
    assert.equal(behind.apartmentHidden, true);
    assert.equal(behind.apartmentOnRoof, true);
    assert.match(behind.html, /clip-path="url\(#wopv-cut-9-body\)"/);

    const top = geometry.renderOverlay(payload('number:1', 6, square, {direction: 'N', midpoint: {x: 50, y: 0}, normal: {x: 0, y: -1}}), 8);
    assert.equal(top.apartmentOnRoof, false, 'a top floor flat is drawn at its roof anyway, not moved there');
    assert.match(top.html, /wopv-cut-9-cover/, 'the eight-floor entrance in front still covers part of it');
    const tallest = geometry.renderOverlay(payload('number:2', 8, square, {direction: 'N', midpoint: {x: 50, y: 0}, normal: {x: 0, y: -1}}), 8);
    assert.equal(tallest.apartmentOnRoof, false, 'nothing higher stands in front of the tallest entrance');

    // a front flat with a terrace: drawn on its floor, its terrace cut along the entrance's outline, nothing covers it
    const front = geometry.renderOverlay(payload('number:2', 1, terrace, {direction: 'S', midpoint: {x: 50, y: 140}, normal: {x: 0, y: 1}}), 8);
    assert.equal(front.apartmentHidden, false);
    assert.equal(front.apartmentOnRoof, false);
    assert.match(front.html, /<clipPath id="wopv-cut-9-body">/);
    assert.doesNotMatch(front.html, /wopv-cut-9-cover/);
});

test('a neighbouring house sends a flat to the roof only when it hides all of it', () => {
    const geometry = loadPublicViewMath();
    const square = [{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}];
    const payload = (occluder) => ({
        house: {topFloorNumber: 8, layers: [{
            entranceKey: 'number:1', topFloorNumber: 8, activeAtLevel: true,
            x: 0, y: 0, rotation: 0, scale: 1, flipX: false, flipY: false,
            viewBox: {minX: 0, minY: 0, width: 100, height: 100},
            polygons: [square], levelPolygons: [square], bodyPolygons: [square],
        }]},
        placement: {
            zoom: 8,
            corners: [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}],
            heightTop: {x: 0, y: 0}, heightBottom: {x: 0, y: 160},
            occluders: [{label: 'neighbour', points: occluder}],
        },
        apartment: {
            id: 11, entranceKey: 'number:1', floorNumber: 1, topFloorNumber: 8,
            polygons: [square], directions: [{direction: 'N', midpoint: {x: 50, y: 0}, normal: {x: 0, y: -1}}],
        },
    });
    const box = (x0, y0, x1, y1) => [{x: x0, y: y0}, {x: x1, y: y0}, {x: x1, y: y1}, {x: x0, y: y1}];

    const whole = geometry.renderOverlay(payload(box(-100, -100, 500, 500)), 8);
    assert.equal(whole.apartmentOnRoof, true);
    assert.equal(whole.hasOccludedApartment, true);

    const half = geometry.renderOverlay(payload(box(-100, -100, 170, 500)), 8);
    assert.equal(half.apartmentOnRoof, false, 'a partly hidden flat stays on its floor with the hidden part dashed');
    assert.equal(half.hasOccludedApartment, true);
});

test('the top floor is drawn on the roof, the first at its floor, the floors between at even steps', () => {
    const geometry = loadPublicViewMath();
    const square = [{x: 0, y: 0}, {x: 100, y: 0}, {x: 100, y: 100}, {x: 0, y: 100}];
    const payload = (floorNumber) => ({
        house: {topFloorNumber: 8, layers: [{
            entranceKey: 'number:1', topFloorNumber: 8, activeAtLevel: true,
            x: 0, y: 0, rotation: 0, scale: 1, flipX: false, flipY: false,
            viewBox: {minX: 0, minY: 0, width: 100, height: 100},
            polygons: [square], levelPolygons: [square], bodyPolygons: [square],
        }]},
        placement: {
            zoom: 8,
            corners: [{x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220}],
            heightTop: {x: 0, y: 0}, heightBottom: {x: 0, y: 160},
        },
        apartment: {
            id: 12, entranceKey: 'number:1', floorNumber, topFloorNumber: 8,
            polygons: [[{x: 20, y: 20}, {x: 40, y: 20}, {x: 40, y: 40}, {x: 20, y: 40}]],
            directions: [{direction: 'S', midpoint: {x: 30, y: 40}, normal: {x: 0, y: 1}}],
        },
    });
    const firstY = (rendered) => Number(rendered.html.match(/clip-path="url\(#wopv-cut-12-body\)"><g[^>]*><polygon points="-?\d+(?:\.\d+)?,(-?\d+(?:\.\d+)?)/)[1]);
    const wall = 0.6 + 8 * 3.1 + 1.0;
    // the reference entrance's roof is the 4-point plane: the top floor sits on it, the first floor at its floor,
    // the seventh one an even step below the roof
    const step = (wall - 0.6) / 7;
    const top = firstY(geometry.renderOverlay(payload(8), 8));
    const seventh = firstY(geometry.renderOverlay(payload(7), 8));
    const first = firstY(geometry.renderOverlay(payload(1), 8));
    assert.ok(Math.abs((seventh - top) - 160 * step / wall) < .05);
    assert.ok(Math.abs((first - top) - 160 * (wall - 0.6) / wall) < .05);
    assert.ok(Math.abs(geometry.drawHeight(4, 8) - (0.6 + 3 * step)) < 1e-9);
    assert.equal(geometry.drawHeight(8, 8), wall);
    assert.equal(geometry.drawHeight(1, 8), 0.6);
});
