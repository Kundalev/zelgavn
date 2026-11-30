const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

function loadPerspectiveMath() {
    const scriptPath = path.resolve(__dirname, '../../public/assets/admin/js/window-orientation-lab-house-svg.js');
    const source = fs.readFileSync(scriptPath, 'utf8');
    const context = {
        AbortController,
        console,
        document: {
            addEventListener() {},
            querySelectorAll() { return []; },
            readyState: 'loading',
        },
        fetch,
        Promise,
        setTimeout,
        WeakMap,
        window: {},
    };
    vm.runInNewContext(source, context, {filename: scriptPath});
    return context.window.WindowOrientationPerspectiveMath;
}

test('perspective matrix maps every plan corner onto its selected map handle', () => {
    const geometry = loadPerspectiveMath();
    assert.ok(geometry, 'perspective math API must be available');

    const corners = [
        {x: 12, y: 18},
        {x: 286, y: 4},
        {x: 318, y: 196},
        {x: 35, y: 228},
    ];
    const matrix = geometry.matrixFromCorners(340, 220, corners);
    const sourceCorners = [
        {x: 0, y: 0},
        {x: 340, y: 0},
        {x: 340, y: 220},
        {x: 0, y: 220},
    ];

    sourceCorners.forEach((point, index) => {
        const projected = geometry.projectPoint(matrix, point);
        assert.ok(Math.abs(projected.x - corners[index].x) < 0.001, `corner ${index + 1} x`);
        assert.ok(Math.abs(projected.y - corners[index].y) < 0.001, `corner ${index + 1} y`);
    });
});

test('default handles preserve the plan ratio while applying the map rotation', () => {
    const geometry = loadPerspectiveMath();
    const corners = geometry.defaultCorners(340, 220, 680, 90);
    const expected = [
        {x: 220, y: -340},
        {x: 220, y: 340},
        {x: -220, y: 340},
        {x: -220, y: -340},
    ];

    corners.forEach((point, index) => {
        assert.ok(Math.abs(point.x - expected[index].x) < 0.001, `corner ${index + 1} x`);
        assert.ok(Math.abs(point.y - expected[index].y) < 0.001, `corner ${index + 1} y`);
    });
});

test('resizing handles preserves their perspective shape', () => {
    const geometry = loadPerspectiveMath();
    const corners = [{x: -50, y: -40}, {x: 50, y: -30}, {x: 65, y: 45}, {x: -45, y: 55}];
    const resized = geometry.resizeCorners(corners, Math.hypot(100, 10) * 2);

    resized.forEach((point, index) => {
        assert.ok(Math.abs(point.x - corners[index].x * 2) < 0.001, `corner ${index + 1} x`);
        assert.ok(Math.abs(point.y - corners[index].y * 2) < 0.001, `corner ${index + 1} y`);
    });
});

test('rotating handles changes the top edge to the requested angle', () => {
    const geometry = loadPerspectiveMath();
    const corners = [{x: -100, y: -50}, {x: 100, y: -50}, {x: 100, y: 50}, {x: -100, y: 50}];
    const rotated = geometry.rotateCorners(corners, 90);

    assert.ok(Math.abs(rotated[0].x - 50) < 0.001);
    assert.ok(Math.abs(rotated[0].y + 100) < 0.001);
    assert.ok(Math.abs(rotated[1].x - 50) < 0.001);
    assert.ok(Math.abs(rotated[1].y - 100) < 0.001);
});

test('content bounds crop empty editor space before map projection', () => {
    const geometry = loadPerspectiveMath();
    const viewBox = geometry.contentViewBox(
        {x: 0, y: 0, width: 3000, height: 900},
        {left: 100, top: 50, width: 600, height: 180},
        [
            {left: 220, top: 70, right: 460, bottom: 150},
            {left: 400, top: 130, right: 580, bottom: 210},
        ],
        30,
    );

    assert.equal(viewBox.x, 570);
    assert.equal(viewBox.y, 70);
    assert.equal(viewBox.width, 1860);
    assert.equal(viewBox.height, 760);
});

test('calibration opens close enough to position individual roof corners', () => {
    const geometry = loadPerspectiveMath();
    assert.equal(geometry.previewZoom(4, 5), 6);
    assert.equal(geometry.previewZoom(6, 5), 6);
});

test('horizontal editor expands its coordinate space to use the full tall viewport', () => {
    const geometry = loadPerspectiveMath();
    const expanded = geometry.workspaceViewBox(
        {x: 0, y: 0, width: 3785, height: 1140},
        815,
        900,
    );

    assert.equal(JSON.stringify(expanded), JSON.stringify({x: 0, y: 0, width: 3785, height: 4180}));
    assert.equal(
        JSON.stringify(geometry.workspaceViewBox({x: 0, y: 0, width: 3785, height: 1140}, 1200, 300)),
        JSON.stringify({x: 0, y: 0, width: 3785, height: 1140}),
    );
});

