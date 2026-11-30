<?php

namespace App\Services\Windows;

use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use Throwable;

/**
 * W-14: the apartment on the developer's master-plan render («На генплане» in «Вид из окон»).
 *
 * Computed off the site from the 3D model of the estate (zelgavan-genplan-3d, tools/genplanview), with no fitting
 * per house: per house a crop of the render (public/assets/index2024/img/genplan-view/) and resources/data/
 * genplan-view/<house slug>.json with, per flat number, in the crop's pixels:
 *  - ring: the flat's outline at its windows' height;
 *  - wins: [x, y, seen] its windows (seen: on a wall the render shows, nothing standing before it);
 *  - sides: {key (0 north .. 7 north-west), seen, fan} a view wedge per side it looks out on.
 * Pilot: the 6.x houses, where the render's map onto the ground is checked.
 * W-22: x, y - the crop's place on the render, whose pixels are the site's map tiles at zoom 7 (/assets/map): with them
 * the page puts the flat onto that map, with its zoom (+/−).
 */
class GenplanView
{
    public const IMAGES = '/assets/index2024/img/genplan-view/';

    private static array $houses = [];

    public static function data(HousType $house): ?array
    {
        $slug = (string) $house->slug;
        if (!array_key_exists($slug, self::$houses)) {
            $file = resource_path('data/genplan-view/' . basename($slug) . '.json');
            self::$houses[$slug] = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        }
        return self::$houses[$slug];
    }

    public static function forApartment(Apartment $apartment, Floor $floor, HousType $house): ?array
    {
        try {
            $data = self::data($house);
            $num = preg_replace('/\D+/', '', (string) $apartment->title);
            $flat = $num !== '' ? ($data['flats'][$num] ?? null) : null;
            if (!$flat || (int) $flat['k'] !== (int) $floor->floor_number) {
                return null;
            }
            return [
                'image' => self::IMAGES . basename($data['image']),
                'width' => (int) $data['w'],
                'height' => (int) $data['h'],
                'x' => isset($data['x']) ? (int) $data['x'] : null,
                'y' => isset($data['y']) ? (int) $data['y'] : null,
                'ring' => $flat['ring'],
                'seen' => (bool) $flat['seen'],
                'wins' => $flat['wins'],
                'sides' => $flat['sides'],
                'hidden' => !$flat['seen'] || in_array(0, array_column($flat['wins'], 2), true),
                'caption' => "Квартира №{$num} · {$floor->floor_number} этаж",
            ];
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }
}
