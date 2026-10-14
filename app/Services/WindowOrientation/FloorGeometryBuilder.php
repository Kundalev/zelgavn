<?php

namespace App\Services\WindowOrientation;

use App\Models\Floor;
use App\Models\HousType;
use Throwable;

class FloorGeometryBuilder
{
    public function __construct(
        private readonly SvgPathParser $parser,
        private readonly FloorCoordinateSystemResolver $coordinateSystemResolver,
        private readonly SharedWallClassifier $sharedWallClassifier,
        private readonly GeometryHashService $hashService,
        private readonly LayoutFingerprintService $layoutFingerprintService
    ) {
    }

    public function build(HousType $house, Floor $floor): array
    {
        $initialViewBox = $this->coordinateSystemResolver->resolve($house, $floor, []);
        $tolerance = max(hypot($initialViewBox['width'], $initialViewBox['height']) * 0.000001, 0.000001);
        $apartments = $floor->relationLoaded('apartmentsAll')
            ? $floor->getRelation('apartmentsAll')
            : $floor->apartmentsAll()->get();

        $parsedApartments = [];
        $diagnostics = [];
        foreach ($apartments->sortBy('id')->values() as $apartment) {
            try {
                $parsed = $this->parser->parse((string) $apartment->svg_content, $tolerance);
                $segments = [];
                foreach ($parsed['polygons'] as $polygon) {
                    array_push($segments, ...$polygon['segments']);
                }
                $parsedApartments[] = [
                    'apartmentId' => (int) $apartment->id,
                    'title' => (string) $apartment->title,
                    'label' => $apartment->apartmentNumber
                        ? (string) $apartment->apartmentNumber
                        : (string) $apartment->title,
                    'area' => is_numeric($apartment->square_value) ? (float) $apartment->square_value : null,
                    'svgHash' => $this->hashService->apartmentHash($apartment),
                    'polygons' => $parsed['polygons'],
                    'segments' => $segments,
                    'bbox' => $this->bbox($parsed['polygons']),
                    'warnings' => $parsed['warnings'],
                ];
            } catch (Throwable $exception) {
                $diagnostics[] = [
                    'apartmentId' => (int) $apartment->id,
                    'title' => (string) $apartment->title,
                    'message' => $exception->getMessage(),
                ];
            }
        }

        $allPolygons = [];
        foreach ($parsedApartments as $apartment) {
            array_push($allPolygons, ...$apartment['polygons']);
        }
        $viewBox = $this->coordinateSystemResolver->resolve($house, $floor, $allPolygons);
        foreach ($parsedApartments as &$apartment) {
            $apartment['shapeKey'] = $this->layoutFingerprintService->apartmentShapeKey($apartment);
        }
        unset($apartment);
        $layoutFingerprint = $this->layoutFingerprintService->layoutFingerprint($viewBox, $parsedApartments);
        $classified = $this->sharedWallClassifier->classify(
            array_map(
                static fn (array $apartment): array => [
                    'apartmentId' => $apartment['apartmentId'],
                    'segments' => $apartment['segments'],
                ],
                $parsedApartments
            ),
            $tolerance
        );

        foreach ($parsedApartments as &$apartment) {
            $apartment['segments'] = array_map(
                static fn (array $segment): array => $segment + ['selectable' => !$segment['shared']],
                $classified[$apartment['apartmentId']] ?? []
            );
            $apartment['wallCount'] = count($apartment['segments']);
        }
        unset($apartment);

        $geometryHash = $this->hashService->floorHash(
            $floor,
            array_map(
                static fn (array $apartment): array => [
                    'apartmentId' => $apartment['apartmentId'],
                    'svgHash' => $apartment['svgHash'],
                    'polygons' => $apartment['polygons'],
                ],
                $parsedApartments
            ),
            $viewBox
        );

        return [
            'houseId' => (int) $house->id,
            'floorId' => (int) $floor->id,
            'entranceNumber' => $floor->entrance_number === null ? null : (int) $floor->entrance_number,
            'floorNumber' => $floor->floor_number === null ? null : (int) $floor->floor_number,
            'viewBox' => $viewBox,
            'backgroundUrl' => $this->backgroundUrl($floor),
            'tolerance' => $tolerance,
            'geometryHash' => $geometryHash,
            'layoutFingerprint' => $layoutFingerprint,
            'apartments' => $parsedApartments,
            'diagnostics' => $diagnostics,
        ];
    }

    private function bbox(array $polygons): array
    {
        $x = [];
        $y = [];
        foreach ($polygons as $polygon) {
            foreach ($polygon['points'] as $point) {
                $x[] = $point['x'];
                $y[] = $point['y'];
            }
        }

        return [
            'minX' => min($x),
            'minY' => min($y),
            'maxX' => max($x),
            'maxY' => max($y),
            'width' => max($x) - min($x),
            'height' => max($y) - min($y),
        ];
    }

    private function backgroundUrl(Floor $floor): ?string
    {
        $image = $floor->relationLoaded('images')
            ? $floor->getRelation('images')->firstWhere('type', 'main')
            : $floor->image;

        return $image ? $image->getUrl('original', $floor) : null;
    }
}