test('server layout wins over the browser backup and browser data remains a fallback', () => {
    const geometry = loadPerspectiveMath();
    const server = {layers: {'number:1': {x: 640, y: 810}}};
    const browser = {layers: {'number:1': {x: 120, y: 120}}};

    assert.equal(JSON.stringify(geometry.preferredStoredLayout(server, browser)), JSON.stringify(server));
    assert.equal(JSON.stringify(geometry.preferredStoredLayout(null, browser)), JSON.stringify(browser));
});

test('saved map placement restores the viewport around the saved overlay', () => {
    const geometry = loadPerspectiveMath();
    const view = geometry.restoreView(
        {lat: 83.84586583418115, lng: -124.99729956675343, zoom: 8},
        [83.870432302679, -123.48460265359],
        8,
    );

    assert.equal(JSON.stringify(view), JSON.stringify({
        center: [83.84586583418115, -124.99729956675343],
        zoom: 8,
    }));
});

test('apartment preview uses the selected floor polygon instead of a first-floor slot', () => {
    const geometry = loadPerspectiveMath();
    const selected = {
        bbox: {minX: 460.5, minY: 585.5, maxX: 1066.5, maxY: 845, width: 606, height: 259.5},
        polygons: [[
            {x: 1026.5, y: 585.5},
            {x: 748, y: 585.5},
            {x: 748, y: 633},
            {x: 572.5, y: 633},
            {x: 572.5, y: 711.5},
            {x: 460.5, y: 711.5},
            {x: 460.5, y: 845},
            {x: 1026.5, y: 845},
        ]],
    };

    const preview = geometry.apartmentGeometry(selected);
    assert.equal(JSON.stringify(preview.polygons), JSON.stringify(selected.polygons));
    assert.equal(JSON.stringify(preview.center), JSON.stringify({x: 763.5, y: 715.25}));
});

test('direction arrows use the projected apartment center but are not perspective-warped', () => {
    const geometry = loadPerspectiveMath();
    const corners = [{x: 10, y: 20}, {x: 310, y: 5}, {x: 325, y: 205}, {x: 30, y: 225}];
    const matrix = geometry.matrixFromCorners(340, 220, corners);
    const origin = {x: 215, y: 92};

    assert.equal(
        JSON.stringify(geometry.directionOrigin(matrix, origin)),
        JSON.stringify(geometry.projectPoint(matrix, origin)),
    );
});

test('view cone starts at the wall midpoint and opens along the projected wall normal', () => {
    const geometry = loadPerspectiveMath();
    const matrix = geometry.matrixFromCorners(340, 220, [
        {x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220},
    ]);
    const cone = geometry.viewCone(matrix, {x: 100, y: 80}, {x: 100, y: 60}, 70, 28);

    assert.equal(JSON.stringify(cone.start), JSON.stringify({x: 100, y: 80}));
    assert.equal(JSON.stringify(cone.left), JSON.stringify({x: 72, y: 10}));
    assert.equal(JSON.stringify(cone.right), JSON.stringify({x: 128, y: 10}));
});

test('admin floor offset uses the global physical floor number', () => {
    const geometry = loadPerspectiveMath();

    // the whole wall: plinth 0.6 m + 8 floors × 3.1 m + parapet 1.0 m; a flat is drawn at its floor
    const wall = 0.6 + 8 * 3.1 + 1.0;
    const measured = geometry.floorOffset(8, {x: 2, y: 10}, {x: 10, y: 170}, 8);
    const fallback = geometry.floorOffset(1, {x: 2, y: 10}, {x: 10, y: 170}, 8);
    assert.ok(Math.abs(measured.x - 8 * (wall - (0.6 + 7 * 3.1)) / wall) < 1e-9);
    assert.ok(Math.abs(measured.y - 160 * (wall - (0.6 + 7 * 3.1)) / wall) < 1e-9);
    assert.ok(Math.abs(fallback.x - 8 * (wall - 0.6) / wall) < 1e-9);
    assert.ok(Math.abs(fallback.y - 160 * (wall - 0.6) / wall) < 1e-9);
});

