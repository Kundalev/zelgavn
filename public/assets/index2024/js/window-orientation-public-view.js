(function () {
    'use strict';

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
            equations.push([point.x, point.y, 1, 0, 0, 0, -target.x * point.x, -target.x * point.y]);
            values.push(target.x);
            equations.push([0, 0, 0, point.x, point.y, 1, -target.y * point.x, -target.y * point.y]);
            values.push(target.y);
        });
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

    function viewConeGeometry(matrix, wallOrigin, wallNormalPoint, length, halfWidth) {
        const start = projectPerspectivePoint(matrix, wallOrigin);
        const toward = projectPerspectivePoint(matrix, wallNormalPoint);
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
            const origin = item && item.origin;
            const normalPoint = item && item.normalPoint;
            if (!origin || !normalPoint) return;
            const normalX = Number(normalPoint.x) - Number(origin.x);
            const normalY = Number(normalPoint.y) - Number(origin.y);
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
                group = {direction: direction, originX: 0, originY: 0, unitX: 0, unitY: 0, count: 0, visible: null};
                groups.push(group);
            }
            group.originX += Number(origin.x);
            group.originY += Number(origin.y);
            group.unitX += unitX;
            group.unitY += unitY;
            group.count += 1;
            if (typeof item.visible === 'boolean') group.visible = group.visible === true || item.visible;
        });

        return groups.map(function (group) {
            const magnitude = Math.hypot(group.unitX, group.unitY) || 1;
            const origin = {
                x: group.originX / group.count,
                y: group.originY / group.count,
            };
            const merged = {
                direction: group.direction,
                origin: origin,
                normalPoint: {
                    x: origin.x + group.unitX / magnitude * 100,
                    y: origin.y + group.unitY / magnitude * 100,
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

    function transformLayerPoint(layer, point) {
        const viewBox = layer.viewBox || {};
        const width = Number(viewBox.width);
        const height = Number(viewBox.height);
        const centerX = width / 2;
        const centerY = height / 2;
        const localX = Number(point.x) - Number(viewBox.minX || 0);
        const localY = Number(point.y) - Number(viewBox.minY || 0);
        const scale = Number(layer.scale || 1);
        const flipX = layer.flipX ? -1 : 1;
        const flipY = layer.flipY ? -1 : 1;
        const radians = Number(layer.rotation || 0) * Math.PI / 180;
        const x = (localX - centerX) * scale * flipX;
        const y = (localY - centerY) * scale * flipY;

        return {
            x: Number(layer.x || 0) + centerX + x * Math.cos(radians) - y * Math.sin(radians),
            y: Number(layer.y || 0) + centerY + x * Math.sin(radians) + y * Math.cos(radians),
        };
    }

    function composePlane(layers, apartment) {
        const transformedLayers = (layers || []).map(function (layer) {
            const transformPolygons = function (polygons) {
                return (polygons || []).map(function (polygon) {
                    return polygon.map(function (point) { return transformLayerPoint(layer, point); });
                });
            };
            const levelPolygons = Array.isArray(layer.levelPolygons)
                ? layer.levelPolygons
                : layer.polygons;

            return {
                entranceKey: String(layer.entranceKey),
                layer: layer,
                referencePolygons: transformPolygons(layer.polygons),
                levelPolygons: layer.activeAtLevel === false ? [] : transformPolygons(levelPolygons),
            };
        });
        const referencePolygonsRaw = transformedLayers.flatMap(function (item) { return item.referencePolygons; });
        const housePolygonsRaw = transformedLayers.flatMap(function (item) { return item.levelPolygons; });
        const points = referencePolygonsRaw.flat();
        if (!points.length) return null;

        const padding = 45;
        const minX = Math.min.apply(null, points.map(function (point) { return point.x; })) - padding;
        const maxX = Math.max.apply(null, points.map(function (point) { return point.x; })) + padding;
        const minY = Math.min.apply(null, points.map(function (point) { return point.y; })) - padding;
        const maxY = Math.max.apply(null, points.map(function (point) { return point.y; })) + padding;
        const width = Math.max(1, maxX - minX);
        const height = Math.max(1, maxY - minY);
        const normalize = function (point) {
            return {
                x: 20 + ((point.x - minX) / width) * 300,
                y: 35 + ((point.y - minY) / height) * 150,
            };
        };
        const source = transformedLayers.find(function (item) {
            return item.entranceKey === String(apartment && apartment.entranceKey);
        });
        if (!source) return null;

        const apartmentPolygons = (apartment.polygons || []).map(function (polygon) {
            return polygon.map(function (point) { return normalize(transformLayerPoint(source.layer, point)); });
        });
        const directions = (apartment.directions || []).map(function (direction) {
            const midpoint = direction.midpoint;
            const normal = direction.normal;
            return {
                direction: direction.direction || '',
                origin: normalize(transformLayerPoint(source.layer, midpoint)),
                normalPoint: normalize(transformLayerPoint(source.layer, {
                    x: Number(midpoint.x) + Number(normal.x) * 100,
                    y: Number(midpoint.y) + Number(normal.y) * 100,
                })),
            };
        });

        const houseLayers = transformedLayers.map(function (item) {
            return {
                entranceKey: item.entranceKey,
                topFloorNumber: Number(item.layer.topFloorNumber),
                polygons: item.levelPolygons.map(function (polygon) { return polygon.map(normalize); }),
            };
        }).filter(function (item) { return item.polygons.length; });

        const bodies = transformedLayers.map(function (item) {
            const drawn = Array.isArray(item.layer.bodyPolygons) && item.layer.bodyPolygons.length
                ? item.layer.bodyPolygons
                : item.layer.polygons;
            return {
                entranceKey: item.entranceKey,
                topFloorNumber: Number(item.layer.topFloorNumber),
                outline: bodyOutline(drawn).map(function (polygon) {
                    return polygon.map(function (point) { return normalize(transformLayerPoint(item.layer, point)); });
                }),
            };
        });

        return {
            houseLayers: houseLayers,
            bodies: bodies,
            housePolygons: houseLayers.flatMap(function (item) { return item.polygons; }),
            selectedTopFloorNumber: Number(source.layer.topFloorNumber),
            apartmentPolygons: apartmentPolygons,
            directions: directions,
        };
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

    function heightLevelOffset(height, heightTop, heightBottom, heightReferenceFloorNumber) {
        const reference = roofHeightOf(Math.max(1, Number(heightReferenceFloorNumber) || 1));
        const ratio = (reference - Number(height || 0)) / reference;
        return {
            x: (Number(heightBottom.x || 0) - Number(heightTop.x || 0)) * ratio,
            y: (Number(heightBottom.y || 0) - Number(heightTop.y || 0)) * ratio,
        };
    }

    // a flat's floor; roofFloorNumber only keeps the floor inside its entrance
    function floorLevelOffset(floorNumber, heightTop, heightBottom, heightReferenceFloorNumber, roofFloorNumber) {
        const roofFloors = Math.max(1, Number(roofFloorNumber) || Number(heightReferenceFloorNumber) || 1);
        const floor = Math.min(roofFloors, Math.max(1, Number(floorNumber) || 1));
        return heightLevelOffset(floorHeightOf(floor), heightTop, heightBottom, heightReferenceFloorNumber);
    }

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>'"]/g, function (character) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'}[character];
        });
    }

    function pointsAttribute(points) {
        return points.map(function (point) {
            return Number(point.x).toFixed(2) + ',' + Number(point.y).toFixed(2);
        }).join(' ');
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

    function mapOverlay(payload, zoom) {
        const composed = composePlane(payload.house.layers, payload.apartment);
        if (!composed) return null;
        const placement = payload.placement;
        const scale = Math.pow(2, Number(zoom) - Number(placement.zoom));
        const offsets = placement.corners.map(function (point) {
            return {x: Number(point.x) * scale, y: Number(point.y) * scale};
        });
        const padding = 55;
        const minX = Math.min.apply(null, offsets.map(function (point) { return point.x; }));
        const maxX = Math.max.apply(null, offsets.map(function (point) { return point.x; }));
        const minY = Math.min.apply(null, offsets.map(function (point) { return point.y; }));
        const maxY = Math.max.apply(null, offsets.map(function (point) { return point.y; }));
        const width = Math.max(1, maxX - minX + padding * 2);
        const height = Math.max(1, maxY - minY + padding * 2);
        const anchorX = -minX + padding;
        const anchorY = -minY + padding;
        const targetCorners = offsets.map(function (point) {
            return {x: point.x + anchorX, y: point.y + anchorY};
        });
        const matrix = perspectiveMatrixFromCorners(340, 220, targetCorners);
        if (!matrix) return null;
        const payloadGlobalTopFloorNumber = Number(payload.house && payload.house.topFloorNumber);
        const payloadApartmentTopFloorNumber = Number(payload.apartment.topFloorNumber);
        const selectedTopFloorNumber = Number.isFinite(composed.selectedTopFloorNumber) && composed.selectedTopFloorNumber > 0
            ? composed.selectedTopFloorNumber
            : payloadApartmentTopFloorNumber;
        const globalTopFloorNumber = Number.isFinite(payloadGlobalTopFloorNumber) && payloadGlobalTopFloorNumber > 0
            ? payloadGlobalTopFloorNumber
            : selectedTopFloorNumber;
        const heightTop = {x: Number(placement.heightTop.x) * scale, y: Number(placement.heightTop.y) * scale};
        const heightBottom = {x: Number(placement.heightBottom.x) * scale, y: Number(placement.heightBottom.y) * scale};
        const heightReferenceFloorNumber = Number(placement.heightReferenceFloorNumber) || globalTopFloorNumber;
        const offsetAt = function (height) {
            return heightLevelOffset(height, heightTop, heightBottom, heightReferenceFloorNumber);
        };
        // every entrance's plan at the height of this flat's windows: the view cones run on until they leave it
        const buildingSlice = composed.houseLayers.flatMap(function (layer) {
            return projectBuildingSlice(matrix, layer.polygons, offsetAt(windowHeightOf(payload.apartment.floorNumber)));
        });
        const buildingEnvelopeMargin = 18;
        const wallHeight = roofHeightOf(heightReferenceFloorNumber);
        const metreVector = {x: (heightBottom.x - heightTop.x) / wallHeight, y: (heightBottom.y - heightTop.y) / wallHeight};
        const projectAt = function (polygons, offset) {
            return (polygons || []).map(function (polygon) {
                return polygon.map(function (point) {
                    const mapped = projectPerspectivePoint(matrix, point);
                    return {x: mapped.x + offset.x, y: mapped.y + offset.y};
                });
            });
        };
        const footprints = composed.houseLayers.map(function (layer) {
            return {
                entranceKey: layer.entranceKey,
                roofHeight: roofHeightOf(layer.topFloorNumber),
                polygons: projectBuildingSlice(matrix, layer.polygons, {x: 0, y: 0}),
            };
        });
        const seenDirections = composed.directions.map(function (direction) {
            const point = projectPerspectivePoint(matrix, direction.origin);
            const toward = projectPerspectivePoint(matrix, direction.normalPoint);
            return Object.assign({}, direction, {visible: windowSeen(
                point,
                {x: toward.x - point.x, y: toward.y - point.y},
                windowHeightOf(payload.apartment.floorNumber),
                roofHeightOf(selectedTopFloorNumber),
                String(payload.apartment.entranceKey),
                footprints,
                metreVector
            )});
        });
        const apartmentSeen = seenDirections.some(function (direction) { return direction.visible; });

        // The apartment is cut to what the picture shows where it stands: its entrance's outline at that height, less
        // the higher entrances drawn over it. A flat with no window on the picture whose place is mostly closed this
        // way, or wholly hidden behind a neighbouring house, is drawn as a plan on its entrance's roof instead.
        const occluders = mapOccluderPolygons(placement, scale, anchorX, anchorY);
        const ownKey = String(payload.apartment.entranceKey);
        const ownRoof = roofHeightOf(selectedTopFloorNumber);
        const bodies = composed.bodies || [];
        const cutAt = function (offset, height) {
            return {
                bodies: bodies.filter(function (body) { return body.entranceKey === ownKey; }).flatMap(function (body) {
                    return projectAt(body.outline, offset);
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
        const onTopFloor = Number(payload.apartment.floorNumber) >= selectedTopFloorNumber;
        const drawHeight = drawHeightOf(payload.apartment.floorNumber, selectedTopFloorNumber);
        const sliceOffset = offsetAt(drawHeight);
        const atFloor = cutAt(sliceOffset, drawHeight);
        const slice = projectAt(composed.apartmentPolygons, sliceOffset);
        const apartmentOnRoof = !onTopFloor && !apartmentSeen && (visibleShare(slice, atFloor.bodies, atFloor.covers) < VISIBLE_SHARE_MIN ||
            (occluders.length > 0 && visibleShare(slice, atFloor.bodies, atFloor.covers.concat(occluders)) < NEIGHBOUR_SHARE_MIN));
        const drawOffset = apartmentOnRoof ? offsetAt(ownRoof) : sliceOffset;
        const cut = apartmentOnRoof ? cutAt(drawOffset, ownRoof) : atFloor;
        const cutParts = cutMarkup('wopv-cut-' + payload.apartment.id, cut.bodies, cut.covers);
        const coneSlice = apartmentOnRoof ? bodies.filter(function (body) {
            return roofHeightOf(body.topFloorNumber) >= ownRoof;
        }).flatMap(function (body) {
            return projectAt(body.outline, offsetAt(ownRoof));
        }) : buildingSlice;
        // the view cones leave from the windows, 1.5 m above the floor, or from the roof plan
        const coneOffset = apartmentOnRoof ? drawOffset : offsetAt(windowHeightOf(payload.apartment.floorNumber));

        const projectedApartmentPolygons = projectAt(composed.apartmentPolygons, drawOffset);
        const apartmentPolygons = projectedApartmentPolygons.map(function (polygon) {
            return '<polygon points="' + pointsAttribute(polygon) + '"></polygon>';
        }).join('');
        const masks = occlusionMasks(occluders, 'wopv-neighbor-' + payload.apartment.id);
        const hasOccludedApartment = polygonsOverlap(projectedApartmentPolygons, occluders);
        const overviewDirections = mergeViewDirections(seenDirections);
        const coneParts = overviewDirections.map(function (direction, index) {
            const cone = viewConeBeyondVolume(matrix, direction.origin, direction.normalPoint, 88, 34, coneOffset, coneSlice, buildingEnvelopeMargin);
            if (!cone) return null;
            const split = direction.visible === false
                ? {hidden: viewConePath(cone), visible: ''}
                : splitViewConePaths(cone, viewConeLastOccludedRatio(cone, coneSlice, buildingEnvelopeMargin));
            const gradientId = 'wopv-cone-' + payload.apartment.id + '-' + index;
            return {
                gradient: '<linearGradient id="' + gradientId + '" gradientUnits="userSpaceOnUse" x1="' + cone.start.x.toFixed(2) + '" y1="' + cone.start.y.toFixed(2) + '" x2="' + cone.end.x.toFixed(2) + '" y2="' + cone.end.y.toFixed(2) + '"><stop offset="0" stop-color="#6f9635" stop-opacity=".92"></stop><stop offset="1" stop-color="#b8d86f" stop-opacity=".16"></stop></linearGradient>',
                hiddenPath: split.hidden ? '<path class="wopv-overlay__cone-hidden" d="' + split.hidden + '"></path>' : '',
                visiblePath: split.visible ? '<path class="wopv-overlay__cone-visible" d="' + split.visible + '" fill="url(#' + gradientId + ')"></path>' : '',
                origin: '<circle cx="' + cone.start.x.toFixed(2) + '" cy="' + cone.start.y.toFixed(2) + '" r="4"></circle>',
            };
        }).filter(Boolean);
        const coneGradients = coneParts.map(function (part) { return part.gradient; }).join('');
        const hiddenConePaths = coneParts.map(function (part) { return part.hiddenPath; }).join('');
        const visibleConePaths = coneParts.map(function (part) { return part.visiblePath; }).join('');
        const coneOrigins = coneParts.map(function (part) { return part.origin; }).join('');
        const apartmentMarkup = '<defs>' + masks.definitions + cutParts.definitions + '</defs>' + cutParts.open + (apartmentSeen
            ? '<g' + masks.visible + '>' + apartmentPolygons + '</g>' +
                (occluders.length ? '<g class="wopv-overlay__apartment-hidden"' + masks.hidden + '>' + apartmentPolygons + '</g>' : '')
            : '<g class="wopv-overlay__apartment-hidden">' + apartmentPolygons.replace(/"><\/polygon>/g, '" style="fill:rgba(143,166,101,.35);stroke:#fff;stroke-width:2.5;stroke-dasharray:6 4"></polygon>') + '</g>') +
            cutParts.close;
        return {
            width: width,
            height: height,
            anchorX: anchorX,
            anchorY: anchorY,
            hasOccludedApartment: hasOccludedApartment,
            apartmentHidden: !apartmentSeen,
            apartmentOnRoof: apartmentOnRoof,
            windowsHidden: overviewDirections.some(function (direction) { return direction.visible === false; }),
            html: '<div class="wopv-overlay" style="width:' + width + 'px;height:' + height + 'px">' +
                '<svg class="wopv-overlay__apartment" width="' + width + '" height="' + height + '" aria-hidden="true">' + apartmentMarkup + '</svg>' +
                '<svg class="wopv-overlay__cones" width="' + width + '" height="' + height + '" aria-hidden="true"><defs>' + coneGradients + '</defs>' +
                '<g class="wopv-overlay__cones-ghost" opacity="1" fill-opacity="0" stroke="#5f7f34" stroke-width="3.5" stroke-dasharray="7 4" stroke-linecap="round"' + masks.visible + '>' + hiddenConePaths + '</g>' +
                '<g class="wopv-overlay__cones-visible"' + masks.visible + '>' + visibleConePaths + '</g>' +
                (occluders.length ? '<g class="wopv-overlay__cones-ghost" fill="none" fill-opacity="0" stroke-dasharray="7 4"' + masks.hidden + '>' + hiddenConePaths + visibleConePaths + '</g>' : '') +
                '<g class="wopv-overlay__cone-origins">' + coneOrigins + '</g></svg></div>',
        };
    }

    function directionLabel(value) {
        return {
            N: 'север', NE: 'северо-восток', E: 'восток', SE: 'юго-восток',
            S: 'юг', SW: 'юго-запад', W: 'запад', NW: 'северо-запад',
        }[value] || value;
    }

    function publicViewZoom(mapConfig, placementZoom) {
        const minimum = Number(mapConfig.minZoom);
        const maximum = Number(mapConfig.maxZoom) + 2;
        const saved = Number(placementZoom);
        return Math.min(maximum, Math.max(minimum, saved - 1));
    }

    function parsePayload(root) {
        const element = root.querySelector('[data-window-orientation-payload]');
        if (!element) return null;
        try {
            return JSON.parse(element.textContent || 'null');
        } catch (error) {
            return null;
        }
    }

    function showError(root, message) {
        const status = root.querySelector('[data-window-orientation-status]');
        if (!status) return;
        status.textContent = message;
        status.classList.add('is-error');
        status.hidden = false;
    }

    function initializeMap(root) {
        if (root.dataset.windowOrientationReady === 'true') return;
        const container = root.querySelector('[data-window-orientation-map]');
        const status = root.querySelector('[data-window-orientation-status]');
        const payload = parsePayload(root);
        if (!container || !payload || !window.L || typeof window.L.map !== 'function') {
            showError(root, 'Не удалось загрузить интерактивную карту.');
            return;
        }

        try {
            const L = window.L;
            const nativeMaxZoom = Number(payload.map.maxZoom);
            const publicMaxZoom = nativeMaxZoom + 2;
            const viewZoom = publicViewZoom(payload.map, payload.placement.zoom);
            const map = L.map(container, {
                attributionControl: false,
                doubleClickZoom: true,
                scrollWheelZoom: true,
                zoomSnap: .1,
                minZoom: Number(payload.map.minZoom),
                maxZoom: viewZoom,
            });
            L.tileLayer(payload.map.tileUrl, {
                minZoom: Number(payload.map.minZoom),
                maxNativeZoom: nativeMaxZoom,
                maxZoom: publicMaxZoom,
                attribution: '',
                tms: false,
            }).addTo(map);
            const southWest = map.unproject([0, Number(payload.map.imageHeight)], nativeMaxZoom);
            const northEast = map.unproject([Number(payload.map.imageWidth), 0], nativeMaxZoom);
            map.setMaxBounds(L.latLngBounds(southWest, northEast));

            const center = [Number(payload.placement.lat), Number(payload.placement.lng)];
            map.setView(center, viewZoom, {animate: false});
            const marker = L.marker(center, {
                interactive: false,
                keyboard: false,
                icon: L.divIcon({className: 'wopv-leaflet-icon', html: '', iconSize: [1, 1], iconAnchor: [.5, .5]}),
                zIndexOffset: 600,
            }).addTo(map);

            let hasOccludedApartment = false;
            let apartmentHidden = false;
            let apartmentOnRoof = false;
            let windowsHidden = false;
            const render = function () {
                const overlay = mapOverlay(payload, map.getZoom());
                if (!overlay) {
                    showError(root, 'Для этой квартиры не удалось построить вид из окон.');
                    return;
                }
                hasOccludedApartment = overlay.hasOccludedApartment;
                apartmentHidden = overlay.apartmentHidden;
                apartmentOnRoof = overlay.apartmentOnRoof;
                windowsHidden = overlay.windowsHidden;
                marker.setIcon(L.divIcon({
                    className: 'wopv-leaflet-icon',
                    html: overlay.html,
                    iconSize: [overlay.width, overlay.height],
                    iconAnchor: [overlay.anchorX, overlay.anchorY],
                }));
            };
            render();
            map.on('zoomend', render);

            const directions = payload.apartment.directions.map(function (item) { return item.direction; })
                .filter(function (item, index, values) { return item && values.indexOf(item) === index; })
                .map(directionLabel);
            const caption = L.control({position: 'topleft'});
            caption.onAdd = function () {
                const element = L.DomUtil.create('div', 'wopv-caption');
                element.innerHTML = '<strong>' + escapeHtml(payload.apartment.title) + '</strong><span>' +
                    escapeHtml(payload.apartment.floorNumber + ' этаж · окна: ' + directions.join(', ')) + '</span>' +
                    (apartmentOnRoof
                        ? '<span class="wopv-caption__occlusion">На картинке место этой квартиры закрыто, её план показан пунктиром на крыше подъезда</span>'
                        : apartmentHidden
                        ? '<span class="wopv-caption__occlusion">Окон этой квартиры на картинке не видно, она показана пунктиром</span>'
                        : (windowsHidden ? '<span class="wopv-caption__occlusion">Окна, которых не видно на картинке, показаны пунктиром</span>' : '')) +
                    (hasOccludedApartment ? '<span class="wopv-caption__occlusion">Закрытые соседним домом части показаны пунктиром</span>' : '');
                L.DomEvent.disableClickPropagation(element);
                return element;
            };
            caption.addTo(map);

            root.dataset.windowOrientationReady = 'true';
            root._windowOrientationMap = map;
            if (status) status.hidden = true;
            window.setTimeout(function () {
                map.invalidateSize({pan: false});
                map.setView(center, viewZoom, {animate: false});
                render();
            }, 0);
        } catch (error) {
            showError(root, 'Не удалось загрузить интерактивную карту.');
        }
    }

    function initializeWhenVisible(root) {
        const content = root.closest('[data-tab-content="window_view"]');
        const activate = function () {
            if (!content || content.classList.contains('js-act')) initializeMap(root);
        };
        const link = document.querySelector('[data-tab-link="window_view"]');
        if (link) {
            link.addEventListener('click', function () {
                window.setTimeout(activate, 60);
            });
        }
        if (content && typeof window.MutationObserver === 'function') {
            const observer = new MutationObserver(activate);
            observer.observe(content, {attributes: true, attributeFilter: ['class']});
        }
        activate();
    }

    function initialize() {
        document.querySelectorAll('[data-window-orientation-public-view]').forEach(initializeWhenVisible);
    }

    window.WindowOrientationPublicViewMath = {
        viewZoom: publicViewZoom,
        composePlane: composePlane,
        floorOffset: floorLevelOffset,
        drawHeight: drawHeightOf,
        heightOffset: heightLevelOffset,
        windowSeen: windowSeen,
        bodyOutline: bodyOutline,
        visibleShare: visibleShare,
        cutMarkup: cutMarkup,
        matrixFromCorners: perspectiveMatrixFromCorners,
        projectPoint: projectPerspectivePoint,
        projectSlice: projectBuildingSlice,
        projectVolume: projectBuildingVolume,
        insideEnvelope: pointInsideBuildingEnvelope,
        polygonsOverlap: polygonsOverlap,
        occluderPolygons: mapOccluderPolygons,
        occlusionMasks: occlusionMasks,
        occlusionRatio: viewConeLastOccludedRatio,
        mergeDirections: mergeViewDirections,
        splitCone: splitViewConePaths,
        coneBeyondVolume: viewConeBeyondVolume,
        renderOverlay: mapOverlay,
        transformLayerPoint: transformLayerPoint,
        viewCone: viewConeGeometry,
    };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize);
    else initialize();
}());
