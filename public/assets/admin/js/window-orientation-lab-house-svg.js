(function () {
    'use strict';

    const instances = new WeakMap();
    const SVG_NS = 'http://www.w3.org/2000/svg';
    let leafletPromise = null;

    function solveLinearSystem(matrix, vector) {
        const size = vector.length;
        const rows = matrix.map(function (row, index) { return row.slice().concat([vector[index]]); });
        for (let column = 0; column < size; column += 1) {
            let pivot = column;
            for (let row = column + 1; row < size; row += 1) {
                if (Math.abs(rows[row][column]) > Math.abs(rows[pivot][column])) pivot = row;
            }
            if (Math.abs(rows[pivot][column]) < 1e-10) return null;
            if (pivot !== column) [rows[column], rows[pivot]] = [rows[pivot], rows[column]];
            const divisor = rows[column][column];
            for (let value = column; value <= size; value += 1) rows[column][value] /= divisor;
            for (let row = 0; row < size; row += 1) {
                if (row === column) continue;
                const factor = rows[row][column];
                for (let value = column; value <= size; value += 1) rows[row][value] -= factor * rows[column][value];
            }
        }
        return rows.map(function (row) { return row[size]; });
    }

    function perspectiveMatrixFromCorners(width, height, corners) {
        if (!Number.isFinite(width) || !Number.isFinite(height) || width <= 0 || height <= 0 || !Array.isArray(corners) || corners.length !== 4) return null;
        const source = [{x: 0, y: 0}, {x: width, y: 0}, {x: width, y: height}, {x: 0, y: height}];
        const equations = [];
        const values = [];
        source.forEach(function (point, index) {
            const target = corners[index];
            if (!target || !Number.isFinite(target.x) || !Number.isFinite(target.y)) return;
            equations.push([point.x, point.y, 1, 0, 0, 0, -target.x * point.x, -target.x * point.y]);
            values.push(target.x);
            equations.push([0, 0, 0, point.x, point.y, 1, -target.y * point.x, -target.y * point.y]);
            values.push(target.y);
        });
        if (equations.length !== 8) return null;
        const solution = solveLinearSystem(equations, values);
        if (!solution) return null;
        return [
            solution[0], solution[3], 0, solution[6],
            solution[1], solution[4], 0, solution[7],
            0, 0, 1, 0,
            solution[2], solution[5], 0, 1,
        ];
    }

    function projectPerspectivePoint(matrix, point) {
        const denominator = matrix[3] * point.x + matrix[7] * point.y + matrix[15];
        return {
            x: (matrix[0] * point.x + matrix[4] * point.y + matrix[12]) / denominator,
            y: (matrix[1] * point.x + matrix[5] * point.y + matrix[13]) / denominator,
        };
    }

    function defaultPerspectiveCorners(width, height, targetWidth, rotation) {
        const scale = targetWidth / width;
        const halfWidth = width * scale / 2;
        const halfHeight = height * scale / 2;
        const radians = rotation * Math.PI / 180;
        const cosine = Math.cos(radians);
        const sine = Math.sin(radians);
        return [
            {x: -halfWidth, y: -halfHeight},
            {x: halfWidth, y: -halfHeight},
            {x: halfWidth, y: halfHeight},
            {x: -halfWidth, y: halfHeight},
        ].map(function (point) {
            return {
                x: point.x * cosine - point.y * sine,
                y: point.x * sine + point.y * cosine,
            };
        });
    }

    function perspectiveTopEdgeAngle(corners) {
        return Math.atan2(corners[1].y - corners[0].y, corners[1].x - corners[0].x) * 180 / Math.PI;
    }

    function resizePerspectiveCorners(corners, targetWidth) {
        const currentWidth = Math.hypot(corners[1].x - corners[0].x, corners[1].y - corners[0].y);
        if (!Number.isFinite(targetWidth) || targetWidth <= 0 || currentWidth < 1e-6) return corners.map(function (point) { return {x: point.x, y: point.y}; });
        const scale = targetWidth / currentWidth;
        return corners.map(function (point) { return {x: point.x * scale, y: point.y * scale}; });
    }

    function rotatePerspectiveCorners(corners, targetAngle) {
        const radians = (targetAngle - perspectiveTopEdgeAngle(corners)) * Math.PI / 180;
        const cosine = Math.cos(radians);
        const sine = Math.sin(radians);
        return corners.map(function (point) {
            return {
                x: point.x * cosine - point.y * sine,
                y: point.x * sine + point.y * cosine,
            };
        });
    }

    function contentViewBoxFromRects(svgViewBox, svgRect, contentRects, padding) {
        if (!svgRect.width || !svgRect.height || !contentRects.length) return null;
        const scaleX = svgViewBox.width / svgRect.width;
        const scaleY = svgViewBox.height / svgRect.height;
        const left = Math.min.apply(null, contentRects.map(function (rect) { return rect.left; }));
        const top = Math.min.apply(null, contentRects.map(function (rect) { return rect.top; }));
        const right = Math.max.apply(null, contentRects.map(function (rect) { return rect.right; }));
        const bottom = Math.max.apply(null, contentRects.map(function (rect) { return rect.bottom; }));
        const inset = Number(padding) || 0;
        return {
            x: svgViewBox.x + (left - svgRect.left) * scaleX - inset,
            y: svgViewBox.y + (top - svgRect.top) * scaleY - inset,
            width: (right - left) * scaleX + inset * 2,
            height: (bottom - top) * scaleY + inset * 2,
        };
    }

    function calibrationPreviewZoom(initialZoom, nativeMaxZoom) {
        return Math.min(Number(nativeMaxZoom) + 2, Math.max(Number(initialZoom), Number(nativeMaxZoom) + 1));
    }

    function horizontalWorkspaceViewBox(viewBox, viewportWidth, viewportHeight) {
        const width = Number(viewportWidth);
        const height = Number(viewportHeight);
        if (!viewBox || !Number.isFinite(width) || !Number.isFinite(height) || width <= 0 || height <= 0) return viewBox;
        return {
            x: Number(viewBox.x),
            y: Number(viewBox.y),
            width: Number(viewBox.width),
            height: Math.max(Number(viewBox.height), Math.ceil(Number(viewBox.width) * height / width)),
        };
    }

    function preferredStoredLayout(serverValue, browserValue) {
        if (serverValue && typeof serverValue === 'object') return serverValue;
        if (browserValue && typeof browserValue === 'object') return browserValue;
        return null;
    }

    function restoredPlacementView(placement, defaultCenter, defaultZoom) {
        const lat = placement && Number.isFinite(Number(placement.lat)) ? Number(placement.lat) : Number(defaultCenter[0]);
        const lng = placement && Number.isFinite(Number(placement.lng)) ? Number(placement.lng) : Number(defaultCenter[1]);
        const zoom = placement && Number.isFinite(Number(placement.zoom)) ? Number(placement.zoom) : Number(defaultZoom);
        return {center: [lat, lng], zoom: zoom};
    }

    function selectedApartmentGeometry(apartment) {
        if (!apartment || !apartment.bbox || !Array.isArray(apartment.polygons)) return null;
        const minX = Number(apartment.bbox.minX);
        const minY = Number(apartment.bbox.minY);
        const maxX = Number(apartment.bbox.maxX);
        const maxY = Number(apartment.bbox.maxY);
        const polygons = apartment.polygons.filter(function (points) {
            return Array.isArray(points) && points.length >= 3 && points.every(function (point) {
                return point && Number.isFinite(Number(point.x)) && Number.isFinite(Number(point.y));
            });
        }).map(function (points) {
            return points.map(function (point) { return {x: Number(point.x), y: Number(point.y)}; });
        });
        if (!polygons.length || ![minX, minY, maxX, maxY].every(Number.isFinite)) return null;
        return {
            polygons: polygons,
            center: {x: (minX + maxX) / 2, y: (minY + maxY) / 2},
        };
    }

    function projectedDirectionOrigin(matrix, origin) {
        return matrix ? projectPerspectivePoint(matrix, origin) : {x: origin.x, y: origin.y};
    }

    // Heights, m. «Верх» → «Низ» spans the whole wall of the reference entrance: plinth, its floors, parapet. One ground:
    // the house plan is assembled as the house stands, the 4-point plane is the reference entrance's roof, and a point
    // h metres above the ground is drawn V * (H_ref - h) / H_ref lower whatever entrance it belongs to, so a lower
    // entrance's roof comes out lower by itself. A flat is drawn at its floor; its windows and view cones 1.5 m higher.
    const PLINTH_HEIGHT = 0.6;
    const STOREY_HEIGHT = 3.1;
    const PARAPET_HEIGHT = 1.0;
    const WINDOW_HEIGHT = 1.5;
    // a wall turned further than ~60° from the viewer shows on the picture as a sliver at most
    const WINDOW_FACING_MIN = .25;

    function roofHeightOf(floors) {
        return PLINTH_HEIGHT + Math.max(1, Number(floors) || 1) * STOREY_HEIGHT + PARAPET_HEIGHT;
    }

    function windowHeightOf(floorNumber) {
        return PLINTH_HEIGHT + (Math.max(1, Number(floorNumber) || 1) - 1) * STOREY_HEIGHT + WINDOW_HEIGHT;
    }

    // a flat's floor, metres above the ground
    function floorHeightOf(floorNumber) {
        return PLINTH_HEIGHT + (Math.max(1, Number(floorNumber) || 1) - 1) * STOREY_HEIGHT;
    }

    // Flats are drawn at even steps from the first floor's floor to the roof: the top floor lies on the roof, the first
    // one at its floor, the floors between share the height evenly (the step is longer than a storey). The view cones
    // still leave from each floor's real windows. false: every flat at its own floor again.
    const EVEN_FLOOR_STEPS = true;

    function drawHeightOf(floorNumber, topFloorNumber) {
        const top = Math.max(1, Number(topFloorNumber) || 1);
        const floor = Math.min(top, Math.max(1, Number(floorNumber) || 1));
        if (floor >= top) return roofHeightOf(top);
        if (!EVEN_FLOOR_STEPS) return floorHeightOf(floor);
        return floorHeightOf(1) + (floor - 1) * (roofHeightOf(top) - floorHeightOf(1)) / (top - 1);
    }

    // one ground: the same height is drawn at the same offset in every entrance (roofFloorNumber is not used any more)
    function heightLevelOffset(height, heightTop, heightBottom, heightReferenceFloorNumber) {
        const reference = roofHeightOf(Math.max(1, Number(heightReferenceFloorNumber) || 1));
        const ratio = (reference - Number(height || 0)) / reference;
        return {
            x: (Number(heightBottom.x || 0) - Number(heightTop.x || 0)) * ratio,
            y: (Number(heightBottom.y || 0) - Number(heightTop.y || 0)) * ratio,
        };
    }

    function floorLevelOffset(floorNumber, heightTop, heightBottom, heightReferenceFloorNumber, roofFloorNumber) {
        const heightFloors = Math.max(1, Number(heightReferenceFloorNumber) || 1);
        const roofFloors = Math.max(1, Number(roofFloorNumber) || heightFloors);
        const floor = Math.min(roofFloors, Math.max(1, Number(floorNumber) || 1));
        return heightLevelOffset(floorHeightOf(floor), heightTop, heightBottom, heightFloors);
    }

    // the windows of the reference entrance's floors on the «Верх» → «Низ» line, from the top
    function floorWindowMarks(heightTop, heightBottom, heightReferenceFloorNumber) {
        const floors = Math.max(1, Number(heightReferenceFloorNumber) || 1);
        const marks = [];
        for (let floor = floors; floor >= 1; floor -= 1) {
            const offset = heightLevelOffset(windowHeightOf(floor), heightTop, heightBottom, floors);
            marks.push({floor: floor, x: Number(heightTop.x || 0) + offset.x, y: Number(heightTop.y || 0) + offset.y});
        }
        return marks;
    }

    function floorTransform(floor) {
        const value = floor && floor.alignment;
        if (!value || ![value.scale, value.x, value.y].every(function (item) { return Number.isFinite(Number(item)); }) || Number(value.scale) <= 0) return null;
        return {scale: Number(value.scale), x: Number(value.x), y: Number(value.y)};
    }

    // a point of a floor's drawing in the drawing of its entrance's source floor (the one the house plan is assembled
    // from): the site draws some floors at another scale or shifted, the server fits each onto the typical floor
    function sourceFloorPoint(sourceFloor, floor, point) {
        const level = floorTransform(floor);
        const source = floorTransform(sourceFloor);
        if (!point || !level || !source || sourceFloor === floor) return point;
        return {
            x: (Number(point.x) * level.scale + level.x - source.x) / source.scale,
            y: (Number(point.y) * level.scale + level.y - source.y) / source.scale,
        };
    }

    function viewConeGeometry(matrix, wallOrigin, wallNormalPoint, length, halfWidth) {
        const start = projectedDirectionOrigin(matrix, wallOrigin);
        const toward = projectedDirectionOrigin(matrix, wallNormalPoint);
        const dx = toward.x - start.x;
        const dy = toward.y - start.y;
        const magnitude = Math.hypot(dx, dy);
        if (!Number.isFinite(magnitude) || magnitude < 1e-6) return null;
        const unitX = dx / magnitude;
        const unitY = dy / magnitude;
        const end = {x: start.x + unitX * length, y: start.y + unitY * length};
        const perpendicularX = -unitY;
        const perpendicularY = unitX;
        return {
            start: start,
            end: end,
            left: {x: end.x - perpendicularX * halfWidth, y: end.y - perpendicularY * halfWidth},
            right: {x: end.x + perpendicularX * halfWidth, y: end.y + perpendicularY * halfWidth},
        };
    }

    function projectBuildingVolume(matrix, polygons, groundOffset) {
        const offsetX = Number(groundOffset && groundOffset.x || 0);
        const offsetY = Number(groundOffset && groundOffset.y || 0);
        const surfaces = [];

        (polygons || []).forEach(function (polygon) {
            if (!Array.isArray(polygon) || polygon.length < 3) return;
            const roof = polygon.map(function (point) { return projectPerspectivePoint(matrix, point); });
            const base = roof.map(function (point) {
                return {x: point.x + offsetX, y: point.y + offsetY};
            });
            surfaces.push(roof, base);
            roof.forEach(function (point, index) {
                const next = (index + 1) % roof.length;
                surfaces.push([point, roof[next], base[next], base[index]]);
            });
        });

        return surfaces;
    }

    function projectBuildingSlice(matrix, polygons, floorOffset) {
        const offsetX = Number(floorOffset && floorOffset.x || 0);
        const offsetY = Number(floorOffset && floorOffset.y || 0);
        return (polygons || []).map(function (polygon) {
            if (!Array.isArray(polygon) || polygon.length < 3) return null;
            return polygon.map(function (point) {
                const projected = projectPerspectivePoint(matrix, point);
                return {x: projected.x + offsetX, y: projected.y + offsetY};
            });
        }).filter(Boolean);
    }

    function pointInsidePolygon(point, polygon) {
        let inside = false;
        for (let index = 0, previous = polygon.length - 1; index < polygon.length; previous = index++) {
            const currentPoint = polygon[index];
            const previousPoint = polygon[previous];
            const crosses = (currentPoint.y > point.y) !== (previousPoint.y > point.y) &&
                point.x < (previousPoint.x - currentPoint.x) * (point.y - currentPoint.y) /
                (previousPoint.y - currentPoint.y) + currentPoint.x;
            if (crosses) inside = !inside;
        }
        return inside;
    }

    function pointToSegmentDistance(point, start, end) {
        const dx = end.x - start.x;
        const dy = end.y - start.y;
        const lengthSquared = dx * dx + dy * dy;
        if (lengthSquared < 1e-9) return Math.hypot(point.x - start.x, point.y - start.y);
        const ratio = Math.max(0, Math.min(1,
            ((point.x - start.x) * dx + (point.y - start.y) * dy) / lengthSquared
        ));
        return Math.hypot(
            point.x - (start.x + dx * ratio),
            point.y - (start.y + dy * ratio)
        );
    }

    function pointInsideBuildingEnvelope(point, polygons, margin) {
        const envelope = Math.max(0, Number(margin) || 0);
        return (polygons || []).some(function (polygon) {
            if (!Array.isArray(polygon) || polygon.length < 3) return false;
            if (pointInsidePolygon(point, polygon)) return true;
            if (!envelope) return false;
            return polygon.some(function (start, index) {
                const end = polygon[(index + 1) % polygon.length];
                return pointToSegmentDistance(point, start, end) <= envelope;
            });
        });
    }

    function viewConeLastOccludedRatio(cone, polygons, margin) {
        if (!cone || !cone.start || !cone.end) return 0;
        const distance = Math.hypot(cone.end.x - cone.start.x, cone.end.y - cone.start.y);
        const steps = Math.max(1, Math.ceil(distance));
        let lastInside = -1;

        for (let step = 1; step <= steps; step += 1) {
            const ratio = step / steps;
            const point = {
                x: cone.start.x + (cone.end.x - cone.start.x) * ratio,
                y: cone.start.y + (cone.end.y - cone.start.y) * ratio,
            };
            if (pointInsideBuildingEnvelope(point, polygons, margin)) lastInside = step;
        }

        return lastInside < 0 ? 0 : Math.min(1, (lastInside + 1) / steps);
    }

    function interpolatePoint(start, end, ratio) {
        return {
            x: start.x + (end.x - start.x) * ratio,
            y: start.y + (end.y - start.y) * ratio,
        };
    }

    function viewConePath(cone) {
        return 'M ' + cone.start.x.toFixed(2) + ' ' + cone.start.y.toFixed(2) +
            ' L ' + cone.left.x.toFixed(2) + ' ' + cone.left.y.toFixed(2) +
            ' Q ' + (cone.end.x + (cone.end.x - cone.start.x) * .12).toFixed(2) + ' ' + (cone.end.y + (cone.end.y - cone.start.y) * .12).toFixed(2) +
            ' ' + cone.right.x.toFixed(2) + ' ' + cone.right.y.toFixed(2) + ' Z';
    }

    function splitViewConePaths(cone, occludedRatio) {
        const ratio = Math.max(0, Math.min(1, Number(occludedRatio) || 0));
        if (ratio <= 0) return {hidden: '', visible: viewConePath(cone)};
        if (ratio >= 1) return {hidden: viewConePath(cone), visible: ''};
        const cutEnd = interpolatePoint(cone.start, cone.end, ratio);
        const cutLeft = interpolatePoint(cone.start, cone.left, ratio);
        const cutRight = interpolatePoint(cone.start, cone.right, ratio);
        const hidden = viewConePath({start: cone.start, end: cutEnd, left: cutLeft, right: cutRight});
        const visible = 'M ' + cutLeft.x.toFixed(2) + ' ' + cutLeft.y.toFixed(2) +
            ' L ' + cone.left.x.toFixed(2) + ' ' + cone.left.y.toFixed(2) +
            ' Q ' + (cone.end.x + (cone.end.x - cone.start.x) * .12).toFixed(2) + ' ' + (cone.end.y + (cone.end.y - cone.start.y) * .12).toFixed(2) +
            ' ' + cone.right.x.toFixed(2) + ' ' + cone.right.y.toFixed(2) +
            ' L ' + cutRight.x.toFixed(2) + ' ' + cutRight.y.toFixed(2) + ' Z';
        return {hidden: hidden, visible: visible};
    }

    function mergeViewDirections(directions) {
        const groups = [];
        (directions || []).forEach(function (item) {
            const midpoint = item && item.midpoint;
            const normal = item && item.normal;
            if (!midpoint || !normal) return;
            const normalX = Number(normal.x);
            const normalY = Number(normal.y);
            const magnitude = Math.hypot(normalX, normalY);
            if (!Number.isFinite(magnitude) || magnitude < 1e-6) return;
            const unitX = normalX / magnitude;
            const unitY = normalY / magnitude;
            const direction = String(item.direction || '');
            let group = groups.find(function (candidate) {
                if (direction && candidate.direction) return direction === candidate.direction;
                if (direction || candidate.direction) return false;
                const candidateMagnitude = Math.hypot(candidate.unitX, candidate.unitY) || 1;
                return (candidate.unitX / candidateMagnitude) * unitX + (candidate.unitY / candidateMagnitude) * unitY > .985;
            });
            if (!group) {
                group = {direction: direction, midpointX: 0, midpointY: 0, unitX: 0, unitY: 0, count: 0, visible: null};
                groups.push(group);
            }
            group.midpointX += Number(midpoint.x);
            group.midpointY += Number(midpoint.y);
            group.unitX += unitX;
            group.unitY += unitY;
            group.count += 1;
            if (typeof item.visible === 'boolean') group.visible = group.visible === true || item.visible;
        });

        return groups.map(function (group) {
            const magnitude = Math.hypot(group.unitX, group.unitY) || 1;
            const merged = {
                direction: group.direction,
                midpoint: {
                    x: group.midpointX / group.count,
                    y: group.midpointY / group.count,
                },
                normal: {
                    x: group.unitX / magnitude,
                    y: group.unitY / magnitude,
                },
            };
            if (group.visible !== null) merged.visible = group.visible;
            return merged;
        });
    }

    function distanceToPolygonEdges(point, polygon) {
        return polygon.reduce(function (nearest, start, index) {
            return Math.min(nearest, pointToSegmentDistance(point, start, polygon[(index + 1) % polygon.length]));
        }, Infinity);
    }

    // Is a window seen from where the generalplan picture was drawn? On the picture an entrance is its plan on the
    // 4-point plane (its roof) swept down to the ground, nearer parts drawn over farther ones. A window is hidden when
    // its wall faces away from the viewer, or when a part of the house higher than the window is drawn over it.
    // windowPoint and the footprints are on the 4-point plane (screen px), windowNormal is the wall's outward normal
    // on screen, metreVector is the screen shift of one metre down, heights are metres from the ground.
    // An apartment is drawn on the picture only where the picture can show it: inside its own entrance and not under
    // a higher entrance drawn over it. Less than this share left and it is drawn as a plan on its entrance's roof.
    const VISIBLE_SHARE_MIN = .35;
    // a neighbouring house (its contour is drawn by hand) sends a flat to the roof only when it hides all of it
    const NEIGHBOUR_SHARE_MIN = .02;

    // The outline of one entrance on its plan: the apartments of its typical floor rasterised, the corridors and the
    // stairwell between them closed up (by about a twentieth of the plan's size), inner holes filled, the outer edge
    // traced. Balconies stay inside; first-floor terraces and floors drawn shifted stick out of it and get cut along
    // it. The points must be in one undistorted system (a floor's drawing), the outline comes back in it.
    function bodyOutline(polygons) {
        const shapes = (polygons || []).filter(function (polygon) {
            return Array.isArray(polygon) && polygon.length >= 3;
        }).map(function (polygon) {
            return polygon.map(function (point) { return {x: Number(point.x), y: Number(point.y)}; });
        });
        const points = shapes.flat().filter(function (point) { return Number.isFinite(point.x) && Number.isFinite(point.y); });
        if (!points.length) return [];
        let minX = Math.min.apply(null, points.map(function (point) { return point.x; }));
        let minY = Math.min.apply(null, points.map(function (point) { return point.y; }));
        const maxX = Math.max.apply(null, points.map(function (point) { return point.x; }));
        const maxY = Math.max.apply(null, points.map(function (point) { return point.y; }));
        const diagonal = Math.hypot(maxX - minX, maxY - minY);
        if (!(diagonal > 0)) return [];
        const step = diagonal / 240;
        const radius = Math.max(1, Math.round(diagonal * .045 / step));
        const pad = radius + 2;
        minX -= pad * step;
        minY -= pad * step;
        const width = Math.ceil((maxX - minX) / step) + pad + 1;
        const height = Math.ceil((maxY - minY) / step) + pad + 1;
        let grid = new Uint8Array(width * height);

        shapes.forEach(function (polygon) {
            for (let row = 0; row < height; row += 1) {
                const y = minY + (row + .5) * step;
                const crossings = [];
                for (let index = 0, previous = polygon.length - 1; index < polygon.length; previous = index++) {
                    const a = polygon[index];
                    const b = polygon[previous];
                    if ((a.y > y) !== (b.y > y)) crossings.push(a.x + (y - a.y) * (b.x - a.x) / (b.y - a.y));
                }
                crossings.sort(function (left, right) { return left - right; });
                for (let index = 0; index + 1 < crossings.length; index += 2) {
                    const from = Math.max(0, Math.ceil((crossings[index] - minX) / step - .5));
                    const to = Math.min(width - 1, Math.floor((crossings[index + 1] - minX) / step - .5));
                    for (let column = from; column <= to; column += 1) grid[row * width + column] = 1;
                }
            }
        });

        // closing: grow by the radius, then shrink back (a square, one direction at a time)
        const pass = function (source, horizontal, grow) {
            const result = new Uint8Array(source.length);
            for (let row = 0; row < height; row += 1) {
                for (let column = 0; column < width; column += 1) {
                    let value = grow ? 0 : 1;
                    for (let shift = -radius; shift <= radius; shift += 1) {
                        const x = horizontal ? column + shift : column;
                        const y = horizontal ? row : row + shift;
                        const cell = x < 0 || y < 0 || x >= width || y >= height ? 0 : source[y * width + x];
                        if (grow ? cell : !cell) {
                            value = grow ? 1 : 0;
                            break;
                        }
                    }
                    result[row * width + column] = value;
                }
            }
            return result;
        };
        grid = pass(pass(grid, true, true), false, true);
        grid = pass(pass(grid, true, false), false, false);

        // holes: whatever empty cell the border cannot reach is inside
        const outside = new Uint8Array(grid.length);
        const stack = [];
        for (let column = 0; column < width; column += 1) stack.push(column, (height - 1) * width + column);
        for (let row = 0; row < height; row += 1) stack.push(row * width, row * width + width - 1);
        while (stack.length) {
            const index = stack.pop();
            if (outside[index] || grid[index]) continue;
            outside[index] = 1;
            const column = index % width;
            if (column > 0) stack.push(index - 1);
            if (column < width - 1) stack.push(index + 1);
            if (index >= width) stack.push(index - width);
            if (index < grid.length - width) stack.push(index + width);
        }

        // the outer edges, clockwise on screen: every side of a filled cell facing an empty one, chained corner to
        // corner; where two loops touch at a corner the right turn keeps them apart
        const filled = function (column, row) {
            return column >= 0 && row >= 0 && column < width && row < height && !outside[row * width + column];
        };
        const edges = [];
        const outgoing = new Map();
        const addEdge = function (x1, y1, x2, y2) {
            const key = x1 + ',' + y1;
            if (!outgoing.has(key)) outgoing.set(key, []);
            outgoing.get(key).push(edges.length);
            edges.push({x1: x1, y1: y1, x2: x2, y2: y2, used: false});
        };
        for (let row = 0; row < height; row += 1) {
            for (let column = 0; column < width; column += 1) {
                if (!filled(column, row)) continue;
                if (!filled(column, row - 1)) addEdge(column, row, column + 1, row);
                if (!filled(column + 1, row)) addEdge(column + 1, row, column + 1, row + 1);
                if (!filled(column, row + 1)) addEdge(column + 1, row + 1, column, row + 1);
                if (!filled(column - 1, row)) addEdge(column, row + 1, column, row);
            }
        }
        const loops = [];
        edges.forEach(function (first) {
            if (first.used) return;
            const loop = [];
            let edge = first;
            while (edge && !edge.used) {
                edge.used = true;
                loop.push({x: edge.x1, y: edge.y1});
                const options = (outgoing.get(edge.x2 + ',' + edge.y2) || []).map(function (index) {
                    return edges[index];
                }).filter(function (item) { return !item.used; });
                const dx = edge.x2 - edge.x1;
                const dy = edge.y2 - edge.y1;
                edge = options.find(function (item) { return item.x2 - item.x1 === -dy && item.y2 - item.y1 === dx; }) || options[0];
            }
            if (loop.length >= 4) loops.push(loop);
        });

        return loops.map(function (loop) {
            return loop.filter(function (point, index) {
                const previous = loop[(index + loop.length - 1) % loop.length];
                const next = loop[(index + 1) % loop.length];
                return (point.x - previous.x) * (next.y - point.y) !== (point.y - previous.y) * (next.x - point.x);
            }).map(function (point) {
                return {x: minX + point.x * step, y: minY + point.y * step};
            });
        }).filter(function (loop) { return loop.length >= 3; });
    }

    // the share of the drawn apartment the picture can show there: inside its entrance, not under a cover
    function visibleShare(polygons, bodies, covers) {
        let total = 0;
        let seen = 0;
        (polygons || []).forEach(function (polygon) {
            if (!Array.isArray(polygon) || polygon.length < 3) return;
            const xs = polygon.map(function (point) { return point.x; });
            const ys = polygon.map(function (point) { return point.y; });
            const minX = Math.min.apply(null, xs);
            const maxX = Math.max.apply(null, xs);
            const minY = Math.min.apply(null, ys);
            const maxY = Math.max.apply(null, ys);
            const step = Math.max(.25, Math.max(maxX - minX, maxY - minY) / 30);
            for (let x = minX + step / 2; x < maxX; x += step) {
                for (let y = minY + step / 2; y < maxY; y += step) {
                    const point = {x: x, y: y};
                    if (!pointInsidePolygon(point, polygon)) continue;
                    total += 1;
                    const inside = !(bodies || []).length || bodies.some(function (body) {
                        return body.length >= 3 && pointInsidePolygon(point, body);
                    });
                    const covered = (covers || []).some(function (cover) {
                        return cover.length >= 3 && pointInsidePolygon(point, cover);
                    });
                    if (inside && !covered) seen += 1;
                }
            }
        });
        return total ? seen / total : 1;
    }

    // SVG for the cut: the entrance's outline as a clip, the covers as a mask
    function cutMarkup(id, bodies, covers) {
        const shape = function (points) {
            return '<polygon points="' + points.map(function (point) {
                return Number(point.x).toFixed(2) + ',' + Number(point.y).toFixed(2);
            }).join(' ') + '"></polygon>';
        };
        const area = ' x="-2000" y="-2000" width="8000" height="8000"';
        const clip = (bodies || []).filter(function (points) { return points.length >= 3; });
        const mask = (covers || []).filter(function (points) { return points.length >= 3; });
        return {
            definitions: (clip.length ? '<clipPath id="' + id + '-body">' + clip.map(shape).join('') + '</clipPath>' : '') +
                (mask.length ? '<mask id="' + id + '-cover" maskUnits="userSpaceOnUse"' + area + '><rect' + area +
                    ' fill="white"></rect><g fill="black">' + mask.map(shape).join('') + '</g></mask>' : ''),
            open: (clip.length ? '<g clip-path="url(#' + id + '-body)">' : '') + (mask.length ? '<g mask="url(#' + id + '-cover)">' : ''),
            close: (mask.length ? '</g>' : '') + (clip.length ? '</g>' : ''),
        };
    }

    function windowSeen(windowPoint, windowNormal, windowHeight, roofHeight, entranceKey, footprints, metreVector) {
        const perMetre = Math.hypot(Number(metreVector && metreVector.x) || 0, Number(metreVector && metreVector.y) || 0);
        const normalLength = Math.hypot(Number(windowNormal && windowNormal.x) || 0, Number(windowNormal && windowNormal.y) || 0);
        if (!(perMetre > 1e-6) || !(normalLength > 1e-6)) return true;
        const facing = (windowNormal.x * metreVector.x + windowNormal.y * metreVector.y) / (normalLength * perMetre);
        if (facing < WINDOW_FACING_MIN) return false;
        const inset = perMetre * .4;
        return !(footprints || []).some(function (entrance) {
            if (!(Number(entrance.roofHeight) > windowHeight)) return false;
            // one ground: a higher entrance covers the window from the window's own height up to its roof
            const from = String(entrance.entranceKey) === String(entranceKey) ? .8 : 0;
            const to = Number(entrance.roofHeight) - windowHeight;
            if (!(to > from)) return false;
            const steps = Math.max(2, Math.ceil((to - from) * perMetre / 2));
            for (let step = 0; step <= steps; step += 1) {
                const metres = from + (to - from) * step / steps;
                const point = {x: windowPoint.x + metreVector.x * metres, y: windowPoint.y + metreVector.y * metres};
                const covered = (entrance.polygons || []).some(function (polygon) {
                    return polygon.length >= 3 && pointInsidePolygon(point, polygon) && distanceToPolygonEdges(point, polygon) > inset;
                });
                if (covered) return true;
            }
            return false;
        });
    }

    function viewConeBeyondVolume(matrix, wallOrigin, wallNormalPoint, length, halfWidth, offset, buildingVolume, buildingMargin) {
        const translatedOffset = offset || {x: 0, y: 0};
        let currentLength = Number(length);
        let cone = null;

        for (let attempt = 0; attempt < 7; attempt += 1) {
            const projected = viewConeGeometry(matrix, wallOrigin, wallNormalPoint, currentLength, halfWidth);
            if (!projected) return null;
            cone = {};
            ['start', 'end', 'left', 'right'].forEach(function (name) {
                cone[name] = {
                    x: projected[name].x + Number(translatedOffset.x || 0),
                    y: projected[name].y + Number(translatedOffset.y || 0),
                };
            });
            const hidden = pointInsideBuildingEnvelope(cone.end, buildingVolume, buildingMargin);
            if (!hidden) return cone;
            currentLength += 32;
        }

        return cone;
    }

    function polygonsOverlap(left, right) {
        const cross = function (a, b, c) {
            return (b.x - a.x) * (c.y - a.y) - (b.y - a.y) * (c.x - a.x);
        };
        const onSegment = function (a, b, p) {
            return Math.abs(cross(a, b, p)) < 1e-7 &&
                p.x >= Math.min(a.x, b.x) - 1e-7 && p.x <= Math.max(a.x, b.x) + 1e-7 &&
                p.y >= Math.min(a.y, b.y) - 1e-7 && p.y <= Math.max(a.y, b.y) + 1e-7;
        };
        const intersects = function (a, b, c, d) {
            const abC = cross(a, b, c), abD = cross(a, b, d);
            const cdA = cross(c, d, a), cdB = cross(c, d, b);
            return (abC * abD < 0 && cdA * cdB < 0) ||
                onSegment(a, b, c) || onSegment(a, b, d) || onSegment(c, d, a) || onSegment(c, d, b);
        };
        return (left || []).some(function (a) {
            return (right || []).some(function (b) {
                return a.some(function (p) { return pointInsidePolygon(p, b); }) ||
                    b.some(function (p) { return pointInsidePolygon(p, a); }) ||
                    a.some(function (p, i) {
                        return b.some(function (q, j) { return intersects(p, a[(i + 1) % a.length], q, b[(j + 1) % b.length]); });
                    });
            });
        });
    }

    function mapOccluderPolygons(placement, scale, anchorX, anchorY) {
        return (placement.occluders || []).map(function (item) {
            return (item.points || []).map(function (point) {
                return {x: Number(point.x) * scale + anchorX, y: Number(point.y) * scale + anchorY};
            });
        }).filter(function (points) { return points.length >= 3; });
    }

    function occlusionMasks(polygons, id) {
        if (!polygons.length) return {definitions: '', visible: '', hidden: ''};
        const shapes = polygons.map(function (points) {
            return '<polygon points="' + points.map(function (p) { return p.x.toFixed(2) + ',' + p.y.toFixed(2); }).join(' ') + '"></polygon>';
        }).join('');
        const box = '<rect x="-2000" y="-2000" width="8000" height="8000"';
        const attributes = ' maskUnits="userSpaceOnUse" x="-2000" y="-2000" width="8000" height="8000"';
        return {
            definitions: '<mask id="' + id + '-visible"' + attributes + '>' + box + ' fill="white"></rect><g fill="black">' + shapes + '</g></mask>' +
                '<mask id="' + id + '-hidden"' + attributes + '>' + box + ' fill="black"></rect><g fill="white">' + shapes + '</g></mask>',
            visible: ' mask="url(#' + id + '-visible)"',
            hidden: ' mask="url(#' + id + '-hidden)"',
        };
    }

    function occludedConeLayersMarkup(options) {
        const config = options || {};
        const hiddenPaths = String(config.hiddenPaths || '');
        const visiblePaths = String(config.visiblePaths || '');
        const origins = String(config.origins || '');
        const masks = config.masks || {visible: '', hidden: ''};
        const neighborPaths = (hiddenPaths + visiblePaths).replace(/ fill="[^"]*"/g, ' style="fill:none;stroke:#5f7f34;stroke-width:2.5;stroke-dasharray:7 4"');

        return '<defs>' + String(config.definitions || '') + '</defs>' +
            '<g class="wol-house-map-preview__view-cones-ghost" opacity="1" fill-opacity="0" stroke="#5f7f34" stroke-width="3.5" stroke-dasharray="7 4" stroke-linecap="round"' + masks.visible + '>' + hiddenPaths + '</g>' +
            '<g class="wol-house-map-preview__view-cones-visible"' + masks.visible + '>' + visiblePaths + '</g>' +
            (masks.hidden ? '<g fill="none" stroke-dasharray="7 4"' + masks.hidden + '>' + neighborPaths + '</g>' : '') +
            '<g class="wol-house-map-preview__view-origins">' + origins + '</g>';
    }

    function floorPolygonLayersAtLevel(entrances, floorNumber, projectPoint, sourceFloors) {
        if (typeof projectPoint !== 'function' || !Number.isFinite(Number(floorNumber))) return [];

        const layers = [];
        (entrances || []).forEach(function (entrance) {
            const floors = entrance.floors || [];
            const floor = floors.find(function (item) {
                return Number(item.floorNumber) === Number(floorNumber);
            });
            if (!floor) return;

            const topFloorNumber = Math.max.apply(null, floors.map(function (item) {
                return Number(item.floorNumber);
            }).filter(Number.isFinite));
            const sourceFloor = sourceFloors ? sourceFloors[String(entrance.entranceKey)] : null;
            const polygons = [];
            const preview = floor.preview || {};
            (preview.apartments || []).forEach(function (apartment) {
                (apartment.polygons || []).forEach(function (polygon) {
                    const projected = (polygon || []).map(function (point) {
                        return projectPoint(String(entrance.entranceKey), sourceFloorPoint(sourceFloor, floor, point));
                    }).filter(Boolean);
                    if (projected.length >= 3) polygons.push(projected);
                });
            });
            if (polygons.length) {
                layers.push({
                    entranceKey: String(entrance.entranceKey),
                    topFloorNumber: Math.max(1, topFloorNumber),
                    polygons: polygons,
                });
            }
        });

        return layers;
    }

    function floorPolygonsAtLevel(entrances, floorNumber, projectPoint) {
        return floorPolygonLayersAtLevel(entrances, floorNumber, projectPoint).flatMap(function (layer) {
            return layer.polygons;
        });
    }


    window.WindowOrientationPerspectiveMath = {
        contentViewBox: contentViewBoxFromRects,
        defaultCorners: defaultPerspectiveCorners,
        matrixFromCorners: perspectiveMatrixFromCorners,
        projectPoint: projectPerspectivePoint,
        previewZoom: calibrationPreviewZoom,
        resizeCorners: resizePerspectiveCorners,
        rotateCorners: rotatePerspectiveCorners,
        workspaceViewBox: horizontalWorkspaceViewBox,
        preferredStoredLayout: preferredStoredLayout,
        restoreView: restoredPlacementView,
        apartmentGeometry: selectedApartmentGeometry,
        directionOrigin: projectedDirectionOrigin,
        viewCone: viewConeGeometry,
        floorOffset: floorLevelOffset,
        heightOffset: heightLevelOffset,
        windowSeen: windowSeen,
        bodyOutline: bodyOutline,
        visibleShare: visibleShare,
        cutMarkup: cutMarkup,
        floorWindowMarks: floorWindowMarks,
        sourceFloorPoint: sourceFloorPoint,
        projectSlice: projectBuildingSlice,
        projectVolume: projectBuildingVolume,
        coneBeyondVolume: viewConeBeyondVolume,
        insideEnvelope: pointInsideBuildingEnvelope,
        occlusionRatio: viewConeLastOccludedRatio,
        mergeDirections: mergeViewDirections,
        splitCone: splitViewConePaths,
        floorPolygonsAtLevel: floorPolygonsAtLevel,
        floorPolygonLayersAtLevel: floorPolygonLayersAtLevel,
        occludedConeLayers: occludedConeLayersMarkup,
        floorLevels: entranceFloorLevels,
    };

    function loadLeaflet() {
        if (window.L && typeof window.L.map === 'function') return Promise.resolve(window.L);
        if (leafletPromise) return leafletPromise;

        leafletPromise = new Promise(function (resolve, reject) {
            if (!document.getElementById('wol-leaflet-css')) {
                const link = document.createElement('link');
                link.id = 'wol-leaflet-css';
                link.rel = 'stylesheet';
                link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                document.head.appendChild(link);
            }
            const existing = document.getElementById('wol-leaflet-js');
            const script = existing || document.createElement('script');
            if (!existing) {
                script.id = 'wol-leaflet-js';
                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            }
            script.addEventListener('load', function () {
                if (window.L && typeof window.L.map === 'function') resolve(window.L);
                else reject(new Error('Leaflet загрузился без объекта карты.'));
            }, {once: true});
            script.addEventListener('error', function () { reject(new Error('Не удалось загрузить Leaflet.')); }, {once: true});
            if (!existing) document.head.appendChild(script);
        });

        return leafletPromise;
    }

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

    // Floors stand on the level of their number, not of their order in the entrance: an entrance without flats on the
    // ground floor (a commercial first floor) starts at its 2nd level, a floor missing in the data leaves an empty
    // cell, two floors of one entrance with one number are flagged (their data needs fixing). Floors without a number
    // go above the numbered ones.
    function entranceFloorLevels(entrance) {
        const levels = {};
        const unnumbered = [];
        let top = 0;
        (entrance.floors || []).slice().sort(function (left, right) {
            return Number(left.id) - Number(right.id);
        }).forEach(function (floor) {
            const number = Number(floor.floorNumber);
            if (floor.floorNumber != null && Number.isInteger(number) && number >= 1) {
                (levels[number] = levels[number] || []).push(floor);
                top = Math.max(top, number);
            } else {
                unnumbered.push(floor);
            }
        });
        unnumbered.forEach(function (floor) {
            top += 1;
            levels[top] = [floor];
        });
        return {levels: levels, top: top};
    }

    function missingLevelTitle(entrance, level) {
        return entrance.label + ' · ' + level + ' этаж: в доме нет этого этажа с квартирами';
    }

    function duplicateLevelTitle(entrance, level, floors) {
        return entrance.label + ' · ' + floors.length + ' этажа с номером ' + level + ': ' + floors.map(function (floor) {
            return floor.title || ('id ' + floor.id);
        }).join(', ') + '. Проверьте номер подъезда и этажа у этих этажей.';
    }

    function houseOutlineMarkup(root, data) {
        const entrances = data.entrances || [];
        if (!entrances.length) return '';

        const margin = 26;
        const columnWidth = 270;
        const floorHeight = 66;
        const topMargin = 54;
        const bottomMargin = 54;
        const placed = entrances.map(function (entrance) {
            return {entrance: entrance, floorLevels: entranceFloorLevels(entrance)};
        });
        const maxLevel = Math.max.apply(null, placed.map(function (item) { return item.floorLevels.top; }).concat([1]));
        const levelY = function (level) { return topMargin + (maxLevel - level) * floorHeight; };
        const buildingWidth = entrances.length * columnWidth;
        const baseY = topMargin + maxLevel * floorHeight;
        const totalWidth = buildingWidth + margin * 2;
        const totalHeight = baseY + bottomMargin;

        const outline = [];
        placed.forEach(function (item, index) {
            const x1 = margin + index * columnWidth;
            const x2 = x1 + columnWidth;
            const topY = levelY(Math.max(1, item.floorLevels.top));
            if (!index) outline.push('M ' + margin + ' ' + baseY, 'L ' + x1 + ' ' + topY);
            outline.push('L ' + x2 + ' ' + topY);
            if (index < placed.length - 1) {
                outline.push('L ' + x2 + ' ' + levelY(Math.max(1, placed[index + 1].floorLevels.top)));
            }
        });
        outline.push('L ' + (margin + buildingWidth) + ' ' + baseY, 'Z');

        const numberWidth = 34;
        const floorRowMarkup = function (item, floor, entranceX, y) {
            const preview = floor.preview || {apartments: [], directions: []};
            const apartments = (preview.apartments || []).slice().sort(function (left, right) {
                return (left.bbox.minX - right.bbox.minX) || (left.bbox.minY - right.bbox.minY);
            });
            const directionMap = {};
            (preview.directions || []).forEach(function (direction) {
                const key = String(direction.apartmentId);
                directionMap[key] = directionMap[key] || [];
                if (!directionMap[key].some(function (item) { return item.direction === direction.direction; })) {
                    directionMap[key].push({direction: direction.direction, azimuth: direction.azimuth});
                }
            });
            const apartmentWidth = (columnWidth - numberWidth) / Math.max(1, apartments.length);
            const units = apartments.map(function (apartment, apartmentIndex) {
                const unitX = entranceX + numberWidth + apartmentIndex * apartmentWidth;
                const directions = directionMap[String(apartment.apartmentId)] || [];
                return '<g class="wol-house-outline__apartment-unit" data-wol-house-apartment data-entrance-key="' + escapeHtml(item.entrance.entranceKey) + '" data-floor-id="' + floor.id + '" data-apartment-id="' + apartment.apartmentId + '" data-apartment-slot="' + apartmentIndex + '">' +
                    '<rect class="wol-house-outline__unit" x="' + unitX + '" y="' + y + '" width="' + apartmentWidth + '" height="' + floorHeight + '"></rect>' +
                    '<text class="wol-house-outline__apartment" x="' + (unitX + apartmentWidth / 2) + '" y="' + (y + 27) + '">' + escapeHtml(apartment.label) + '</text>' +
                    '<text class="wol-house-outline__direction" x="' + (unitX + apartmentWidth / 2) + '" y="' + (y + 48) + '">' + escapeHtml(directions.map(function (direction) { return direction.direction; }).join(' + ') || '—') + '</text></g>';
            }).join('');
            const statusClass = floor.stale ? 'stale' : floor.status;
            const label = floor.floorNumber == null ? '—' : floor.floorNumber;
            return '<g class="wol-house-outline__floor wol-house-outline__floor--' + escapeHtml(statusClass) + '">' +
                '<title>' + escapeHtml(item.entrance.label + ' · ' + (floor.title || ('Этаж ' + label)) + ' · квартир/мест ' + floor.apartmentCount + ' · стен ' + floor.markedWallCount) + '</title>' +
                '<rect class="wol-house-outline__floor-bg" x="' + entranceX + '" y="' + y + '" width="' + columnWidth + '" height="' + floorHeight + '"></rect>' +
                '<text class="wol-house-outline__floor-number" x="' + (entranceX + numberWidth / 2) + '" y="' + (y + floorHeight / 2 + 5) + '">' + escapeHtml(label) + '</text>' + units + '</g>';
        };
        const floorRows = placed.map(function (item, entranceIndex) {
            const entranceX = margin + entranceIndex * columnWidth;
            const rows = [];
            for (let level = item.floorLevels.top; level >= 1; level -= 1) {
                const y = levelY(level);
                const floors = item.floorLevels.levels[level] || [];
                if (!floors.length) {
                    rows.push('<g class="wol-house-outline__floor wol-house-outline__floor--missing"><title>' + escapeHtml(missingLevelTitle(item.entrance, level)) + '</title>' +
                        '<rect x="' + entranceX + '" y="' + y + '" width="' + columnWidth + '" height="' + floorHeight + '" style="fill:#f4f5f7;stroke:#c9ccd1;stroke-dasharray:5 4"></rect>' +
                        '<text class="wol-house-outline__floor-number" x="' + (entranceX + numberWidth / 2) + '" y="' + (y + floorHeight / 2 + 5) + '" style="fill:#9aa0a6">' + level + '</text>' +
                        '<text x="' + (entranceX + numberWidth + (columnWidth - numberWidth) / 2) + '" y="' + (y + floorHeight / 2 + 5) + '" text-anchor="middle" style="fill:#80868b;font-size:13px">нет квартир</text></g>');
                    continue;
                }
                rows.push(floorRowMarkup(item, floors[0], entranceX, y));
                if (floors.length > 1) {
                    rows.push('<g class="wol-house-outline__floor-conflict"><title>' + escapeHtml(duplicateLevelTitle(item.entrance, level, floors)) + '</title>' +
                        '<rect x="' + (entranceX + 1.5) + '" y="' + (y + 1.5) + '" width="' + (columnWidth - 3) + '" height="' + (floorHeight - 3) + '" style="fill:none;stroke:#c62828;stroke-width:3"></rect>' +
                        '<text x="' + (entranceX + columnWidth - 6) + '" y="' + (y + 14) + '" text-anchor="end" style="fill:#c62828;font-size:11px;font-weight:700">' + floors.length + ' этажа с № ' + level + '</text></g>');
                }
            }
            const topY = levelY(Math.max(1, item.floorLevels.top));
            const divider = entranceIndex ? '<line class="wol-house-outline__entrance-divider" x1="' + entranceX + '" y1="' + topY + '" x2="' + entranceX + '" y2="' + baseY + '"></line>' : '';
            return rows.join('') + divider + '<text class="wol-house-outline__entrance-label" x="' + (entranceX + columnWidth / 2) + '" y="' + (baseY + 31) + '">' + escapeHtml(item.entrance.label) + '</text>';
        }).join('');

        const northAngle = data.compass && data.compass.northAngleDeg != null ? Number(data.compass.northAngleDeg) : 0;
        const compass = '<g class="wol-house-outline__north" transform="translate(' + (margin + 8) + ' 12)"><path d="M 12 28 L 12 2 M 12 2 L 5 11 M 12 2 L 19 11"></path><text x="27" y="12">Север ' + northAngle + '°</text></g>';
        const svg = '<svg class="wol-house-outline__svg" width="' + totalWidth + '" height="' + totalHeight + '" viewBox="0 0 ' + totalWidth + ' ' + totalHeight + '" role="img" aria-label="Единый схематичный контур дома">' +
            '<path class="wol-house-outline__shape" d="' + outline.join(' ') + '"></path>' + floorRows + compass +
            '<line class="wol-house-outline__ground" x1="8" y1="' + baseY + '" x2="' + (totalWidth - 8) + '" y2="' + baseY + '"></line></svg>';

        const map = data.map || {};
        const previewMap = map.configured
            ? '<aside class="wol-house-preview__map"><div class="wol-house-preview__heading"><strong>Предпросмотр вида из окон</strong><span data-wol-apartment-preview-summary>Наведите на квартиру в схеме дома</span></div><div class="wol-house-preview__map-canvas" data-wol-apartment-preview-map></div><div class="wol-house-preview__north" aria-hidden="true">N ↑</div>' +
                '<div class="wol-house-preview__placement"><strong>Привязка по 4 точкам</strong><span>Точки 1–4 — углы рамки вокруг плана (пунктир), а не углы крыши. Двигайте их, пока план не ляжет на крыши дома. Зелёную точку «Верх» поставьте на верх стены подъезда, выбранного ниже, «Низ» — на землю точно под ней.</span><label>Общий размер <input type="range" min="120" max="1200" step="10" data-wol-map-placement-input="width"></label><label>Общий поворот, ° <input type="number" min="-360" max="360" step="1" data-wol-map-placement-input="rotation"></label><button type="button" class="btn btn-success btn-sm" data-wol-map-placement-save>Сохранить привязку на сервере</button><button type="button" class="btn btn-secondary btn-sm" data-wol-map-placement-reset>Сбросить привязку</button><small data-wol-map-placement-status></small></div></aside>'
            : '<aside class="wol-house-preview__map wol-house-preview__map--empty"><strong>Предпросмотр вида из окон</strong><p>У дома не задана точка на карте.</p></aside>';

        return '<section class="wol-section wol-house-outline" id="wol-house-outline" data-wol-house-outline><h3 class="wol-section__title">Единый контур дома и предпросмотр квартиры</h3><p class="text-muted">Наведите на квартиру: справа появятся собранный контур дома и рассчитанные направления её окон. Ничего выбирать и сохранять не нужно.</p><div class="wol-house-preview"><div class="wol-house-outline__viewport">' + svg + '</div>' + previewMap + '</div></section>';
    }

    function horizontalHousePlanSources(data) {
        return (data.entrances || []).map(function (entrance) {
            const floor = (entrance.floors || []).filter(function (item) {
                return item.preview && item.preview.viewBox && item.preview.apartments && item.preview.apartments.length;
            }).sort(function (left, right) {
                const leftNumber = left.floorNumber == null ? Number.MAX_SAFE_INTEGER : Number(left.floorNumber);
                const rightNumber = right.floorNumber == null ? Number.MAX_SAFE_INTEGER : Number(right.floorNumber);
                return (leftNumber - rightNumber) || (Number(left.id) - Number(right.id));
            })[0];

            return floor ? {entrance: entrance, floor: floor} : null;
        }).filter(Boolean);
    }

    function horizontalSourceFloors(data) {
        const sources = {};
        horizontalHousePlanSources(data).forEach(function (item) {
            sources[String(item.entrance.entranceKey)] = item.floor;
        });
        return sources;
    }

    // Every entrance's outline on the 4-point plane: its typical floor (the server marks it in the alignment), else
    // its source floor, merged into one outline in the floor's own drawing and carried onto the plane like the floors.
    const bodyOutlineCache = new Map();
    function houseBodies(source, data) {
        const sourceFloors = horizontalSourceFloors(data);
        return (data.entrances || []).map(function (entrance) {
            const key = String(entrance.entranceKey);
            const floors = entrance.floors || [];
            const sourceFloor = sourceFloors[key];
            const typical = floors.find(function (floor) {
                return floor.alignment && floor.alignment.typical === true && floor.preview;
            }) || sourceFloor;
            if (!typical || !typical.preview) return null;
            const cacheKey = String(typical.id) + ':' + String(typical.geometryHash || '');
            if (!bodyOutlineCache.has(cacheKey)) {
                bodyOutlineCache.set(cacheKey, bodyOutline((typical.preview.apartments || []).flatMap(function (item) {
                    return item.polygons || [];
                })));
            }
            const outline = bodyOutlineCache.get(cacheKey).map(function (points) {
                return points.map(function (point) {
                    return houseMapFloorPointOrigin(source, key, sourceFloorPoint(sourceFloor, typical, point), null);
                }).filter(Boolean);
            }).filter(function (points) { return points.length >= 3; });
            return {
                entranceKey: key,
                topFloorNumber: Math.max(1, Math.max.apply(null, floors.map(function (floor) { return Number(floor.floorNumber) || 1; }))),
                outline: outline,
            };
        }).filter(function (body) { return body && body.outline.length; });
    }

    function horizontalHousePlanMarkup(data) {
        const sources = horizontalHousePlanSources(data);
        if (!sources.length) {
            return '<section class="wol-section wol-horizontal-plan" data-wol-house-plan><h3 class="wol-section__title">Горизонтальный план дома — TEST</h3><p class="text-muted">Нет этажей с пригодной SVG-геометрией.</p></section>';
        }

        const margin = 120;
        const gap = 100;
        const maximumWidth = Math.max.apply(null, sources.map(function (source) { return Number(source.floor.preview.viewBox.width); }));
        const maximumHeight = Math.max.apply(null, sources.map(function (source) { return Number(source.floor.preview.viewBox.height); }));
        let cursorX = margin;
        const layers = sources.map(function (source, index) {
            const entrance = source.entrance;
            const floor = source.floor;
            const viewBox = floor.preview.viewBox;
            const width = Number(viewBox.width);
            const height = Number(viewBox.height);
            const defaultX = cursorX;
            const defaultY = margin + (maximumHeight - height) / 2;
            cursorX += width + gap;
            const background = floor.preview.backgroundUrl
                ? '<image class="wol-horizontal-plan__background" href="' + escapeHtml(floor.preview.backgroundUrl) + '" x="' + viewBox.minX + '" y="' + viewBox.minY + '" width="' + width + '" height="' + height + '" preserveAspectRatio="xMidYMid meet"></image>'
                : '';
            const horizontalApartments = floor.preview.apartments.slice().sort(function (left, right) {
                return (left.bbox.minX - right.bbox.minX) || (left.bbox.minY - right.bbox.minY);
            });
            const polygons = horizontalApartments.flatMap(function (apartment, apartmentSlot) {
                return apartment.polygons.map(function (points) {
                    return '<polygon class="wol-horizontal-plan__apartment" data-wol-horizontal-apartment data-entrance-key="' + escapeHtml(entrance.entranceKey) + '" data-apartment-slot="' + apartmentSlot + '" points="' + points.map(function (point) { return point.x + ',' + point.y; }).join(' ') + '"></polygon>';
                });
            }).join('');
            const labels = horizontalApartments.map(function (apartment) {
                const bbox = apartment.bbox;
                return '<text class="wol-horizontal-plan__apartment-label" x="' + (bbox.minX + bbox.width / 2) + '" y="' + (bbox.minY + bbox.height / 2) + '">' + escapeHtml(apartment.label) + '</text>';
            }).join('');
            const sourceLabel = entrance.label + ' · ' + (floor.title || ('Этаж ' + floor.floorNumber));
            return '<g class="wol-horizontal-plan__layer' + (!index ? ' is-active' : '') + '" data-wol-horizontal-layer data-entrance-key="' + escapeHtml(entrance.entranceKey) + '" data-source-floor-id="' + floor.id + '" data-geometry-hash="' + escapeHtml(floor.geometryHash || '') + '" data-default-x="' + defaultX + '" data-default-y="' + defaultY + '" data-width="' + width + '" data-height="' + height + '" transform="translate(' + defaultX + ' ' + defaultY + ')">' +
                '<title>' + escapeHtml(sourceLabel) + '</title><g data-wol-horizontal-transform transform="translate(' + (width / 2) + ' ' + (height / 2) + ') rotate(0) scale(1 1) translate(' + (-width / 2) + ' ' + (-height / 2) + ')"><g data-wol-horizontal-content transform="translate(' + (-Number(viewBox.minX)) + ' ' + (-Number(viewBox.minY)) + ')">' + background + polygons + labels + '</g></g></g>';
        }).join('');
        const canvasWidth = Math.max(1400, cursorX - gap + margin);
        const canvasHeight = Math.max(900, maximumHeight + margin * 2);
        const sourceButtons = sources.map(function (source, index) {
            const floor = source.floor;
            return '<button type="button" class="wol-horizontal-plan__source' + (!index ? ' is-active' : '') + '" data-wol-horizontal-source="' + escapeHtml(source.entrance.entranceKey) + '"><strong>' + escapeHtml(source.entrance.label) + '</strong><span>' + escapeHtml(floor.title || ('Этаж ' + floor.floorNumber)) + '</span></button>';
        }).join('');
        const northAngle = data.compass && data.compass.northAngleDeg != null ? Number(data.compass.northAngleDeg) : 0;
        const map = data.map || {};
        const targetRotation = Math.round(-northAngle * 1000) / 1000;
        const mapCanvasMarkup = map.configured
            ? '<section class="wol-horizontal-plan__map"><div class="wol-horizontal-plan__map-heading"><strong>Дом на генплане</strong><span>Север карты сверху · поворот композиции ' + targetRotation + '°</span></div><div class="wol-horizontal-plan__map-canvas" data-wol-leaflet-map></div><div class="wol-horizontal-plan__map-north" aria-hidden="true">N ↑</div></section>'
            : '<section class="wol-horizontal-plan__map wol-horizontal-plan__map--empty"><strong>Дом на генплане</strong><p>У дома не задана точка на карте.</p></section>';
        const housePhotoMarkup = map.mainImageUrl
            ? '<figure class="wol-horizontal-plan__house-photo"><figcaption>Внешний вид дома</figcaption><img class="wol-horizontal-plan__house-photo-image" loading="lazy" src="' + escapeHtml(map.mainImageUrl) + '" alt="' + escapeHtml(data.house.title) + '"></figure>'
            : '<section class="wol-horizontal-plan__house-photo wol-horizontal-plan__house-photo--empty"><strong>Внешний вид дома</strong><p>Основная фотография дома не загружена.</p></section>';
        const mapMarkup = '<div class="wol-horizontal-plan__reference">' + mapCanvasMarkup + housePhotoMarkup + '</div>';

        return '<section class="wol-section wol-horizontal-plan" data-wol-house-plan data-house-id="' + data.house.id + '">' +
            '<div class="wol-horizontal-plan__heading"><div><h3 class="wol-section__title">Горизонтальный план дома — TEST</h3><p class="text-muted">Соберите подъезды как в жизни: стык в стык, без нахлёстов. Разную высоту подъездов на картинке учитывает сам расчёт. Изменения сразу сохраняются на сервере и сдвигают квартиры на картинке.</p></div><span class="wol-badge wol-badge--test">ПРОТОТИП</span></div>' +
            '<div class="wol-horizontal-plan__layout"><aside class="wol-horizontal-plan__sidebar"><div class="wol-horizontal-plan__sources">' + sourceButtons + '</div>' +
            '<div class="wol-horizontal-plan__controls"><strong data-wol-horizontal-active-label></strong>' +
            '<label>X <input type="number" step="1" data-wol-horizontal-input="x"></label><label>Y <input type="number" step="1" data-wol-horizontal-input="y"></label>' +
            '<label>Поворот, ° <input type="number" step="1" data-wol-horizontal-input="rotation"></label><label>Масштаб <input type="number" min="0.05" max="20" step="0.01" data-wol-horizontal-input="scale"></label>' +
            '<label class="wol-horizontal-plan__check"><input type="checkbox" data-wol-horizontal-input="flipX"> Отразить горизонтально</label><label class="wol-horizontal-plan__check"><input type="checkbox" data-wol-horizontal-input="flipY"> Отразить вертикально</label>' +
            '<label>Прозрачность активного слоя <input type="range" min="0.15" max="1" step="0.05" value="1" data-wol-horizontal-opacity></label><label>Масштаб просмотра <input type="range" min="75" max="250" step="25" value="100" data-wol-horizontal-zoom></label></div>' +
            '<div class="wol-horizontal-plan__actions"><button type="button" class="btn btn-success" data-wol-horizontal-save>Сохранить макет на сервере</button><button type="button" class="btn btn-secondary" data-wol-horizontal-reset>Сбросить расположение</button></div><div class="wol-horizontal-plan__status" data-wol-horizontal-status aria-live="polite"></div></aside>' +
            '<div class="wol-horizontal-plan__workspace"><div class="wol-horizontal-plan__viewport"><svg class="wol-horizontal-plan__canvas" data-wol-horizontal-svg viewBox="0 0 ' + canvasWidth + ' ' + canvasHeight + '" role="img" aria-label="Редактор горизонтального плана дома">' +
            '<g class="wol-horizontal-plan__north" transform="translate(38 38) rotate(' + northAngle + ')"><path d="M 0 34 L 0 0 M 0 0 L -10 13 M 0 0 L 10 13"></path><text x="0" y="-9">Север</text></g>' + layers + '</svg></div>' + mapMarkup + '</div></div></section>';
    }

    function destroyHouseMapPreview(root) {
        if (root._wolHouseMapResizeObserver) {
            root._wolHouseMapResizeObserver.disconnect();
            root._wolHouseMapResizeObserver = null;
        }
        if (!root._wolHouseMapPreview) return;
        root._wolHouseMapPreview.remove();
        root._wolHouseMapPreview = null;
    }

    async function bindHouseMapPreview(root, data, signal) {
        const container = root.querySelector('[data-wol-leaflet-map]');
        const map = data.map || {};
        if (!container || !map.configured) return;

        try {
            const L = await loadLeaflet();
            if (signal.aborted || !container.isConnected) return;
            destroyHouseMapPreview(root);
            const instance = L.map(container, {
                attributionControl: false,
                doubleClickZoom: true,
                scrollWheelZoom: true,
                zoomSnap: .1,
            });
            L.tileLayer(map.tileUrl, {
                minZoom: Number(map.minZoom),
                maxZoom: Number(map.maxZoom),
                attribution: '',
                tms: false,
            }).addTo(instance);
            const southWest = instance.unproject([0, Number(map.imageHeight)], Number(map.maxZoom));
            const northEast = instance.unproject([Number(map.imageWidth), 0], Number(map.maxZoom));
            instance.setMaxBounds(L.latLngBounds(southWest, northEast));
            const houseCenter = [Number(map.lat), Number(map.lng)];
            instance.setView(houseCenter, Number(map.initialZoom));
            const marker = L.circleMarker(houseCenter, {
                radius: 11,
                color: '#ffffff',
                fillColor: '#8fa171',
                fillOpacity: 1,
                weight: 4,
            }).addTo(instance).bindTooltip(data.house.title, {direction: 'top', offset: [0, -8], permanent: true});
            root._wolHouseMapPreview = instance;
            let centeredWhenVisible = false;
            const refreshSize = function () {
                if (signal.aborted || !container.isConnected || container.clientWidth <= 0 || container.clientHeight <= 0) return;
                window.requestAnimationFrame(function () {
                    if (signal.aborted || !container.isConnected) return;
                    instance.invalidateSize({pan: false});
                    if (!centeredWhenVisible) {
                        instance.setView(houseCenter, Number(map.initialZoom), {animate: false});
                        marker.openTooltip();
                        centeredWhenVisible = true;
                    }
                });
            };
            if (typeof window.ResizeObserver === 'function') {
                root._wolHouseMapResizeObserver = new ResizeObserver(refreshSize);
                root._wolHouseMapResizeObserver.observe(container);
            }
            window.setTimeout(refreshSize, 0);
            signal.addEventListener('abort', function () { destroyHouseMapPreview(root); }, {once: true});
        } catch (error) {
            container.innerHTML = '<div class="wol-horizontal-plan__map-error">' + escapeHtml(error.message) + '</div>';
        }
    }

    function destroyHouseApartmentPreview(root) {
        if (root._wolApartmentPreviewResizeObserver) {
            root._wolApartmentPreviewResizeObserver.disconnect();
            root._wolApartmentPreviewResizeObserver = null;
        }
        if (!root._wolApartmentPreviewMap) return;
        root._wolApartmentPreviewMap.remove();
        root._wolApartmentPreviewMap = null;
    }

    function apartmentPreviewKey(entranceKey, floorId, apartmentId) {
        return [entranceKey, floorId, apartmentId].join(':');
    }

    function houseMapFloorPointOrigin(source, entranceKey, floorPoint, fallback) {
        if (!source || !floorPoint || !Number.isFinite(Number(floorPoint.x)) || !Number.isFinite(Number(floorPoint.y))) return fallback;
        const sourceLayer = Array.from(source.querySelectorAll('[data-wol-horizontal-layer]')).find(function (layer) {
            return layer.dataset.entranceKey === entranceKey;
        });
        const sourceContent = sourceLayer ? sourceLayer.querySelector('[data-wol-horizontal-content]') : null;
        const sourceMatrix = typeof source.getScreenCTM === 'function' ? source.getScreenCTM() : null;
        const contentMatrix = sourceContent && typeof sourceContent.getScreenCTM === 'function' ? sourceContent.getScreenCTM() : null;
        if (sourceMatrix && contentMatrix && typeof source.createSVGPoint === 'function') {
            try {
                const point = source.createSVGPoint();
                point.x = Number(floorPoint.x);
                point.y = Number(floorPoint.y);
                const screenPoint = point.matrixTransform(contentMatrix);
                const sourcePoint = screenPoint.matrixTransform(sourceMatrix.inverse());
                const sourceRect = source.getBoundingClientRect();
                const sourceViewBox = source.viewBox.baseVal;
                const contentRects = Array.from(source.querySelectorAll('[data-wol-horizontal-apartment]')).map(function (polygon) {
                    return polygon.getBoundingClientRect();
                }).filter(function (rect) { return rect.width > 0 && rect.height > 0; });
                const contentViewBox = contentViewBoxFromRects({
                    x: sourceViewBox.x,
                    y: sourceViewBox.y,
                    width: sourceViewBox.width,
                    height: sourceViewBox.height,
                }, sourceRect, contentRects, 45);
                if (contentViewBox) {
                    return {
                        x: 20 + ((sourcePoint.x - contentViewBox.x) / contentViewBox.width) * 300,
                        y: 35 + ((sourcePoint.y - contentViewBox.y) / contentViewBox.height) * 150,
                    };
                }
            } catch (error) { /* use the supplied fallback */ }
        }
        return fallback;
    }

    function houseMapApartmentOrigin(source, apartment) {
        const fallback = {x: 170, y: 110};
        if (!source || !apartment) return fallback;
        const geometry = selectedApartmentGeometry(apartment);
        const geometryOrigin = geometry ? houseMapFloorPointOrigin(source, apartment.entranceKey, sourceFloorPoint(apartment.sourceFloor, apartment.floor, geometry.center), null) : null;
        if (geometryOrigin) return geometryOrigin;
        const sourcePolygon = Array.from(source.querySelectorAll('[data-wol-horizontal-apartment]')).find(function (polygon) {
            return polygon.dataset.entranceKey === apartment.entranceKey && Number(polygon.dataset.apartmentSlot) === apartment.apartmentSlot;
        });
        if (!sourcePolygon) return fallback;
        const sourceRect = source.getBoundingClientRect();
        const polygonRect = sourcePolygon.getBoundingClientRect();
        if (!sourceRect.width || !sourceRect.height) return fallback;
        const sourceViewBox = source.viewBox.baseVal;
        const contentRects = Array.from(source.querySelectorAll('[data-wol-horizontal-apartment]')).map(function (polygon) {
            return polygon.getBoundingClientRect();
        }).filter(function (rect) { return rect.width > 0 && rect.height > 0; });
        const contentViewBox = contentViewBoxFromRects({
            x: sourceViewBox.x,
            y: sourceViewBox.y,
            width: sourceViewBox.width,
            height: sourceViewBox.height,
        }, sourceRect, contentRects, 45);
        const polygonX = sourceViewBox.x + ((polygonRect.left + polygonRect.width / 2 - sourceRect.left) / sourceRect.width) * sourceViewBox.width;
        const polygonY = sourceViewBox.y + ((polygonRect.top + polygonRect.height / 2 - sourceRect.top) / sourceRect.height) * sourceViewBox.height;
        if (contentViewBox) {
            return {
                x: 20 + ((polygonX - contentViewBox.x) / contentViewBox.width) * 300,
                y: 35 + ((polygonY - contentViewBox.y) / contentViewBox.height) * 150,
            };
        }
        return {
            x: 20 + ((polygonRect.left + polygonRect.width / 2 - sourceRect.left) / sourceRect.width) * 300,
            y: 35 + ((polygonRect.top + polygonRect.height / 2 - sourceRect.top) / sourceRect.height) * 150,
        };
    }

    function rotatePreviewPoint(point, angle) {
        const radians = angle * Math.PI / 180;
        const dx = point.x - 170;
        const dy = point.y - 110;
        return {
            x: 170 + dx * Math.cos(radians) - dy * Math.sin(radians),
            y: 110 + dx * Math.sin(radians) + dy * Math.cos(radians),
        };
    }

    function houseMapApartmentOverlayMarkup(root, data, apartment, matrix, floorOffset, buildingOffset, occluders, options) {
        const source = root.querySelector('[data-wol-horizontal-svg]');
        const arrowOrigin = houseMapApartmentOrigin(source, apartment);
        const levelOffset = floorOffset || {x: 0, y: 0};
        const volumeOffset = buildingOffset || {x: 0, y: 0};
        const globalTopFloorNumber = Math.max(1, Math.max.apply(null, (data.entrances || []).reduce(function (numbers, entrance) {
            return numbers.concat((entrance.floors || []).map(function (floor) { return Number(floor.floorNumber) || 1; }));
        }, [])));
        const referenceFloors = Number(data.layout && data.layout.mapPlacement && data.layout.mapPlacement.heightReferenceFloorNumber) || globalTopFloorNumber;
        const metreVector = {x: volumeOffset.x / roofHeightOf(referenceFloors), y: volumeOffset.y / roofHeightOf(referenceFloors)};
        let housePolygonLayers = [];
        let housePolygons = [];
        let house = '<div class="wol-house-map-preview__missing">Сначала соберите горизонтальный план дома</div>';
        // every entrance's outline (its typical floor): drawn on the roofs and on the ground, and cuts the apartment
        const bodies = matrix && source ? houseBodies(source, data) : [];
        if (source) {
            const sourceRect = source.getBoundingClientRect();
            const sourceViewBox = source.viewBox.baseVal;
            const contentRects = Array.from(source.querySelectorAll('[data-wol-horizontal-apartment]')).map(function (polygon) {
                return polygon.getBoundingClientRect();
            }).filter(function (rect) { return rect.width > 0 && rect.height > 0; });
            const contentViewBox = contentViewBoxFromRects({
                x: sourceViewBox.x,
                y: sourceViewBox.y,
                width: sourceViewBox.width,
                height: sourceViewBox.height,
            }, sourceRect, contentRects, 45);
            const sourceMatrix = typeof source.getScreenCTM === 'function' ? source.getScreenCTM() : null;
            if (matrix && sourceMatrix && contentViewBox && typeof source.createSVGPoint === 'function') {
                source.querySelectorAll('[data-wol-horizontal-apartment]').forEach(function (polygon) {
                    const polygonMatrix = typeof polygon.getScreenCTM === 'function' ? polygon.getScreenCTM() : null;
                    if (!polygonMatrix || !polygon.points) return;
                    const points = Array.from(polygon.points).map(function (item) {
                        const point = source.createSVGPoint();
                        point.x = Number(item.x);
                        point.y = Number(item.y);
                        const screenPoint = point.matrixTransform(polygonMatrix);
                        const sourcePoint = screenPoint.matrixTransform(sourceMatrix.inverse());
                        return {
                            x: 20 + ((sourcePoint.x - contentViewBox.x) / contentViewBox.width) * 300,
                            y: 35 + ((sourcePoint.y - contentViewBox.y) / contentViewBox.height) * 150,
                        };
                    });
                    if (points.length >= 3) housePolygons.push(points);
                });
            }
            const clone = source.cloneNode(true);
            clone.removeAttribute('data-wol-horizontal-svg');
            clone.setAttribute('class', 'wol-house-map-preview__house');
            clone.setAttribute('aria-hidden', 'true');
            if (contentViewBox) {
                clone.setAttribute('viewBox', [contentViewBox.x, contentViewBox.y, contentViewBox.width, contentViewBox.height].join(' '));
                clone.setAttribute('preserveAspectRatio', 'none');
            }
            clone.querySelectorAll('image, text, title, .wol-horizontal-plan__north').forEach(function (element) { element.remove(); });
            clone.querySelectorAll('[data-wol-horizontal-layer]').forEach(function (layer) { layer.classList.remove('is-active'); });
            clone.querySelectorAll('[data-wol-horizontal-apartment]').forEach(function (polygon) {
                polygon.classList.remove('is-previewed');
                // the roofs are drawn by the entrance outlines below; the first floors' flats would read as extra flats
                if (bodies.length) polygon.remove();
            });
            house = clone.outerHTML;
        }

        if (source && apartment) {
            housePolygonLayers = floorPolygonLayersAtLevel(data.entrances, apartment.floorNumber, function (entranceKey, point) {
                return houseMapFloorPointOrigin(source, entranceKey, point, null);
            }, horizontalSourceFloors(data));
            housePolygons = housePolygonLayers.flatMap(function (layer) { return layer.polygons; });
        } else {
            housePolygonLayers = [];
            housePolygons = [];
        }
        const apartmentPoint = function (point) {
            return apartment ? sourceFloorPoint(apartment.sourceFloor, apartment.floor, point) : point;
        };
        const selectedGeometry = selectedApartmentGeometry(apartment);
        // the apartment on the map at roof level; it is drawn at its floor or, see below, on its entrance's roof
        const selectedPlanePolygons = source && selectedGeometry ? selectedGeometry.polygons.map(function (points) {
            return points.map(function (point) {
                const planePoint = houseMapFloorPointOrigin(source, apartment.entranceKey, apartmentPoint(point), null);
                return planePoint ? projectedDirectionOrigin(matrix, planePoint) : null;
            }).filter(Boolean);
        }).filter(function (points) { return points.length >= 3; }) : [];
        const shiftPolygons = function (polygons, offset) {
            return polygons.map(function (points) {
                return points.map(function (point) { return {x: point.x + offset.x, y: point.y + offset.y}; });
            });
        };
        const masks = occlusionMasks(occluders || [], 'wol-neighbor-' + (apartment ? apartment.apartmentId : 'preview'));

        // where every entrance stands on the ground with this placement: its outline at height 0 (its lowest floor when
        // there is no outline)
        const sourceFloors = horizontalSourceFloors(data);
        const groundPolygons = options && options.showGround && source && matrix && bodies.length ? bodies.map(function (body) {
            const ground = heightLevelOffset(0, {x: 0, y: 0}, volumeOffset, referenceFloors, body.topFloorNumber);
            return projectBuildingSlice(matrix, body.outline, ground).map(function (points) {
                return '<polygon style="fill:rgba(107,79,42,.08);stroke:#6b4f2a;stroke-width:1.6;stroke-dasharray:5 4" points="' + points.map(function (point) {
                    return point.x.toFixed(2) + ',' + point.y.toFixed(2);
                }).join(' ') + '"></polygon>';
            }).join('');
        }).join('') : options && options.showGround && source && matrix ? (data.entrances || []).flatMap(function (entrance) {
            const floor = sourceFloors[String(entrance.entranceKey)];
            if (!floor || !floor.preview) return [];
            const top = Math.max.apply(null, (entrance.floors || []).map(function (item) { return Number(item.floorNumber) || 1; }));
            const ground = heightLevelOffset(0, {x: 0, y: 0}, volumeOffset, referenceFloors, top);
            return (floor.preview.apartments || []).flatMap(function (item) { return item.polygons || []; }).map(function (points) {
                const projected = points.map(function (point) {
                    const planePoint = houseMapFloorPointOrigin(source, String(entrance.entranceKey), point, null);
                    if (!planePoint) return null;
                    const mapPoint = projectPerspectivePoint(matrix, planePoint);
                    return {x: mapPoint.x + ground.x, y: mapPoint.y + ground.y};
                }).filter(Boolean);
                return projected.length >= 3 ? '<polygon style="fill:rgba(107,79,42,.08);stroke:#6b4f2a;stroke-width:1.6;stroke-dasharray:5 4" points="' + projected.map(function (point) {
                    return point.x.toFixed(2) + ',' + point.y.toFixed(2);
                }).join(' ') + '"></polygon>' : '';
            });
        }).join('') : '';
        const groundLayer = groundPolygons
            ? '<svg class="wol-house-map-preview__floor-layer wol-house-map-preview__ground-layer" width="1" height="1" aria-hidden="true">' + groundPolygons + '</svg>'
            : '';
        // the plan on the roofs: one outline per entrance, pale while an apartment is shown so it never reads as a flat
        const roofStyle = apartment
            ? 'fill:rgba(143,161,113,.22);stroke:rgba(255,255,255,.6);stroke-width:1.5'
            : 'fill:rgba(143,161,113,.72);stroke:#fff;stroke-width:2';
        const roofPolygons = matrix ? bodies.map(function (body) {
            const roof = heightLevelOffset(roofHeightOf(body.topFloorNumber), {x: 0, y: 0}, volumeOffset, referenceFloors);
            return projectBuildingSlice(matrix, body.outline, roof).map(function (points) {
                return '<polygon style="' + roofStyle + '" points="' + points.map(function (point) {
                    return point.x.toFixed(2) + ',' + point.y.toFixed(2);
                }).join(' ') + '"></polygon>';
            }).join('');
        }).join('') : '';
        const roofLayer = roofPolygons
            ? '<svg class="wol-house-map-preview__floor-layer wol-house-map-preview__roof-layer" width="1" height="1" aria-hidden="true"' +
                (apartment ? '' : ' style="filter:drop-shadow(0 3px 5px rgba(35,45,31,.34))"') + '>' + roofPolygons + '</svg>'
            : '';

        const wallDirections = [];
        (apartment ? apartment.directions : []).forEach(function (direction) {
            const midpoint = direction && direction.midpoint;
            const normal = direction && direction.normal;
            if (!midpoint || !normal || ![midpoint.x, midpoint.y, normal.x, normal.y].every(function (value) { return Number.isFinite(Number(value)); })) return;
            if (wallDirections.some(function (item) {
                return Math.abs(item.midpoint.x - Number(midpoint.x)) < .01 && Math.abs(item.midpoint.y - Number(midpoint.y)) < .01 &&
                    Math.abs(item.normal.x - Number(normal.x)) < .0001 && Math.abs(item.normal.y - Number(normal.y)) < .0001;
            })) return;
            wallDirections.push({
                direction: String(direction.direction || ''),
                midpoint: {x: Number(midpoint.x), y: Number(midpoint.y)},
                normal: {x: Number(normal.x), y: Number(normal.y)},
            });
        });
        // which windows the picture shows: every entrance's plan at this level, on the 4-point plane
        const footprints = matrix ? housePolygonLayers.map(function (layer) {
            return {
                entranceKey: layer.entranceKey,
                roofHeight: roofHeightOf(layer.topFloorNumber),
                polygons: projectBuildingSlice(matrix, layer.polygons, {x: 0, y: 0}),
            };
        }) : [];
        wallDirections.forEach(function (direction) {
            if (!matrix || !source) return;
            const planePoint = houseMapFloorPointOrigin(source, apartment.entranceKey, apartmentPoint(direction.midpoint), null);
            const planeNormal = houseMapFloorPointOrigin(source, apartment.entranceKey, apartmentPoint({
                x: direction.midpoint.x + direction.normal.x * 100,
                y: direction.midpoint.y + direction.normal.y * 100,
            }), null);
            if (!planePoint || !planeNormal) return;
            const point = projectPerspectivePoint(matrix, planePoint);
            const toward = projectPerspectivePoint(matrix, planeNormal);
            direction.visible = windowSeen(
                point,
                {x: toward.x - point.x, y: toward.y - point.y},
                windowHeightOf(apartment.floorNumber),
                roofHeightOf(apartment.topFloorNumber),
                apartment.entranceKey,
                footprints,
                metreVector
            );
        });
        const apartmentSeen = !wallDirections.some(function (direction) { return typeof direction.visible === 'boolean'; }) ||
            wallDirections.some(function (direction) { return direction.visible === true; });
        if (apartment) apartment.hiddenOnPicture = !apartmentSeen;

        // The apartment is cut to what the picture shows where it stands: its entrance's outline at that height, less
        // the higher entrances drawn over it. A flat with no window on the picture whose place is mostly closed this
        // way, or wholly hidden behind a neighbouring house, is drawn as a plan on its entrance's roof instead.
        const ownKey = apartment ? String(apartment.entranceKey) : '';
        const ownRoof = roofHeightOf(apartment ? apartment.topFloorNumber : 1);
        const offsetAt = function (height) { return heightLevelOffset(height, {x: 0, y: 0}, volumeOffset, referenceFloors); };
        const cutAt = function (offset, height) {
            return {
                bodies: bodies.filter(function (body) { return body.entranceKey === ownKey; }).flatMap(function (body) {
                    return projectBuildingSlice(matrix, body.outline, offset);
                }),
                covers: bodies.filter(function (body) {
                    const roof = roofHeightOf(body.topFloorNumber);
                    return body.entranceKey !== ownKey && roof > ownRoof && roof > height;
                }).flatMap(function (body) {
                    // the higher entrance from its roof down to this height
                    const top = offsetAt(roofHeightOf(body.topFloorNumber));
                    const bottom = offsetAt(height);
                    return projectBuildingVolume(matrix, body.outline, {x: bottom.x - top.x, y: bottom.y - top.y}).map(function (surface) {
                        return surface.map(function (point) { return {x: point.x + top.x, y: point.y + top.y}; });
                    });
                }),
            };
        };
        // the top floor is drawn on the roof (its outline on the roof outline of the picture), the first one at its floor,
        // the floors between at even steps
        const onTopFloor = Boolean(apartment) && Number(apartment.floorNumber) >= Number(apartment.topFloorNumber);
        const drawHeight = apartment ? drawHeightOf(apartment.floorNumber, apartment.topFloorNumber) : floorHeightOf(1);
        const sliceOffset = apartment ? offsetAt(drawHeight) : levelOffset;
        const atFloor = cutAt(sliceOffset, drawHeight);
        const slice = shiftPolygons(selectedPlanePolygons, sliceOffset);
        const neighbours = occluders || [];
        const apartmentOnRoof = Boolean(apartment) && !onTopFloor && !apartmentSeen && bodies.length > 0 &&
            (visibleShare(slice, atFloor.bodies, atFloor.covers) < VISIBLE_SHARE_MIN ||
                (neighbours.length > 0 && visibleShare(slice, atFloor.bodies, atFloor.covers.concat(neighbours)) < NEIGHBOUR_SHARE_MIN));
        if (apartment) apartment.onRoofOnPicture = apartmentOnRoof;
        const drawOffset = apartmentOnRoof ? offsetAt(ownRoof) : sliceOffset;
        const cut = apartmentOnRoof ? cutAt(drawOffset, ownRoof) : atFloor;
        const cutParts = cutMarkup('wol-cut-' + (apartment ? apartment.apartmentId : 'preview'), cut.bodies, cut.covers);
        const selectedPolygons = shiftPolygons(selectedPlanePolygons, drawOffset).map(function (points) {
            return '<polygon class="wol-house-map-preview__floor-apartment" points="' + points.map(function (point) {
                return point.x.toFixed(2) + ',' + point.y.toFixed(2);
            }).join(' ') + '"></polygon>';
        }).join('');
        const hiddenSelectedPolygons = selectedPolygons.replace(/<polygon /g, '<polygon style="fill:none;stroke:#435f31;stroke-width:2.8;stroke-dasharray:6 4" ');
        const apartmentLayer = selectedPolygons
            ? '<svg class="wol-house-map-preview__floor-layer" width="1" height="1" aria-hidden="true"><defs>' +
                (apartmentSeen ? masks.definitions : '') + cutParts.definitions + '</defs>' + cutParts.open + (apartmentSeen
                ? '<g' + masks.visible + '>' + selectedPolygons + '</g>' +
                    ((occluders || []).length ? '<g' + masks.hidden + '>' + hiddenSelectedPolygons + '</g>' : '')
                : selectedPolygons.replace(/<polygon /g, '<polygon style="fill:rgba(240,189,52,.3);stroke:#9a6a0c;stroke-width:2.4;stroke-dasharray:6 4" ')) +
                cutParts.close + '</svg>'
            : '';
        const overviewDirections = mergeViewDirections(wallDirections);
        // every entrance's plan at the height of this flat's windows: the view cones run on until they leave it
        const buildingSlice = matrix ? housePolygonLayers.flatMap(function (layer) {
            return projectBuildingSlice(matrix, layer.polygons, offsetAt(windowHeightOf(apartment.floorNumber)));
        }) : [];
        const coneSlice = apartmentOnRoof ? bodies.filter(function (body) {
            return roofHeightOf(body.topFloorNumber) >= ownRoof;
        }).flatMap(function (body) {
            return projectBuildingSlice(matrix, body.outline, offsetAt(ownRoof));
        }) : buildingSlice;
        // the view cones leave from the windows, 1.5 m above the floor, or from the roof plan
        const coneOffset = apartmentOnRoof ? drawOffset : offsetAt(windowHeightOf(apartment ? apartment.floorNumber : 1));
        const buildingEnvelopeMargin = 18;
        const coneParts = overviewDirections.map(function (direction, index) {
            const wallOrigin = houseMapFloorPointOrigin(source, apartment.entranceKey, apartmentPoint(direction.midpoint), arrowOrigin);
            const normalPoint = houseMapFloorPointOrigin(source, apartment.entranceKey, apartmentPoint({
                x: direction.midpoint.x + direction.normal.x * 100,
                y: direction.midpoint.y + direction.normal.y * 100,
            }), {
                x: wallOrigin.x + direction.normal.x,
                y: wallOrigin.y + direction.normal.y,
            });
            const cone = viewConeBeyondVolume(matrix, wallOrigin, normalPoint, 78, 31, coneOffset, coneSlice, buildingEnvelopeMargin);
            if (!cone) return null;
            const split = direction.visible === false
                ? {hidden: viewConePath(cone), visible: ''}
                : splitViewConePaths(cone, viewConeLastOccludedRatio(cone, coneSlice, buildingEnvelopeMargin));
            const gradientId = 'wol-house-view-cone-' + index;
            return {
                gradient: '<linearGradient id="' + gradientId + '" gradientUnits="userSpaceOnUse" x1="' + cone.start.x.toFixed(2) + '" y1="' + cone.start.y.toFixed(2) + '" x2="' + cone.end.x.toFixed(2) + '" y2="' + cone.end.y.toFixed(2) + '"><stop offset="0" stop-color="#6f9635" stop-opacity=".88"></stop><stop offset="1" stop-color="#a8cf54" stop-opacity=".18"></stop></linearGradient>',
                hiddenPath: split.hidden
                    ? '<path class="wol-house-map-preview__view-cone wol-house-map-preview__view-cone--hidden" d="' + split.hidden + '"></path>' : '',
                visiblePath: split.visible
                    ? '<path class="wol-house-map-preview__view-cone wol-house-map-preview__view-cone--visible" d="' + split.visible + '" fill="url(#' + gradientId + ')"></path>' : '',
                origin: '<circle class="wol-house-map-preview__view-origin" cx="' + cone.start.x.toFixed(2) + '" cy="' + cone.start.y.toFixed(2) + '" r="3.5"></circle>',
            };
        }).filter(Boolean);
        const coneGradients = coneParts.map(function (part) { return part.gradient; }).join('');
        const hiddenConePaths = coneParts.map(function (part) { return part.hiddenPath; }).join('');
        const visibleConePaths = coneParts.map(function (part) { return part.visiblePath; }).join('');
        const coneOrigins = coneParts.map(function (part) { return part.origin; }).join('');
        const layeredCones = occludedConeLayersMarkup({
            definitions: coneGradients,
            hiddenPaths: hiddenConePaths,
            visiblePaths: visibleConePaths,
            origins: coneOrigins,
            masks: masks,
        });
        const directionLayer = overviewDirections.length
            ? '<svg class="wol-house-map-preview__view-cones" width="1" height="1" aria-hidden="true">' + layeredCones + '</svg>'
            : (apartment ? '<div class="wol-house-map-preview__missing">Для квартиры нет рассчитанных направлений</div>' : '');

        const transform = matrix ? 'matrix3d(' + matrix.map(function (value) { return Number(value.toFixed(10)); }).join(',') + ')' : 'none';
        return '<div class="wol-house-map-preview__plane" style="transform:' + transform + '"><div class="wol-house-map-preview"><div class="wol-house-map-preview__rotated">' + house + '</div></div></div>' + roofLayer + groundLayer + apartmentLayer + directionLayer;
    }

    async function bindHouseApartmentPreview(root, data, signal) {
        const container = root.querySelector('[data-wol-apartment-preview-map]');
        const outline = root.querySelector('[data-wol-house-outline]');
        const summary = root.querySelector('[data-wol-apartment-preview-summary]');
        const placementStatus = root.querySelector('[data-wol-map-placement-status]');
        const placementSave = root.querySelector('[data-wol-map-placement-save]');
        const placementReset = root.querySelector('[data-wol-map-placement-reset]');
        const placementInputs = {};
        root.querySelectorAll('[data-wol-map-placement-input]').forEach(function (input) {
            placementInputs[input.dataset.wolMapPlacementInput] = input;
        });
        const map = data.map || {};
        if (!container || !outline || !map.configured) return;

        const apartments = new Map();
        const houseTopFloorNumber = Math.max(1, Math.max.apply(null, (data.entrances || []).reduce(function (floorNumbers, entrance) {
            return floorNumbers.concat((entrance.floors || []).map(function (floor) { return Number(floor.floorNumber) || 1; }));
        }, [])));
        const sourceFloors = horizontalSourceFloors(data);
        (data.entrances || []).forEach(function (entrance) {
            const topFloorNumber = Math.max.apply(null, (entrance.floors || []).map(function (floor) { return Number(floor.floorNumber); }));
            (entrance.floors || []).forEach(function (floor) {
                const preview = floor.preview || {apartments: [], directions: []};
                const sorted = (preview.apartments || []).slice().sort(function (left, right) {
                    return (left.bbox.minX - right.bbox.minX) || (left.bbox.minY - right.bbox.minY);
                });
                sorted.forEach(function (apartment, apartmentSlot) {
                    apartments.set(apartmentPreviewKey(entrance.entranceKey, floor.id, apartment.apartmentId), {
                        entranceKey: String(entrance.entranceKey),
                        entranceLabel: entrance.label,
                        floorId: Number(floor.id),
                        floor: floor,
                        sourceFloor: sourceFloors[String(entrance.entranceKey)] || null,
                        floorNumber: Number(floor.floorNumber),
                        topFloorNumber: topFloorNumber,
                        floorLabel: floor.title || ('Этаж ' + floor.floorNumber),
                        apartmentId: Number(apartment.apartmentId),
                        apartmentSlot: apartmentSlot,
                        label: apartment.label,
                        bbox: apartment.bbox,
                        polygons: apartment.polygons,
                        directions: (preview.directions || []).filter(function (direction) {
                            return Number(direction.apartmentId) === Number(apartment.apartmentId);
                        }),
                    });
                });
            });
        });

        try {
            const L = await loadLeaflet();
            if (signal.aborted || !container.isConnected) return;
            destroyHouseApartmentPreview(root);
            const nativeMaxZoom = Number(map.maxZoom);
            const previewMaxZoom = nativeMaxZoom + 2;
            const instance = L.map(container, {
                attributionControl: false,
                doubleClickZoom: true,
                scrollWheelZoom: true,
                zoomSnap: .1,
            });
            L.tileLayer(map.tileUrl, {
                minZoom: Number(map.minZoom),
                maxNativeZoom: nativeMaxZoom,
                maxZoom: previewMaxZoom,
                attribution: '',
                tms: false,
            }).addTo(instance);
            const southWest = instance.unproject([0, Number(map.imageHeight)], nativeMaxZoom);
            const northEast = instance.unproject([Number(map.imageWidth), 0], nativeMaxZoom);
            instance.setMaxBounds(L.latLngBounds(southWest, northEast));
            const houseCenter = [Number(map.lat), Number(map.lng)];
            const previewZoom = calibrationPreviewZoom(Number(map.initialZoom), nativeMaxZoom);
            instance.setView(houseCenter, previewZoom);
            L.circleMarker(houseCenter, {
                radius: 10,
                color: '#ffffff',
                fillColor: '#8fa171',
                fillOpacity: 1,
                weight: 4,
            }).addTo(instance);

            const northAngle = data.compass && data.compass.northAngleDeg != null ? Number(data.compass.northAngleDeg) : 0;
            const sourceWidth = 340;
            const sourceHeight = 220;
            const placementStorageKey = 'wol:house-map-placement:' + data.house.id + ':v4';
            const defaultPlacement = {
                lat: houseCenter[0],
                lng: houseCenter[1],
                zoom: previewZoom,
                corners: defaultPerspectiveCorners(sourceWidth, sourceHeight, sourceWidth, -northAngle),
                heightTop: {x: 0, y: 0},
                heightBottom: {x: 0, y: houseTopFloorNumber * 16},
            };
            let placement = {
                lat: defaultPlacement.lat,
                lng: defaultPlacement.lng,
                zoom: defaultPlacement.zoom,
                corners: defaultPlacement.corners.map(function (point) { return {x: point.x, y: point.y}; }),
                heightTop: {x: defaultPlacement.heightTop.x, y: defaultPlacement.heightTop.y},
                heightBottom: {x: defaultPlacement.heightBottom.x, y: defaultPlacement.heightBottom.y},
            };
            placement.heightReferenceFloorNumber = houseTopFloorNumber;
            placement.occluders = [];
            let browserPlacement = null;
            try {
                browserPlacement = JSON.parse(window.localStorage.getItem(placementStorageKey) || 'null');
            } catch (error) {
                browserPlacement = null;
            }
            const serverPlacement = data.layout && data.layout.mapPlacement ? data.layout.mapPlacement : null;
            const savedPlacement = preferredStoredLayout(serverPlacement, browserPlacement) || {};
            placement.heightReferenceFloorNumber = Number(savedPlacement.heightReferenceFloorNumber) || houseTopFloorNumber;
            placement.heightReferenceEntranceKey = String(savedPlacement.heightReferenceEntranceKey || '');
            placement.occluders = Array.isArray(savedPlacement.occluders)
                ? JSON.parse(JSON.stringify(savedPlacement.occluders))
                : [];
            try {
                ['lat', 'lng', 'zoom'].forEach(function (name) {
                    if (Number.isFinite(Number(savedPlacement[name]))) placement[name] = Number(savedPlacement[name]);
                });
                if (Array.isArray(savedPlacement.corners) && savedPlacement.corners.length === 4 && savedPlacement.corners.every(function (point) {
                    return point && Number.isFinite(Number(point.x)) && Number.isFinite(Number(point.y));
                })) {
                    placement.corners = savedPlacement.corners.map(function (point) { return {x: Number(point.x), y: Number(point.y)}; });
                }
                if (savedPlacement.heightTop && savedPlacement.heightBottom
                    && Number.isFinite(Number(savedPlacement.heightTop.x)) && Number.isFinite(Number(savedPlacement.heightTop.y))
                    && Number.isFinite(Number(savedPlacement.heightBottom.x)) && Number.isFinite(Number(savedPlacement.heightBottom.y))) {
                    placement.heightTop = {x: Number(savedPlacement.heightTop.x), y: Number(savedPlacement.heightTop.y)};
                    placement.heightBottom = {x: Number(savedPlacement.heightBottom.x), y: Number(savedPlacement.heightBottom.y)};
                } else if (savedPlacement.floorVector && Number.isFinite(Number(savedPlacement.floorVector.x)) && Number.isFinite(Number(savedPlacement.floorVector.y))) {
                    placement.heightTop = {x: 0, y: 0};
                    placement.heightBottom = {
                        x: Number(savedPlacement.floorVector.x) * houseTopFloorNumber,
                        y: Number(savedPlacement.floorVector.y) * houseTopFloorNumber,
                    };
                }
            } catch (error) {
                placement = {
                    lat: defaultPlacement.lat,
                    lng: defaultPlacement.lng,
                    zoom: defaultPlacement.zoom,
                    corners: defaultPlacement.corners.map(function (point) { return {x: point.x, y: point.y}; }),
                    heightTop: {x: defaultPlacement.heightTop.x, y: defaultPlacement.heightTop.y},
                    heightBottom: {x: defaultPlacement.heightBottom.x, y: defaultPlacement.heightBottom.y},
                };
            }
            const restoredView = restoredPlacementView(placement, houseCenter, previewZoom);
            instance.setView(restoredView.center, restoredView.zoom, {animate: false});
            const previewMarker = L.marker([placement.lat, placement.lng], {
                draggable: true,
                icon: L.divIcon({className: 'wol-house-map-preview__marker', html: '', iconSize: [1, 1], iconAnchor: [.5, .5]}),
                zIndexOffset: 500,
            }).addTo(instance);
            const cornerMarkers = placement.corners.map(function (point, index) {
                return L.marker(houseCenter, {
                    draggable: true,
                    icon: L.divIcon({
                        className: 'wol-house-map-preview__corner-icon',
                        html: '<span>' + (index + 1) + '</span>',
                        iconSize: [30, 30],
                        iconAnchor: [15, 15],
                    }),
                    zIndexOffset: 1200,
                }).addTo(instance);
            });
            const createHeightPointMarker = function (label, modifier) {
                return L.marker(houseCenter, {
                    draggable: true,
                    icon: L.divIcon({
                        className: 'wol-house-map-preview__height-point-icon wol-house-map-preview__height-point-icon--' + modifier,
                        html: '<span>' + label + '</span>',
                        iconSize: [58, 28],
                        iconAnchor: [29, 14],
                    }),
                    zIndexOffset: 1300,
                }).addTo(instance);
            };
            const heightTopMarker = createHeightPointMarker('Верх', 'top');
            const heightBottomMarker = createHeightPointMarker('Низ', 'bottom');
            const heightGuide = L.polyline([houseCenter, houseCenter], {
                color: '#6f9635',
                dashArray: '5 5',
                opacity: .9,
                weight: 2,
                interactive: false,
            }).addTo(instance);
            const windowMarks = L.layerGroup().addTo(instance);
            const frameGuide = L.polygon([houseCenter, houseCenter, houseCenter, houseCenter], {
                color: '#2f6fb3',
                dashArray: '6 6',
                fill: false,
                opacity: .8,
                weight: 1.5,
                interactive: false,
            }).addTo(instance);
            root._wolApartmentPreviewMap = instance;

            let activeUnit = null;
            let activeApartment = null;
            let placementSaveTimer = null;
            let showGround = true;
            const zoomScale = function () { return Math.pow(2, instance.getZoom() - placement.zoom); };
            const syncPlacementControls = function () {
                const width = Math.hypot(placement.corners[1].x - placement.corners[0].x, placement.corners[1].y - placement.corners[0].y);
                if (placementInputs.width) placementInputs.width.value = String(Math.round(width));
                if (placementInputs.rotation) placementInputs.rotation.value = String(Math.round(perspectiveTopEdgeAngle(placement.corners) * 100) / 100);
            };
            const savePlacementBackup = function () {
                try {
                    window.localStorage.setItem(placementStorageKey, JSON.stringify(placement));
                } catch (error) { /* server save remains authoritative */ }
            };
            const savePlacementToServer = async function () {
                savePlacementBackup();
                if (placementSave) placementSave.disabled = true;
                if (placementStatus) placementStatus.textContent = 'Сохраняю привязку на сервере…';
                try {
                    const saved = await request(root.dataset.dashboardUrl + '/layout', {method: 'POST', body: JSON.stringify({map_placement: placement})});
                    data.layout = data.layout || {};
                    data.layout.mapPlacement = saved.mapPlacement;
                    if (placementStatus) placementStatus.textContent = 'Привязка сохранена на сервере.';
                } catch (error) {
                    if (placementStatus) placementStatus.textContent = error.message + ' Резервная копия осталась в этом браузере.';
                } finally {
                    if (placementSave) placementSave.disabled = false;
                }
            };
            const queuePlacementSave = function () {
                savePlacementBackup();
                if (placementStatus) placementStatus.textContent = 'Есть изменения. Автосохранение на сервер…';
                if (placementSaveTimer) window.clearTimeout(placementSaveTimer);
                placementSaveTimer = window.setTimeout(function () {
                    placementSaveTimer = null;
                    savePlacementToServer();
                }, 500);
            };
            const updateCornerMarkers = function () {
                const centerPoint = instance.latLngToLayerPoint(previewMarker.getLatLng());
                const scale = zoomScale();
                placement.corners.forEach(function (corner, index) {
                    cornerMarkers[index].setLatLng(instance.layerPointToLatLng(L.point(centerPoint.x + corner.x * scale, centerPoint.y + corner.y * scale)));
                });
                const topLatLng = instance.layerPointToLatLng(L.point(
                    centerPoint.x + placement.heightTop.x * scale,
                    centerPoint.y + placement.heightTop.y * scale
                ));
                const bottomLatLng = instance.layerPointToLatLng(L.point(
                    centerPoint.x + placement.heightBottom.x * scale,
                    centerPoint.y + placement.heightBottom.y * scale
                ));
                heightTopMarker.setLatLng(topLatLng);
                heightBottomMarker.setLatLng(bottomLatLng);
                heightGuide.setLatLngs([topLatLng, bottomLatLng]);
                frameGuide.setLatLngs(cornerMarkers.map(function (marker) { return marker.getLatLng(); }));
                windowMarks.clearLayers();
                floorWindowMarks(placement.heightTop, placement.heightBottom, Number(placement.heightReferenceFloorNumber) || houseTopFloorNumber).forEach(function (mark) {
                    const point = L.point(centerPoint.x + mark.x * scale, centerPoint.y + mark.y * scale);
                    L.polyline([
                        instance.layerPointToLatLng(point.subtract([8, 0])),
                        instance.layerPointToLatLng(point.add([8, 0])),
                    ], {color: '#6f9635', opacity: .95, weight: 2, interactive: false}).addTo(windowMarks);
                });
            };
            const renderPreviewMarker = function () {
                data.layout = data.layout || {};
                data.layout.mapPlacement = placement;
                const scale = zoomScale();
                const offsets = placement.corners.map(function (point) { return {x: point.x * scale, y: point.y * scale}; });
                const padding = 20;
                const minX = Math.min.apply(null, offsets.map(function (point) { return point.x; }));
                const maxX = Math.max.apply(null, offsets.map(function (point) { return point.x; }));
                const minY = Math.min.apply(null, offsets.map(function (point) { return point.y; }));
                const maxY = Math.max.apply(null, offsets.map(function (point) { return point.y; }));
                const iconWidth = Math.max(1, maxX - minX + padding * 2);
                const iconHeight = Math.max(1, maxY - minY + padding * 2);
                const anchorX = -minX + padding;
                const anchorY = -minY + padding;
                const targetCorners = offsets.map(function (point) { return {x: point.x + anchorX, y: point.y + anchorY}; });
                const matrix = perspectiveMatrixFromCorners(sourceWidth, sourceHeight, targetCorners);
                const levelOffset = activeApartment ? floorLevelOffset(
                    activeApartment.floorNumber,
                    {x: placement.heightTop.x * scale, y: placement.heightTop.y * scale},
                    {x: placement.heightBottom.x * scale, y: placement.heightBottom.y * scale},
                    Number(placement.heightReferenceFloorNumber) || houseTopFloorNumber,
                    activeApartment.topFloorNumber
                ) : {x: 0, y: 0};
                const volumeOffset = {
                    x: (placement.heightBottom.x - placement.heightTop.x) * scale,
                    y: (placement.heightBottom.y - placement.heightTop.y) * scale,
                };
                previewMarker.setIcon(L.divIcon({
                    className: 'wol-house-map-preview__marker',
                    html: houseMapApartmentOverlayMarkup(root, data, activeApartment, matrix, levelOffset, volumeOffset,
                        mapOccluderPolygons(placement, scale, anchorX, anchorY), {showGround: showGround}),
                    iconSize: [iconWidth, iconHeight],
                    iconAnchor: [anchorX, anchorY],
                }));
                previewMarker.setOpacity(1);
                updateCornerMarkers();
            };
            const oldCalibrationControls = container.parentElement.querySelector('[data-wol-extra-calibration]');
            if (oldCalibrationControls) oldCalibrationControls.remove();
            const calibrationControls = document.createElement('div');
            calibrationControls.dataset.wolExtraCalibration = '';
            calibrationControls.style.cssText = 'padding:10px 0;display:flex;gap:8px;flex-wrap:wrap;align-items:center';
            const heightReferenceSelect = document.createElement('select');
            heightReferenceSelect.className = 'form-control';
            heightReferenceSelect.style.width = 'auto';
            heightReferenceSelect.setAttribute('aria-label', 'Подъезд для измерения высоты');
            (data.entrances || []).forEach(function (entrance) {
                const option = document.createElement('option');
                option.value = String(entrance.entranceKey);
                const count = Math.max.apply(null, (entrance.floors || []).map(function (f) { return Number(f.floorNumber); }));
                option.textContent = (entrance.label || entrance.entranceKey) + ' · ' + count + ' этажей';
                option.dataset.floorCount = String(count);
                heightReferenceSelect.appendChild(option);
            });
            heightReferenceSelect.value = placement.heightReferenceEntranceKey || ((data.entrances || []).find(function (e) {
                return Math.max.apply(null, (e.floors || []).map(function (f) { return Number(f.floorNumber); })) === placement.heightReferenceFloorNumber;
            }) || {}).entranceKey || '';
            const referenceLabel = document.createElement('span');
            referenceLabel.textContent = 'Высота по подъезду:';
            const guideLabel = document.createElement('label');
            const guideInput = document.createElement('input');
            guideInput.type = 'checkbox';
            guideLabel.appendChild(guideInput);
            guideLabel.appendChild(document.createTextNode(' Контуры соседних домов'));
            const groundLabel = document.createElement('label');
            const groundInput = document.createElement('input');
            groundInput.type = 'checkbox';
            groundInput.checked = showGround;
            groundLabel.appendChild(groundInput);
            groundLabel.appendChild(document.createTextNode(' Низ дома'));
            const blockerSelect = document.createElement('select');
            blockerSelect.className = 'form-control';
            blockerSelect.style.width = 'auto';
            blockerSelect.setAttribute('aria-label', 'Контур соседнего дома');
            const addBlocker = document.createElement('button');
            addBlocker.type = 'button';
            addBlocker.className = 'btn btn-default btn-sm';
            addBlocker.textContent = 'Обвести соседний дом';
            const finishBlocker = document.createElement('button');
            finishBlocker.type = 'button';
            finishBlocker.className = 'btn btn-success btn-sm';
            finishBlocker.textContent = 'Завершить контур';
            finishBlocker.hidden = true;
            const cancelBlocker = document.createElement('button');
            cancelBlocker.type = 'button';
            cancelBlocker.className = 'btn btn-default btn-sm';
            cancelBlocker.textContent = 'Отмена';
            cancelBlocker.hidden = true;
            const calibrationHint = document.createElement('small');
            calibrationHint.style.cssText = 'flex-basis:100%;color:#687460';
            const placementHint = '«Верх» — на верх стены выбранного подъезда, «Низ» — на землю точно под ним. Чёрточки между ними — окна его этажей: подвиньте точки, чтобы чёрточки легли на ряды окон. Подъезды в горизонтальном плане собирайте как в жизни: разную высоту подъездов расчёт учитывает сам, крыша каждого ляжет на своей высоте. Коричневый пунктир «Низ дома» — где каждый подъезд стоит на земле: он должен лечь на низ стен на картинке.';
            calibrationHint.textContent = placementHint + ' Для правки контура соседа включите контуры и перетащите его точки.';
            [referenceLabel,heightReferenceSelect,guideLabel,groundLabel,blockerSelect,addBlocker,finishBlocker,cancelBlocker,calibrationHint].forEach(function (el) { calibrationControls.appendChild(el); });
            container.parentElement.appendChild(calibrationControls);
            const occluderGuides = L.layerGroup().addTo(instance);
            let blockerDraft = null;
            const relativeMapPoint = function (latlng) {
                const center = instance.latLngToLayerPoint(previewMarker.getLatLng());
                const point = instance.latLngToLayerPoint(latlng);
                const scale = zoomScale();
                return {x: (point.x - center.x) / scale, y: (point.y - center.y) / scale};
            };
            const occluderLatLng = function (point) {
                const center = instance.latLngToLayerPoint(previewMarker.getLatLng());
                const scale = zoomScale();
                return instance.layerPointToLatLng(L.point(center.x + point.x * scale, center.y + point.y * scale));
            };
            const refreshBlockerSelect = function () {
                const selected = blockerSelect.value;
                blockerSelect.replaceChildren();
                (placement.occluders || []).forEach(function (item, index) {
                    const option = document.createElement('option');
                    option.value = String(index);
                    option.textContent = item.label || ('Соседний дом ' + (index + 1));
                    blockerSelect.appendChild(option);
                });
                if (selected) blockerSelect.value = selected;
                blockerSelect.hidden = !(placement.occluders || []).length;
            };
            const drawOccluderGuides = function () {
                occluderGuides.clearLayers();
                if (!guideInput.checked && !blockerDraft) return;
                const items = blockerDraft ? [{label: 'Новый контур', points: blockerDraft}] : (placement.occluders || []);
                items.forEach(function (item, index) {
                    const coordinates = item.points.map(occluderLatLng);
                    if (coordinates.length > 1) L.polygon(coordinates, {color:'#b77820',weight:2,fillOpacity:.08,interactive:false}).addTo(occluderGuides);
                    if (!blockerDraft && String(index) !== blockerSelect.value) return;
                    item.points.forEach(function (point, vertex) {
                        const handle = L.marker(occluderLatLng(point), {
                            draggable: !blockerDraft,
                            icon: L.divIcon({className:'wol-house-map-preview__corner-icon',html:'<span>•</span>',iconSize:[22,22],iconAnchor:[11,11]}),
                            zIndexOffset: 1400,
                        }).addTo(occluderGuides);
                        handle.on('dragend', function () {
                            item.points[vertex] = relativeMapPoint(handle.getLatLng());
                            renderPreviewMarker();
                            drawOccluderGuides();
                            queuePlacementSave();
                        });
                    });
                });
            };
            heightReferenceSelect.addEventListener('change', function () {
                const option = heightReferenceSelect.selectedOptions[0];
                placement.heightReferenceEntranceKey = option.value;
                placement.heightReferenceFloorNumber = Number(option.dataset.floorCount);
                renderPreviewMarker();
                queuePlacementSave();
            }, {signal: signal});
            guideInput.addEventListener('change', drawOccluderGuides, {signal: signal});
            groundInput.addEventListener('change', function () {
                showGround = groundInput.checked;
                renderPreviewMarker();
            }, {signal: signal});
            blockerSelect.addEventListener('change', drawOccluderGuides, {signal: signal});
            addBlocker.addEventListener('click', function () {
                blockerDraft = [];
                guideInput.checked = true;
                addBlocker.disabled = true;
                finishBlocker.hidden = false;
                finishBlocker.disabled = true;
                cancelBlocker.hidden = false;
                calibrationHint.textContent = 'Кликайте по внешнему контуру видимого соседнего здания. Затем нажмите «Завершить контур».';
                drawOccluderGuides();
            }, {signal: signal});
            const stopBlockerDrawing = function () {
                blockerDraft = null;
                addBlocker.disabled = false;
                finishBlocker.hidden = true;
                cancelBlocker.hidden = true;
                calibrationHint.textContent = placementHint + ' Контур соседа можно править перетаскиванием точек.';
                drawOccluderGuides();
            };
            cancelBlocker.addEventListener('click', stopBlockerDrawing, {signal: signal});
            finishBlocker.addEventListener('click', function () {
                if (!blockerDraft || blockerDraft.length < 3) return;
                placement.occluders.push({label:'Соседний дом ' + (placement.occluders.length + 1), points:blockerDraft});
                blockerSelect.value = String(placement.occluders.length - 1);
                refreshBlockerSelect();
                stopBlockerDrawing();
                renderPreviewMarker();
                queuePlacementSave();
            }, {signal: signal});
            instance.on('click', function (event) {
                if (!blockerDraft || blockerDraft.length >= 80) return;
                blockerDraft.push(relativeMapPoint(event.latlng));
                finishBlocker.disabled = blockerDraft.length < 3;
                drawOccluderGuides();
            });
            instance.on('zoomend', drawOccluderGuides);
            previewMarker.on('drag', drawOccluderGuides);
            signal.addEventListener('abort', function () { calibrationControls.remove(); }, {once: true});
            refreshBlockerSelect();

            const resetPreview = function (unit) {
                if (activeUnit !== unit) return;
                unit.classList.remove('is-hovered');
                activeUnit = null;
                activeApartment = null;
                renderPreviewMarker();
                if (summary) summary.textContent = 'Наведите на квартиру в схеме дома';
            };
            const showApartmentPreview = function (unit) {
                const apartment = apartments.get(apartmentPreviewKey(unit.dataset.entranceKey, unit.dataset.floorId, unit.dataset.apartmentId));
                if (!apartment) return;
                if (activeUnit && activeUnit !== unit) activeUnit.classList.remove('is-hovered');
                activeUnit = unit;
                activeApartment = apartment;
                unit.classList.add('is-hovered');
                const directionLabels = apartment.directions.map(function (direction) { return direction.direction; }).filter(function (direction, index, values) { return values.indexOf(direction) === index; });
                renderPreviewMarker();
                if (summary) {
                    summary.textContent = apartment.label + ' · ' + apartment.entranceLabel + ' · ' + apartment.floorLabel + ' · окна: ' + (directionLabels.join(', ') || 'не рассчитаны') +
                        (apartment.onRoofOnPicture ? ' · место на картинке закрыто, план показан на крыше подъезда'
                            : apartment.hiddenOnPicture ? ' · на картинке окон не видно, показана пунктиром' : '');
                }
            };
            root.addEventListener('wol:horizontal-plan-change', renderPreviewMarker, {signal: signal});
            outline.querySelectorAll('[data-wol-house-apartment]').forEach(function (unit) {
                unit.addEventListener('pointerenter', function () { showApartmentPreview(unit); }, {signal: signal});
                unit.addEventListener('pointerleave', function () { resetPreview(unit); }, {signal: signal});
            });
            Object.keys(placementInputs).forEach(function (name) {
                placementInputs[name].addEventListener('input', function () {
                    const value = Number(placementInputs[name].value);
                    if (!Number.isFinite(value)) return;
                    if (name === 'width') placement.corners = resizePerspectiveCorners(placement.corners, Math.min(1200, Math.max(120, value)));
                    if (name === 'rotation') placement.corners = rotatePerspectiveCorners(placement.corners, value);
                    renderPreviewMarker();
                    queuePlacementSave();
                }, {signal: signal});
            });
            previewMarker.on('drag', updateCornerMarkers);
            previewMarker.on('dragend', function () {
                const point = previewMarker.getLatLng();
                placement.lat = point.lat;
                placement.lng = point.lng;
                queuePlacementSave();
            });
            [['heightTop', heightTopMarker], ['heightBottom', heightBottomMarker]].forEach(function (entry) {
                const placementName = entry[0];
                const marker = entry[1];
                marker.on('drag', function () {
                    const centerPoint = instance.latLngToLayerPoint(previewMarker.getLatLng());
                    const heightPoint = instance.latLngToLayerPoint(marker.getLatLng());
                    const scale = zoomScale();
                    placement[placementName] = {
                        x: (heightPoint.x - centerPoint.x) / scale,
                        y: (heightPoint.y - centerPoint.y) / scale,
                    };
                    renderPreviewMarker();
                });
                marker.on('dragend', function () {
                    queuePlacementSave();
                });
            });
            cornerMarkers.forEach(function (cornerMarker, index) {
                cornerMarker.on('drag', function () {
                    const centerPoint = instance.latLngToLayerPoint(previewMarker.getLatLng());
                    const cornerPoint = instance.latLngToLayerPoint(cornerMarker.getLatLng());
                    const scale = zoomScale();
                    placement.corners[index] = {
                        x: (cornerPoint.x - centerPoint.x) / scale,
                        y: (cornerPoint.y - centerPoint.y) / scale,
                    };
                    renderPreviewMarker();
                    syncPlacementControls();
                });
                cornerMarker.on('dragend', function () {
                    queuePlacementSave();
                });
            });
            instance.on('zoomend', renderPreviewMarker);
            if (placementSave) {
                placementSave.addEventListener('click', function () {
                    if (placementSaveTimer) window.clearTimeout(placementSaveTimer);
                    placementSaveTimer = null;
                    savePlacementToServer();
                }, {signal: signal});
            }
            if (placementReset) {
                placementReset.addEventListener('click', function () {
                    placement = {
                        lat: defaultPlacement.lat,
                        lng: defaultPlacement.lng,
                        zoom: defaultPlacement.zoom,
                        corners: defaultPlacement.corners.map(function (point) { return {x: point.x, y: point.y}; }),
                        heightTop: {x: defaultPlacement.heightTop.x, y: defaultPlacement.heightTop.y},
                        heightBottom: {x: defaultPlacement.heightBottom.x, y: defaultPlacement.heightBottom.y},
                        heightReferenceFloorNumber: placement.heightReferenceFloorNumber,
                        heightReferenceEntranceKey: placement.heightReferenceEntranceKey,
                        occluders: placement.occluders || [],
                    };
                    previewMarker.setLatLng(houseCenter);
                    syncPlacementControls();
                    renderPreviewMarker();
                    queuePlacementSave();
                }, {signal: signal});
            }
            syncPlacementControls();
            renderPreviewMarker();
            if (placementStatus) placementStatus.textContent = serverPlacement ? 'Загружена привязка с сервера.' : (browserPlacement ? 'Загружена резервная копия из браузера. Сохраните её на сервере.' : 'Двигайте точки 1–4, пока план не ляжет на крыши дома.');

            let centeredWhenVisible = false;
            const refreshSize = function () {
                if (signal.aborted || !container.isConnected || container.clientWidth <= 0 || container.clientHeight <= 0) return;
                window.requestAnimationFrame(function () {
                    if (signal.aborted || !container.isConnected) return;
                    instance.invalidateSize({pan: false});
                    if (!centeredWhenVisible) {
                        instance.setView(restoredView.center, restoredView.zoom, {animate: false});
                        centeredWhenVisible = true;
                    }
                });
            };
            if (typeof window.ResizeObserver === 'function') {
                root._wolApartmentPreviewResizeObserver = new ResizeObserver(refreshSize);
                root._wolApartmentPreviewResizeObserver.observe(container);
            }
            window.setTimeout(refreshSize, 0);
            signal.addEventListener('abort', function () {
                if (placementSaveTimer) window.clearTimeout(placementSaveTimer);
                destroyHouseApartmentPreview(root);
            }, {once: true});
        } catch (error) {
            container.innerHTML = '<div class="wol-horizontal-plan__map-error">' + escapeHtml(error.message) + '</div>';
        }
    }

    function bindHorizontalHousePlan(root, data, signal) {
        const panel = root.querySelector('[data-wol-house-plan]');
        if (!panel) return;
        const svg = panel.querySelector('[data-wol-horizontal-svg]');
        if (!svg) return;
        const viewport = panel.querySelector('.wol-horizontal-plan__viewport');
        const initialViewBox = {
            x: svg.viewBox.baseVal.x,
            y: svg.viewBox.baseVal.y,
            width: svg.viewBox.baseVal.width,
            height: svg.viewBox.baseVal.height,
        };
        const fitWorkspace = function () {
            if (!viewport || !svg.isConnected) return;
            let fitted = initialViewBox;
            if (window.matchMedia('(min-width: 1501px)').matches) {
                fitted = horizontalWorkspaceViewBox(initialViewBox, svg.clientWidth, viewport.clientHeight);
            }
            svg.setAttribute('viewBox', [fitted.x, fitted.y, fitted.width, fitted.height].join(' '));
        };
        if (typeof window.ResizeObserver === 'function' && viewport) {
            const workspaceObserver = new ResizeObserver(function () { window.requestAnimationFrame(fitWorkspace); });
            workspaceObserver.observe(viewport);
            signal.addEventListener('abort', function () { workspaceObserver.disconnect(); }, {once: true});
        }
        window.addEventListener('resize', fitWorkspace, {signal: signal});
        window.requestAnimationFrame(fitWorkspace);
        const storageKey = 'wol:horizontal-house-plan:' + data.house.id + ':v1';
        let browserStored = null;
        try {
            browserStored = JSON.parse(window.localStorage.getItem(storageKey) || 'null');
        } catch (error) {
            browserStored = null;
        }
        const serverStored = data.layout && data.layout.horizontal ? data.layout.horizontal : null;
        const selectedStored = preferredStoredLayout(serverStored, browserStored);
        const stored = selectedStored && selectedStored.layers ? selectedStored.layers : {};

        const items = new Map();
        panel.querySelectorAll('[data-wol-horizontal-layer]').forEach(function (layer) {
            const key = layer.dataset.entranceKey;
            const defaults = {x: Number(layer.dataset.defaultX), y: Number(layer.dataset.defaultY), rotation: 0, scale: 1, flipX: false, flipY: false};
            const saved = stored[key];
            const usableSaved = saved && Number(saved.sourceFloorId) === Number(layer.dataset.sourceFloorId) && String(saved.geometryHash || '') === String(layer.dataset.geometryHash || '');
            items.set(key, {
                key: key,
                layer: layer,
                transform: layer.querySelector('[data-wol-horizontal-transform]'),
                sourceFloorId: Number(layer.dataset.sourceFloorId),
                geometryHash: layer.dataset.geometryHash || '',
                width: Number(layer.dataset.width),
                height: Number(layer.dataset.height),
                defaults: defaults,
                values: usableSaved ? Object.assign({}, defaults, saved) : Object.assign({}, defaults),
            });
        });
        if (!items.size) return;

        const status = panel.querySelector('[data-wol-horizontal-status]');
        const activeLabel = panel.querySelector('[data-wol-horizontal-active-label]');
        const inputs = {};
        panel.querySelectorAll('[data-wol-horizontal-input]').forEach(function (input) { inputs[input.dataset.wolHorizontalInput] = input; });
        let activeKey = items.keys().next().value;
        let dirty = false;
        let drag = null;
        let horizontalSaveTimer = null;
        const saveButton = panel.querySelector('[data-wol-horizontal-save]');

        const setPrototypeStatus = function (message, isError) {
            status.textContent = message || '';
            status.classList.toggle('is-error', Boolean(isError));
        };
        const applyItem = function (item) {
            const values = item.values;
            const flipX = values.flipX ? -1 : 1;
            const flipY = values.flipY ? -1 : 1;
            item.layer.setAttribute('transform', 'translate(' + values.x + ' ' + values.y + ')');
            item.transform.setAttribute('transform', 'translate(' + (item.width / 2) + ' ' + (item.height / 2) + ') rotate(' + values.rotation + ') scale(' + (values.scale * flipX) + ' ' + (values.scale * flipY) + ') translate(' + (-item.width / 2) + ' ' + (-item.height / 2) + ')');
        };
        const syncControls = function () {
            const item = items.get(activeKey);
            if (!item) return;
            inputs.x.value = Math.round(item.values.x * 100) / 100;
            inputs.y.value = Math.round(item.values.y * 100) / 100;
            inputs.rotation.value = Math.round(item.values.rotation * 100) / 100;
            inputs.scale.value = Math.round(item.values.scale * 1000) / 1000;
            inputs.flipX.checked = Boolean(item.values.flipX);
            inputs.flipY.checked = Boolean(item.values.flipY);
            const button = panel.querySelector('[data-wol-horizontal-source="' + CSS.escape(activeKey) + '"]');
            activeLabel.textContent = button ? button.textContent.trim() : activeKey;
        };
        const selectItem = function (key) {
            if (!items.has(key)) return;
            activeKey = key;
            items.forEach(function (item, itemKey) { item.layer.classList.toggle('is-active', itemKey === key); });
            panel.querySelectorAll('[data-wol-horizontal-source]').forEach(function (button) { button.classList.toggle('is-active', button.dataset.wolHorizontalSource === key); });
            syncControls();
        };
        const serializedHorizontalLayout = function () {
            const layers = {};
            items.forEach(function (item, key) {
                layers[key] = Object.assign({sourceFloorId: item.sourceFloorId, geometryHash: item.geometryHash}, item.values);
            });
            return {layers: layers};
        };
        const saveBrowserBackup = function (layout) {
            try { window.localStorage.setItem(storageKey, JSON.stringify(layout)); } catch (error) { /* server save remains authoritative */ }
        };
        const saveHorizontalToServer = async function () {
            const layout = serializedHorizontalLayout();
            saveBrowserBackup(layout);
            if (saveButton) saveButton.disabled = true;
            setPrototypeStatus('Сохраняю макет на сервере…');
            try {
                const saved = await request(root.dataset.dashboardUrl + '/layout', {method: 'POST', body: JSON.stringify({horizontal_layout: layout})});
                data.layout = data.layout || {};
                data.layout.horizontal = saved.horizontal;
                dirty = false;
                setPrototypeStatus('Макет сохранён на сервере.');
            } catch (error) {
                setPrototypeStatus(error.message + ' Резервная копия осталась в этом браузере.', true);
            } finally {
                if (saveButton) saveButton.disabled = false;
            }
        };
        const queueHorizontalSave = function () {
            if (horizontalSaveTimer) window.clearTimeout(horizontalSaveTimer);
            horizontalSaveTimer = window.setTimeout(function () {
                horizontalSaveTimer = null;
                saveHorizontalToServer();
            }, 500);
        };
        const changed = function () {
            dirty = true;
            saveBrowserBackup(serializedHorizontalLayout());
            setPrototypeStatus('Есть изменения. Автосохранение на сервер…');
            queueHorizontalSave();
            root.dispatchEvent(new CustomEvent('wol:horizontal-plan-change'));
        };

        items.forEach(function (item) {
            applyItem(item);
            item.layer.addEventListener('pointerdown', function (event) {
                selectItem(item.key);
                const viewBox = svg.viewBox.baseVal;
                const rect = svg.getBoundingClientRect();
                drag = {pointerId: event.pointerId, item: item, startX: event.clientX, startY: event.clientY, x: item.values.x, y: item.values.y, ratioX: viewBox.width / rect.width, ratioY: viewBox.height / rect.height};
                svg.setPointerCapture(event.pointerId);
                event.preventDefault();
            }, {signal: signal});
        });
        svg.addEventListener('pointermove', function (event) {
            if (!drag || drag.pointerId !== event.pointerId) return;
            drag.item.values.x = drag.x + (event.clientX - drag.startX) * drag.ratioX;
            drag.item.values.y = drag.y + (event.clientY - drag.startY) * drag.ratioY;
            applyItem(drag.item);
            syncControls();
            changed();
        }, {signal: signal});
        const stopDrag = function (event) {
            if (!drag || drag.pointerId !== event.pointerId) return;
            if (svg.hasPointerCapture(event.pointerId)) svg.releasePointerCapture(event.pointerId);
            drag = null;
        };
        svg.addEventListener('pointerup', stopDrag, {signal: signal});
        svg.addEventListener('pointercancel', stopDrag, {signal: signal});

        panel.querySelectorAll('[data-wol-horizontal-source]').forEach(function (button) {
            button.addEventListener('click', function () { selectItem(button.dataset.wolHorizontalSource); }, {signal: signal});
        });
        Object.keys(inputs).forEach(function (name) {
            inputs[name].addEventListener('input', function () {
                const item = items.get(activeKey);
                if (!item) return;
                if (name === 'flipX' || name === 'flipY') item.values[name] = inputs[name].checked;
                else {
                    const value = Number(inputs[name].value);
                    if (!Number.isFinite(value)) return;
                    item.values[name] = name === 'scale' ? Math.min(20, Math.max(.05, value)) : value;
                }
                applyItem(item);
                changed();
            }, {signal: signal});
        });
        panel.querySelector('[data-wol-horizontal-opacity]').addEventListener('input', function (event) {
            const item = items.get(activeKey);
            if (item) item.layer.style.opacity = event.target.value;
        }, {signal: signal});
        panel.querySelector('[data-wol-horizontal-zoom]').addEventListener('input', function (event) {
            svg.style.width = event.target.value + '%';
        }, {signal: signal});
        saveButton.addEventListener('click', function () {
            if (horizontalSaveTimer) window.clearTimeout(horizontalSaveTimer);
            horizontalSaveTimer = null;
            saveHorizontalToServer();
        }, {signal: signal});
        panel.querySelector('[data-wol-horizontal-reset]').addEventListener('click', function () {
            try { window.localStorage.removeItem(storageKey); } catch (error) { /* storage may be unavailable */ }
            items.forEach(function (item) { item.values = Object.assign({}, item.defaults); item.layer.style.opacity = ''; applyItem(item); });
            panel.querySelector('[data-wol-horizontal-opacity]').value = '1';
            dirty = false;
            syncControls();
            setPrototypeStatus('Расположение сброшено.');
            root.dispatchEvent(new CustomEvent('wol:horizontal-plan-change'));
        }, {signal: signal});
        window.addEventListener('beforeunload', function (event) {
            if (!dirty) return;
            event.preventDefault();
            event.returnValue = '';
        }, {signal: signal});
        signal.addEventListener('abort', function () {
            if (horizontalSaveTimer) window.clearTimeout(horizontalSaveTimer);
        }, {once: true});

        selectItem(activeKey);
        setPrototypeStatus(serverStored ? 'Загружен макет с сервера.' : (Object.keys(stored).length ? 'Загружена резервная копия из этого браузера. Сохраните её на сервере.' : 'Перетащите подъезды и настройте активный слой.'));
    }

    function houseAssemblyMarkup(root, data) {
        const northAngle = data.compass && data.compass.northAngleDeg != null ? data.compass.northAngleDeg : 0;
        const columnWidth = 330;
        const columnGap = 18;
        const headerHeight = 42;
        const floorHeight = 158;
        const placed = data.entrances.map(function (entrance) {
            return {entrance: entrance, floorLevels: entranceFloorLevels(entrance)};
        });
        const maxLevel = Math.max.apply(null, placed.map(function (item) { return item.floorLevels.top; }).concat([1]));
        const totalWidth = data.entrances.length * columnWidth + Math.max(0, data.entrances.length - 1) * columnGap;
        const totalHeight = headerHeight + maxLevel * floorHeight;
        const drawing = placed.map(function (item, entranceIndex) {
            const x = entranceIndex * (columnWidth + columnGap);
            const cells = [];
            for (let level = item.floorLevels.top; level >= 1; level -= 1) {
                const y = headerHeight + (maxLevel - level) * floorHeight;
                const floors = item.floorLevels.levels[level] || [];
                if (!floors.length) {
                    cells.push('<g class="wol-house-floor wol-house-floor--missing"><title>' + escapeHtml(missingLevelTitle(item.entrance, level)) + '</title>' +
                        '<rect x="' + x + '" y="' + y + '" width="' + columnWidth + '" height="' + (floorHeight - 8) + '" rx="7" style="fill:#f4f5f7;stroke:#c9ccd1;stroke-dasharray:6 4"></rect>' +
                        '<text x="' + (x + columnWidth / 2) + '" y="' + (y + (floorHeight - 8) / 2 + 5) + '" text-anchor="middle" style="fill:#80868b;font-size:13px">' + level + ' этаж · нет квартир</text></g>');
                    continue;
                }
                const width = columnWidth / floors.length;
                floors.forEach(function (floor, index) {
                    cells.push(houseFloorSvgMarkup(root, floor, northAngle, x + index * width, y, width - (floors.length > 1 ? 4 : 0), floorHeight - 8));
                });
                if (floors.length > 1) {
                    cells.push('<g class="wol-house-floor-conflict"><title>' + escapeHtml(duplicateLevelTitle(item.entrance, level, floors)) + '</title>' +
                        '<rect x="' + (x - 2) + '" y="' + (y - 2) + '" width="' + (columnWidth + 4) + '" height="' + (floorHeight - 4) + '" rx="8" style="fill:none;stroke:#c62828;stroke-width:3"></rect></g>');
                }
            }
            return '<g class="wol-house-assembly__entrance"><text class="wol-house-assembly__entrance-title" x="' + (x + columnWidth / 2) + '" y="25">' + escapeHtml(item.entrance.label) + '</text>' + cells.join('') + '</g>';
        }).join('');
        const svg = '<svg class="wol-house-assembly__svg" width="' + totalWidth + '" height="' + totalHeight + '" viewBox="0 0 ' + totalWidth + ' ' + totalHeight + '" role="img" aria-label="Единая служебная схема дома">' + drawing + '</svg>';

        return '<section class="wol-section wol-house-assembly-section" id="wol-floor-assembly"><h3 class="wol-section__title">Детальные планы этажей</h3><p class="text-muted">Диагностические планы с реальной SVG-геометрией квартир. Нажмите на этаж, чтобы открыть его.</p><div class="wol-house-assembly">' + svg + '</div></section>';
    }

    function publicVisibilityMarkup(root, data) {
        const enabled = Boolean(data.layout && data.layout.publicEnabled);
        const groupName = 'wol_public_visibility_' + String(root.dataset.houseId || 'house');
        const detachedForm = 'wol-public-visibility-detached-' + String(root.dataset.houseId || 'house');

        return '<section class="wol-section wol-public-visibility" aria-labelledby="wol-public-visibility-title">' +
            '<div class="wol-public-visibility__copy"><h3 class="wol-section__title" id="wol-public-visibility-title">Вывести вид из окон</h3><p>Тестовый рубильник публичного вывода. Сам блок на сайте подключим отдельно.</p></div>' +
            '<div class="wol-public-visibility__control" role="radiogroup" aria-label="Вывести вид из окон">' +
            '<label class="wol-public-visibility__option"><input type="radio" name="' + groupName + '" value="1" form="' + detachedForm + '" data-wol-public-visibility' + (enabled ? ' checked' : '') + '><span>Да</span></label>' +
            '<label class="wol-public-visibility__option"><input type="radio" name="' + groupName + '" value="0" form="' + detachedForm + '" data-wol-public-visibility' + (!enabled ? ' checked' : '') + '><span>Нет</span></label>' +
            '</div><span class="wol-public-visibility__status" data-wol-public-visibility-status aria-live="polite"></span></section>';
    }

    function bindPublicVisibility(root, data, signal) {
        const inputs = Array.from(root.querySelectorAll('[data-wol-public-visibility]'));
        const status = root.querySelector('[data-wol-public-visibility-status]');
        if (!inputs.length || !status) return;

        let current = Boolean(data.layout && data.layout.publicEnabled);
        const sync = function () {
            inputs.forEach(function (input) {
                input.checked = (input.value === '1') === current;
            });
        };
        const setVisibilityStatus = function (message, isError) {
            status.textContent = message || '';
            status.classList.toggle('wol-public-visibility__status--error', Boolean(isError));
        };

        inputs.forEach(function (input) {
            input.addEventListener('change', async function () {
                if (!input.checked) return;
                const enabled = input.value === '1';
                inputs.forEach(function (item) { item.disabled = true; });
                setVisibilityStatus('Сохраняю…', false);
                try {
                    const saved = await request(root.dataset.visibilityUrl, {
                        method: 'POST',
                        body: JSON.stringify({public_enabled: enabled}),
                    });
                    current = Boolean(saved.publicEnabled);
                    data.layout = data.layout || {};
                    data.layout.publicEnabled = current;
                    sync();
                    setVisibilityStatus(current ? 'Сохранено: вывод включён.' : 'Сохранено: вывод выключен.', false);
                } catch (error) {
                    sync();
                    setVisibilityStatus(error.message, true);
                } finally {
                    inputs.forEach(function (item) { item.disabled = false; });
                }
            }, {signal: signal});
        });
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
            laterSteps = horizontalHousePlanMarkup(data) +
                houseOutlineMarkup(root, data) +
                '<section class="wol-section"><h3 class="wol-section__title">Шаг 2. Сформированные подъезды</h3><div class="wol-grid">' + entrances + '</div></section>' +
                '<section class="wol-section"><h3 class="wol-section__title">Шаг 3. Выберите представителя типовой схемы</h3><p class="text-muted">Этажи объединены только при полном совпадении координат. Разметка представителя применяется ко всей группе.</p><div class="wol-grid">' + layouts + invalidFloors + '</div></section>' +
                '<section class="wol-section wol-panel"><h3 class="wol-section__title">Шаги 4–5</h3><p>В редакторе отметьте фасадные стены с окнами один раз для одинаковой типовой схемы, выполните расчёт и нажмите «Сохранить макет».</p></section>' +
                houseAssemblyMarkup(root, data);
        }

        return publicVisibilityMarkup(root, data) + '<section class="wol-section"><h3 class="wol-section__title">Шаг 1. Укажите север для всего дома</h3><div class="wol-grid">' + compassCard + '</div><div class="wol-actions"><button type="button" class="btn btn-success" data-wol-save-compasses>Сохранить компас и продолжить</button><button type="button" class="btn btn-secondary" data-wol-reload>Обновить данные</button></div></section>' + laterSteps;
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
            destroyHouseMapPreview(root);
            destroyHouseApartmentPreview(root);
            container.innerHTML = dashboardMarkup(root, data);
            bindPublicVisibility(root, data, controller.signal);
            bindCompass(root.querySelector('[data-wol-house-compass]'), controller.signal);
            bindHorizontalHousePlan(root, data, controller.signal);
            bindHouseMapPreview(root, data, controller.signal);
            bindHouseApartmentPreview(root, data, controller.signal);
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