test('admin draws every entrance on one ground: its ground a whole reference wall down, its roof lower by its height', () => {
    const geometry = loadPerspectiveMath();
    const wall = 0.6 + 8 * 3.1 + 1.0;
    const ground = geometry.heightOffset(0, {x: 0, y: 0}, {x: 0, y: 160}, 8, 6);
    const roof = geometry.heightOffset(0.6 + 6 * 3.1 + 1.0, {x: 0, y: 0}, {x: 0, y: 160}, 8, 6);

    assert.ok(Math.abs(ground.y - 160) < 1e-9);
    assert.ok(Math.abs(roof.y - 160 * (wall - (0.6 + 6 * 3.1 + 1.0)) / wall) < 1e-9);
    assert.equal(typeof geometry.windowSeen, 'function');
    assert.equal(geometry.windowSeen({x: 0, y: 0}, {x: 0, y: -1}, 5, 20, 'number:1', [], {x: 0, y: 8}), false);
    assert.equal(geometry.windowSeen({x: 0, y: 0}, {x: 0, y: 1}, 5, 20, 'number:1', [], {x: 0, y: 8}), true);
});

test('admin marks the windows of every floor of the measured entrance on the height line', () => {
    const geometry = loadPerspectiveMath();
    const marks = geometry.floorWindowMarks({x: 2, y: 10}, {x: 10, y: 170}, 8);

    assert.equal(marks.length, 8);
    assert.deepEqual(JSON.parse(JSON.stringify(marks.map(mark => mark.floor))), [8, 7, 6, 5, 4, 3, 2, 1]);
    const top = geometry.heightOffset(0.6 + 7 * 3.1 + 1.5, {x: 2, y: 10}, {x: 10, y: 170}, 8);
    assert.ok(Math.abs(marks[0].y - (10 + top.y)) < 1e-9);
    assert.ok(Math.abs((marks[7].y - marks[6].y) - 160 * 3.1 / (0.6 + 8 * 3.1 + 1.0)) < 1e-9);
});

test('admin carries a floor drawn at another scale into its entrance source drawing', () => {
    const geometry = loadPerspectiveMath();
    const source = {alignment: {scale: 1, x: 0, y: 0, fitted: false}};
    const smaller = {alignment: {scale: 1.25, x: -150, y: -200, fitted: true}};

    const plain = (value) => JSON.parse(JSON.stringify(value));
    assert.deepEqual(plain(geometry.sourceFloorPoint(source, smaller, {x: 200, y: 400})), {x: 100, y: 300});
    assert.deepEqual(plain(geometry.sourceFloorPoint(source, source, {x: 200, y: 400})), {x: 200, y: 400});
    assert.deepEqual(plain(geometry.sourceFloorPoint(source, {}, {x: 200, y: 400})), {x: 200, y: 400});
    assert.deepEqual(
        plain(geometry.sourceFloorPoint({alignment: {scale: 2, x: 10, y: 0}}, {alignment: {scale: 1, x: 0, y: 0}}, {x: 30, y: 40})),
        {x: 10, y: 20}
    );

    const layers = geometry.floorPolygonLayersAtLevel([{
        entranceKey: 'number:1',
        floors: [{floorNumber: 7, ...smaller, preview: {apartments: [{polygons: [[{x: 200, y: 400}, {x: 240, y: 400}, {x: 240, y: 440}]]}]}}],
    }], 7, (entranceKey, point) => point, {'number:1': source});
    assert.deepEqual(plain(layers[0].polygons[0][0]), {x: 100, y: 300});
});

test('admin preview projects a closed building volume for cone occlusion', () => {
    const geometry = loadPerspectiveMath();
    assert.equal(typeof geometry.projectVolume, 'function');

    const matrix = geometry.matrixFromCorners(340, 220, [
        {x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220},
    ]);
    const volume = geometry.projectVolume(matrix, [[
        {x: 20, y: 30}, {x: 120, y: 30}, {x: 120, y: 90}, {x: 20, y: 90},
    ]], {x: 5, y: 80});

    assert.equal(volume.length, 6);
    assert.equal(JSON.stringify(volume[1]), JSON.stringify([
        {x: 25, y: 110}, {x: 125, y: 110}, {x: 125, y: 170}, {x: 25, y: 170},
    ]));
});

test('admin occlusion follows the selected floor slice instead of projected wall faces', () => {
    const geometry = loadPerspectiveMath();
    assert.equal(typeof geometry.projectSlice, 'function');
    const matrix = geometry.matrixFromCorners(340, 220, [
        {x: 0, y: 0}, {x: 340, y: 0}, {x: 340, y: 220}, {x: 0, y: 220},
    ]);
    const slice = geometry.projectSlice(matrix, [[
        {x: 20, y: 30}, {x: 120, y: 30}, {x: 120, y: 90}, {x: 20, y: 90},
    ]], {x: 5, y: 40});

    assert.equal(slice.length, 1);
    assert.equal(JSON.stringify(slice[0]), JSON.stringify([
        {x: 25, y: 70}, {x: 125, y: 70}, {x: 125, y: 130}, {x: 25, y: 130},
    ]));
});

test('admin turns separated roof hits into one continuous hidden segment', () => {
    const geometry = loadPerspectiveMath();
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

test('admin building envelope includes the outer wall beyond apartment polygons', () => {
    const geometry = loadPerspectiveMath();
    const apartments = [[
        {x: 0, y: 0}, {x: 10, y: 0}, {x: 10, y: 10}, {x: 0, y: 10},
    ]];

    assert.equal(geometry.insideEnvelope({x: -8, y: 5}, apartments, 7), false);
    assert.equal(geometry.insideEnvelope({x: -8, y: 5}, apartments, 8), true);
});

test('admin merges repeated windows on one facade into a single overview direction', () => {
    const geometry = loadPerspectiveMath();
    const merged = geometry.mergeDirections([
        {direction: 'W', midpoint: {x: 0, y: 50}, normal: {x: -1, y: 0}},
        {direction: 'N', midpoint: {x: 40, y: 0}, normal: {x: 0, y: -1}},
        {direction: 'N', midpoint: {x: 60, y: 0}, normal: {x: 0, y: -1}},
    ]);

    assert.equal(merged.length, 2);
    assert.equal(JSON.stringify(merged[1]), JSON.stringify({
        direction: 'N',
        midpoint: {x: 50, y: 0},
        normal: {x: 0, y: -1},
    }));
});

test('admin cone hidden by the building extends until its center emerges beyond the volume', () => {
    const geometry = loadPerspectiveMath();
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

test('admin preview preserves occluded cone directions as a dashed ghost layer', () => {
    const geometry = loadPerspectiveMath();
    assert.equal(typeof geometry.occludedConeLayers, 'function');

    const markup = geometry.occludedConeLayers({
        definitions: '<linearGradient id="cone"></linearGradient>',
        hiddenPaths: '<path d="M 0 0 L 6 6"></path>',
        visiblePaths: '<path d="M 6 6 L 10 10"></path>',
        origins: '<circle cx="0" cy="0"></circle>',
    });

    assert.match(markup, /class="wol-house-map-preview__view-cones-ghost" opacity="1" fill-opacity="0" stroke="#5f7f34" stroke-width="3\.5" stroke-dasharray="7 4" stroke-linecap="round"/);
    assert.match(markup, /class="wol-house-map-preview__view-cones-visible"/);
    assert.doesNotMatch(markup, /<mask|mask="url/);
    assert.match(markup, /<circle cx="0" cy="0"><\/circle><\/g>$/);
});

test('admin draws every entrance blocker slice at the windows of the flat above one ground', () => {
    const scriptPath = path.resolve(__dirname, '../../public/assets/admin/js/window-orientation-lab-house-svg.js');
    const source = fs.readFileSync(scriptPath, 'utf8');

    assert.match(source, /floorPolygonLayersAtLevel\(/);
    assert.match(source, /projectBuildingSlice\(matrix, layer\.polygons, offsetAt\(windowHeightOf\(apartment\.floorNumber\)\)\)/);
});


test('admin blockers use the exact physical floor and skip entrances absent at that level', () => {
    const geometry = loadPerspectiveMath();
    assert.equal(typeof geometry.floorPolygonsAtLevel, 'function');

    const entrances = [{
        entranceKey: 'number:1',
        floors: [
            {floorNumber: 1, preview: {apartments: [{polygons: [[{x: 1, y: 1}, {x: 2, y: 1}, {x: 2, y: 2}]]}]}},
            {floorNumber: 3, preview: {apartments: [{polygons: [[{x: 31, y: 1}, {x: 32, y: 1}, {x: 32, y: 2}]]}]}},
        ],
    }, {
        entranceKey: 'number:2',
        floors: [
            {floorNumber: 3, preview: {apartments: [{polygons: [[{x: 33, y: 1}, {x: 34, y: 1}, {x: 34, y: 2}]]}]}},
        ],
    }, {
        entranceKey: 'number:3',
        floors: [
            {floorNumber: 1, preview: {apartments: [{polygons: [[{x: 99, y: 1}, {x: 100, y: 1}, {x: 100, y: 2}]]}]}},
        ],
    }];

    const polygons = geometry.floorPolygonsAtLevel(entrances, 3, (entranceKey, point) => ({
        x: point.x,
        y: point.y,
        entranceKey,
    }));

    assert.equal(polygons.length, 2);
    assert.equal(polygons[0][0].x, 31);
    assert.equal(polygons[1][0].x, 33);
    assert.equal(polygons.some(polygon => polygon[0].x === 1 || polygon[0].x === 99), false);
});

test('admin keeps selected-floor blockers grouped by entrance height', () => {
    const geometry = loadPerspectiveMath();
    assert.equal(typeof geometry.floorPolygonLayersAtLevel, 'function');

    const polygon = (x) => ({preview: {apartments: [{polygons: [[
        {x, y: 1}, {x: x + 1, y: 1}, {x: x + 1, y: 2},
    ]]}]}});
    const entrances = [{
        entranceKey: 'number:1',
        floors: [{floorNumber: 6, ...polygon(16)}, {floorNumber: 8, ...polygon(18)}],
    }, {
        entranceKey: 'number:2',
        floors: [{floorNumber: 6, ...polygon(26)}],
    }, {
        entranceKey: 'number:3',
        floors: [{floorNumber: 6, ...polygon(36)}, {floorNumber: 7, ...polygon(37)}],
    }];

    const layers = geometry.floorPolygonLayersAtLevel(entrances, 6, (entranceKey, point) => ({
        x: point.x,
        y: point.y,
        entranceKey,
    }));

    assert.deepEqual(
        JSON.parse(JSON.stringify(layers.map(layer => ({
            entranceKey: layer.entranceKey,
            topFloorNumber: layer.topFloorNumber,
            firstX: layer.polygons[0][0].x,
        })))),
        [
            {entranceKey: 'number:1', topFloorNumber: 8, firstX: 16},
            {entranceKey: 'number:2', topFloorNumber: 6, firstX: 26},
            {entranceKey: 'number:3', topFloorNumber: 7, firstX: 36},
        ]
    );
});

test('admin preview anchors the selected apartment with the measured scale on the roof of its own entrance', () => {
    const scriptPath = path.resolve(__dirname, '../../public/assets/admin/js/window-orientation-lab-house-svg.js');
    const source = fs.readFileSync(scriptPath, 'utf8');

    assert.match(source, /floorLevelOffset\(\s*activeApartment\.floorNumber,[\s\S]*?houseTopFloorNumber,\s*activeApartment\.topFloorNumber\s*\)/);
});

test('admin preview cuts an apartment along its entrance outline the same way as the public page', () => {
    const geometry = loadPerspectiveMath();
    const block = (x, y, w, h) => [{x, y}, {x: x + w, y}, {x: x + w, y: y + h}, {x, y: y + h}];
    const outline = geometry.bodyOutline([block(0, 0, 40, 100), block(46, 0, 54, 100)]);
    assert.equal(outline.length, 1);
    const xs = outline[0].map((point) => point.x);
    assert.ok(Math.abs(Math.min(...xs)) < 1 && Math.abs(Math.max(...xs) - 100) < 1);
    assert.ok(Math.abs(geometry.visibleShare([block(0, 0, 10, 10)], [block(-5, -5, 20, 20)], [block(-5, -5, 10, 20)]) - .5) < .05);
    assert.equal(geometry.cutMarkup('wol-cut-1', [block(0, 0, 10, 10)], []).open, '<g clip-path="url(#wol-cut-1-body)">');
});

test('house schemes put every floor on the level of its number', () => {
    const geometry = loadPerspectiveMath();
    const ids = (floors) => Array.from(floors || [], (floor) => floor.id);
    // 7.16, entrance 2: no flats on the 1st floor (a commercial one), floors 2-7 stand on levels 2-7
    const second = geometry.floorLevels({floors: [2, 3, 4, 5, 6, 7].map((number) => ({id: 700 + number, floorNumber: number}))});
    assert.equal(second.top, 7);
    assert.equal(second.levels[1], undefined);
    assert.deepEqual(ids(second.levels[2]), [702]);
    assert.deepEqual(ids(second.levels[7]), [707]);
    // two floors of one entrance with one number share that level, the level they left stays empty
    const clash = geometry.floorLevels({floors: [{id: 1, floorNumber: 1}, {id: 2, floorNumber: 2}, {id: 4, floorNumber: 4}, {id: 3, floorNumber: 4}]});
    assert.equal(clash.top, 4);
    assert.equal(clash.levels[3], undefined);
    assert.deepEqual(ids(clash.levels[4]), [3, 4]);
    // a floor without a number goes above the numbered ones
    const loose = geometry.floorLevels({floors: [{id: 5, floorNumber: 1}, {id: 6, floorNumber: null}]});
    assert.equal(loose.top, 2);
    assert.deepEqual(ids(loose.levels[2]), [6]);
});
