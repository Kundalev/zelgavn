<?php

namespace App\Services\Windows;

use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use App\Models\Image\Image;
use App\Models\Windows\WindowFlatPicture;
use App\Models\Windows\WindowFloorPlan;
use App\Models\Windows\WindowHouseSetting;
use App\Models\Windows\WindowPlan;
use App\Models\Windows\WindowPlanWindow;
use App\Models\WindowOrientation\HouseLayout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * W-13: where the windows of an apartment look.
 *
 * Two inputs: the north of the house (one number, degrees clockwise from the top of the plans) and the windows on
 * the floor plan (found on the image by WindowFinder, reviewed by a person). The side of the world is worked out
 * when shown: bearing = (angle of the outward normal on the plan - north) mod 360, then 8 sides.
 */
class WindowService
{
    public const FINDER = 'w21'; // W-21: the glass line in a window gap up to 0.07 m is no wall (was w13-1)
    public const SIDES = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
    public const SIDE_RU = [
        'N' => 'север', 'NE' => 'северо-восток', 'E' => 'восток', 'SE' => 'юго-восток',
        'S' => 'юг', 'SW' => 'юго-запад', 'W' => 'запад', 'NW' => 'северо-запад',
    ];
    public const QUARTERS = ['N', 'E', 'S', 'W'];
    public const QUARTER_RU = ['N' => 'Север', 'E' => 'Восток', 'S' => 'Юг', 'W' => 'Запад'];

    /** while reading a house, also fit the apartments' own pictures to the plan (FlatPictureFit) */
    public bool $pictures = true;

    public function __construct(private readonly WindowFinder $finder)
    {
    }

    public static function enabled(): bool
    {
        return (bool) config('windows.enabled', true);
    }

    // --- sides of the world ---

    public static function bearing(float $nx, float $ny, float $north): float
    {
        return fmod(rad2deg(atan2($nx, -$ny)) - $north + 720, 360);
    }

    public static function side8(float $bearing): string
    {
        return self::SIDES[((int) floor((fmod($bearing, 360) + 22.5) / 45)) % 8];
    }

    /** the quarter (N, E, S, W) of a bearing: what the entrance's side labels are given for */
    public static function quarter(float $bearing): string
    {
        return self::QUARTERS[((int) floor((fmod($bearing, 360) + 45) / 90)) % 4];
    }

    /** when the sun is in windows facing these sides: east in the morning, south in the day, west in the evening */
    public static function sunParts(array $sides): array
    {
        $parts = [];
        foreach ($sides as $s) {
            if (in_array($s, ['NE', 'E', 'SE'], true)) {
                $parts['morning'] = 'утром';
            }
            if (in_array($s, ['SE', 'S', 'SW'], true)) {
                $parts['day'] = 'днём';
            }
            if (in_array($s, ['SW', 'W', 'NW'], true)) {
                $parts['evening'] = 'вечером';
            }
        }
        $order = ['morning', 'day', 'evening'];
        return array_values(array_filter(array_map(fn ($k) => $parts[$k] ?? null, $order)));
    }

    public function settings(HousType $house): WindowHouseSetting
    {
        return WindowHouseSetting::firstOrNew(['hous_type_id' => $house->id]);
    }

    // --- reading the plans ---

    /**
     * Reads the windows of every floor of a house. A plan someone has edited or reviewed keeps its windows: only
     * outlines not read before are read, unless $force (then it starts again from the picture; $forcePlan: only
     * that plan).
     *
     * @return array{floors: int, plans: int, read: int, windows: int, errors: list<string>}
     */
    public function computeHouse(HousType $house, bool $force = false, ?callable $log = null, ?string $forcePlan = null): array
    {
        @set_time_limit(600);
        $stats = ['floors' => 0, 'plans' => 0, 'read' => 0, 'windows' => 0, 'errors' => []];
        $floors = Floor::where('hous_type_id', $house->id)->orderBy('entrance_number')->orderBy('floor_number')->get();
        $items = [];
        foreach ($floors as $floor) {
            $item = $this->loadFloor($floor);
            if (isset($item['error'])) {
                $stats['errors'][] = ($floor->title ?: $floor->slug) . ': ' . $item['error'];
                $this->saveFloorPlan($floor, $item);
                continue;
            }
            $items[] = $item;
        }
        // a plan's scale from its apartments' areas: the median over the floors drawn with it; a two-level apartment
        // counts both levels, so a plan far from its entrance's others takes theirs (entrances of one house are
        // drawn at different scales)
        $byPlan = [];
        foreach ($items as $it) {
            if ($it['scale']) {
                $byPlan[$it['hash']][] = $it['scale'];
            }
        }
        $byEntrance = [];
        foreach ($items as $it) {
            if (isset($byPlan[$it['hash']])) {
                $byEntrance[(int) $it['floor']->entrance_number][$it['hash']] = self::median($byPlan[$it['hash']]);
            }
        }
        foreach ($items as &$it) {
            $own = isset($byPlan[$it['hash']]) ? self::median($byPlan[$it['hash']]) : null;
            $list = array_values($byEntrance[(int) $it['floor']->entrance_number] ?? []);
            $med = $list ? self::median($list) : null;
            $it['scale'] = $med && (!$own || abs($own / $med - 1) > 0.12) ? $med : ($own ?? 0.025);
        }
        unset($it);
        $seen = []; // plan hash => outlines read in this run (floors drawn with one image are read once)
        foreach ($items as $it) {
            $stats['floors']++;
            $first = !isset($seen[$it['hash']]);
            $seen[$it['hash']] ??= [];
            try {
                $r = $this->readPlan($it, ($force || $it['hash'] === $forcePlan) && $first, $seen[$it['hash']]);
                $seen[$it['hash']] += array_fill_keys(array_keys($it['flats']), true);
                $stats['read'] += $r['read'];
                $stats['windows'] += $r['windows'];
                $it['error'] = null;
            } catch (Throwable $e) {
                $it['error'] = mb_substr($e->getMessage(), 0, 250);
                $stats['errors'][] = ($it['floor']->title ?: $it['floor']->slug) . ': ' . $it['error'];
            }
            $this->saveFloorPlan($it['floor'], $it);
            if ($this->pictures && empty($it['error'])) {
                $stats['pictures'] = ($stats['pictures'] ?? 0) + $this->fitPictures($it, $force);
            }
            if ($log) {
                $log(sprintf('%s: %d квартир, план %s, %s', $it['floor']->title ?: $it['floor']->slug, count($it['flats']), substr($it['hash'], 0, 10), $it['error'] ?? 'ok'));
            }
        }
        $stats['plans'] = count($seen);
        return $stats;
    }

    /** @return array{floor: Floor, image: ?Image, hash?: string, bytes?: string, flats?: array, areas?: array, scale?: ?float, error?: string} */
    private function loadFloor(Floor $floor): array
    {
        $image = $floor->images()->where('type', 'main')->orderBy('order')->first();
        if (!$image) {
            return ['floor' => $floor, 'image' => null, 'error' => 'нет картинки плана'];
        }
        try {
            $bytes = Storage::disk('images')->get($image->path);
        } catch (Throwable $e) {
            $bytes = null;
        }
        if (!$bytes) {
            return ['floor' => $floor, 'image' => $image, 'error' => 'картинка плана не читается: ' . $image->path];
        }
        $flats = [];
        $areas = [];
        foreach (Apartment::where('floor_id', $floor->id)->get(['id', 'svg_content', 'square_value']) as $a) {
            $poly = SvgOutline::parse($a->svg_content);
            if (!$poly) {
                continue;
            }
            $key = SvgOutline::hash($poly);
            $flats[$key] = $poly;
            $areas[$key] = ($areas[$key] ?? 0) + (float) $a->square_value;
        }
        if (!$flats) {
            return ['floor' => $floor, 'image' => $image, 'hash' => sha1($bytes), 'error' => 'на этаже нет контуров квартир'];
        }
        return [
            'floor' => $floor, 'image' => $image, 'hash' => sha1($bytes), 'bytes' => $bytes,
            'flats' => $flats, 'areas' => $areas, 'scale' => WindowFinder::scale($flats, $areas),
        ];
    }

    /** @return array{read: int, windows: int} */
    private function readPlan(array $it, bool $force, array $seen = []): array
    {
        $plan = WindowPlan::firstOrNew(['hash' => $it['hash']]);
        $known = $plan->exists ? ($plan->contours ?? []) : [];
        $keep = $plan->exists && $plan->status !== WindowPlan::AUTO && !$force;
        $todo = [];
        foreach ($it['flats'] as $key => $poly) {
            if (isset($seen[$key])) {
                continue;
            }
            if (!$keep || !in_array($key, $known, true)) {
                $todo[$key] = true;
            }
        }
        if (!$todo) {
            return ['read' => 0, 'windows' => 0];
        }
        $img = @imagecreatefromstring($it['bytes']);
        if (!$img) {
            throw new \RuntimeException('картинка плана не открывается');
        }
        $w = imagesx($img);
        $h = imagesy($img);
        $found = $this->finder->find($img, $it['flats'], $it['scale']);
        imagedestroy($img);
        $count = 0;
        DB::transaction(function () use ($plan, $it, $todo, $found, $known, $force, $w, $h, &$count) {
            WindowPlanWindow::where('plan_hash', $it['hash'])->whereIn('contour_hash', array_keys($todo))->delete();
            $now = now();
            $rows = [];
            foreach (array_keys($todo) as $key) {
                foreach ($found[$key] ?? [] as $win) {
                    $rows[] = [
                        'plan_hash' => $it['hash'], 'contour_hash' => $key,
                        'x1' => $win['a'][0], 'y1' => $win['a'][1], 'x2' => $win['b'][0], 'y2' => $win['b'][1],
                        'nx' => $win['n'][0], 'ny' => $win['n'][1], 'kind' => $win['k'],
                        'source' => WindowPlanWindow::AUTO, 'created_at' => $now, 'updated_at' => $now,
                    ];
                }
            }
            foreach (array_chunk($rows, 200) as $chunk) {
                WindowPlanWindow::insert($chunk);
            }
            $count = count($rows);
            $plan->fill([
                'width' => $w, 'height' => $h, 'scale' => round($it['scale'], 5),
                'contours' => array_values(array_unique(array_merge($force ? [] : $known, array_keys($it['flats'])))),
                'finder' => self::FINDER, 'computed_at' => $now,
            ]);
            if ($force || !$plan->exists) {
                $plan->status = WindowPlan::AUTO;
                $plan->reviewed_at = null;
                $plan->reviewed_by = null;
            }
            $plan->save();
        });
        return ['read' => count($todo), 'windows' => $count];
    }

    /**
     * How each apartment's own picture («Без мебели») on the floor lies against the floor plan: scale and shift, not
     * turned (the pictures are drawn as the plan lies). A picture already fitted is kept unless it changed or $force.
     * @return int pictures fitted
     */
    private function fitPictures(array $it, bool $force): int
    {
        $plan = null;
        $done = 0;
        $fitter = new FlatPictureFit();
        foreach (Apartment::where('floor_id', $it['floor']->id)->get(['id', 'svg_content']) as $a) {
            $poly = SvgOutline::parse($a->svg_content);
            $image = Image::where('imageable_type', Apartment::class)->where('imageable_id', $a->id)->where('type', 'main')->first(); // as the page takes it
            if (!$poly || !$image) {
                continue;
            }
            $old = WindowFlatPicture::where('apartment_id', $a->id)->first();
            if (!$force && $old && (int) $old->image_id === $image->id && $old->image_path === $image->path) {
                continue;
            }
            $fit = null;
            try {
                $bytes = Storage::disk('images')->get($image->path);
                $pic = $bytes ? @imagecreatefromstring($bytes) : null;
                if ($pic) {
                    $plan ??= @imagecreatefromstring($it['bytes']);
                    $fit = $plan ? $fitter->fit($pic, $plan, $poly) : null;
                    imagedestroy($pic);
                }
            } catch (Throwable $e) {
                $fit = null;
            }
            WindowFlatPicture::updateOrCreate(['apartment_id' => $a->id], [
                'image_id' => $image->id, 'image_path' => $image->path,
                'rot' => $fit['rot'] ?? 0, 'mirror' => $fit['mirror'] ?? false, 'scale' => $fit['scale'] ?? null,
                'cx' => $fit['cx'] ?? null, 'cy' => $fit['cy'] ?? null, 'tx' => $fit['tx'] ?? null, 'ty' => $fit['ty'] ?? null,
                'width' => $fit['w'] ?? null, 'height' => $fit['h'] ?? null,
                'score' => $fit['score'] ?? null, 'second' => $fit['second'] ?? null, 'walls' => $fit['walls'] ?? null,
                'reliable' => (bool) ($fit['reliable'] ?? false), 'computed_at' => now(),
            ]);
            $done++;
        }
        if ($plan) {
            imagedestroy($plan);
        }
        return $done;
    }

    private function saveFloorPlan(Floor $floor, array $it): void
    {
        WindowFloorPlan::updateOrCreate(['floor_id' => $floor->id], [
            'plan_hash' => $it['hash'] ?? null,
            'image_id' => $it['image']?->id,
            'image_path' => $it['image']?->path,
            'scale' => isset($it['scale']) ? round($it['scale'], 5) : null,
            'error' => $it['error'] ?? null,
            'computed_at' => now(),
        ]);
    }

    private static function median(array $v): float
    {
        sort($v);
        $n = count($v);
        return $n % 2 ? $v[intdiv($n, 2)] : ($v[$n / 2 - 1] + $v[$n / 2]) / 2;
    }

    // --- what is shown ---

    /**
     * The floor's plan as read: null when never read; stale when the floor's image changed since.
     *
     * @return array{plan: ?WindowPlan, map: WindowFloorPlan, image: ?Image, stale: bool}|null
     */
    public function floorState(Floor $floor): ?array
    {
        $map = WindowFloorPlan::where('floor_id', $floor->id)->first();
        if (!$map) {
            return null;
        }
        $image = $floor->images()->where('type', 'main')->orderBy('order')->first();
        $stale = !$image || $image->id !== (int) $map->image_id || $image->path !== $map->image_path;
        $plan = $map->plan_hash ? WindowPlan::where('hash', $map->plan_hash)->first() : null;
        return ['plan' => $plan, 'map' => $map, 'image' => $image, 'stale' => $stale];
    }

    /** a window as shown: its ends, the outward normal, side of the world and the entrance's label for it */
    public function describe(WindowPlanWindow $w, ?WindowHouseSetting $settings, ?int $entrance): array
    {
        $north = $settings?->north;
        $out = [
            'id' => $w->id,
            'a' => [$w->x1, $w->y1], 'b' => [$w->x2, $w->y2], 'n' => [$w->nx, $w->ny],
            'kind' => $w->kind, 'source' => $w->source,
        ];
        if ($north !== null) {
            $b = self::bearing($w->nx, $w->ny, $north);
            $side = self::side8($b);
            $quarter = self::quarter($b);
            $label = $settings->label($entrance, $quarter);
            $sideRu = self::SIDE_RU[$side];
            $out += [
                'bearing' => round($b, 1), 'side' => $side, 'sideRu' => $sideRu, 'quarter' => $quarter, 'label' => $label,
                // the side alone on the arrows (owner 26.10: «пусть останется просто направление света»); the label is kept as data
                'text' => self::ucfirst($sideRu),
            ];
        }
        return $out;
    }

    /**
     * The «Вид из окон» tab of an apartment: the flat on the developer's master-plan render (W-14) and the «Окна: ...»
     * line. Null when the house's switch is off, the windows or the north are not known, or there is no genplan view.
     */
    public function apartmentView(Apartment $apartment): ?array
    {
        if (!self::enabled()) {
            return null;
        }
        try {
            $floor = $apartment->floor;
            $house = $floor ? HousType::find($floor->hous_type_id) : null;
            if (!$floor || !$house) {
                return null;
            }
            // W-16: only where the house's «Вывести вид из окон» is «Да» (admin, the switch of the lab's tab; the manager 27.10)
            if (!HouseLayout::where('house_id', $house->id)->value('is_public_enabled')) {
                return null;
            }
            $settings = WindowHouseSetting::where('hous_type_id', $house->id)->first();
            if (!$settings || $settings->north === null) {
                return null;
            }
            $state = $this->floorState($floor);
            if (!$state || $state['stale'] || !$state['plan']) {
                return null;
            }
            $poly = SvgOutline::parse($apartment->svg_content);
            if (!$poly) {
                return null;
            }
            $rows = WindowPlanWindow::where('plan_hash', $state['plan']->hash)->where('contour_hash', SvgOutline::hash($poly))->orderBy('id')->get();
            if ($rows->isEmpty()) {
                return null;
            }
            $windows = $rows->map(fn ($w) => $this->describe($w, $settings, $floor->entrance_number))->all();
            $count = [];
            foreach ($windows as $w) {
                $count[$w['side']] = ($count[$w['side']] ?? 0) + 1;
            }
            // the sides in the order of the compass, from north round by east
            $sides = array_values(array_filter(self::SIDES, fn ($s) => isset($count[$s])));
            $sun = self::sunParts($sides);
            // W-17: «На генплане» only (owner 27.10: «Стрелки на планировке убрать совсем»): no genplan view - no tab
            $genplan = GenplanView::forApartment($apartment, $floor, $house);
            if (!$genplan) {
                return null;
            }
            return [
                'sides' => $sides,
                'sidesText' => self::ucfirst(implode(', ', array_map(fn ($s) => self::SIDE_RU[$s], $sides))),
                'sun' => $sun,
                'sunText' => $sun ? 'Солнце в окнах ' . self::joinRu($sun) : 'Прямого солнца почти нет',
                // W-14: the same flat on the developer's master-plan render
                'genplan' => $genplan,
            ];
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }

    public static function ucfirst(string $s): string
    {
        return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    }

    public static function joinRu(array $parts): string
    {
        if (count($parts) < 2) {
            return implode('', $parts);
        }
        $last = array_pop($parts);
        return implode(', ', $parts) . ' и ' . $last;
    }

    // --- review: what a person changes ---

    /** marks the plan edited (unless it is being reviewed again) */
    public function touch(string $planHash): void
    {
        WindowPlan::where('hash', $planHash)->where('status', WindowPlan::AUTO)->update(['status' => WindowPlan::EDITED]);
        WindowPlan::where('hash', $planHash)->where('status', WindowPlan::REVIEWED)->update(['status' => WindowPlan::EDITED, 'reviewed_at' => null, 'reviewed_by' => null]);
    }

    public function flip(WindowPlanWindow $w): void
    {
        $w->update(['nx' => -$w->nx, 'ny' => -$w->ny, 'source' => WindowPlanWindow::MANUAL]);
        $this->touch($w->plan_hash);
    }

    public function remove(WindowPlanWindow $w): void
    {
        $hash = $w->plan_hash;
        $w->delete();
        $this->touch($hash);
    }

    /** a window someone added on an apartment's outline: outward = away from the apartment */
    public function add(string $planHash, array $poly, array $a, array $b): WindowPlanWindow
    {
        $dx = $b[0] - $a[0];
        $dy = $b[1] - $a[1];
        $len = hypot($dx, $dy) ?: 1.0;
        $nx = $dy / $len;
        $ny = -$dx / $len;
        $mx = ($a[0] + $b[0]) / 2;
        $my = ($a[1] + $b[1]) / 2;
        if (WindowFinder::insidePoly($poly, $mx + $nx * 4, $my + $ny * 4)) {
            $nx = -$nx;
            $ny = -$ny;
        }
        $w = WindowPlanWindow::create([
            'plan_hash' => $planHash, 'contour_hash' => SvgOutline::hash($poly),
            'x1' => round($a[0], 1), 'y1' => round($a[1], 1), 'x2' => round($b[0], 1), 'y2' => round($b[1], 1),
            'nx' => round($nx, 3), 'ny' => round($ny, 3), 'kind' => 'window', 'source' => WindowPlanWindow::MANUAL,
        ]);
        $this->touch($planHash);
        return $w;
    }

    public function setReviewed(string $planHash, bool $reviewed, ?int $userId): void
    {
        WindowPlan::where('hash', $planHash)->update($reviewed
            ? ['status' => WindowPlan::REVIEWED, 'reviewed_at' => now(), 'reviewed_by' => $userId]
            : ['status' => WindowPlan::EDITED, 'reviewed_at' => null, 'reviewed_by' => null]);
    }

    /** the floor as the review screen draws it */
    public function floorReview(Floor $floor): array
    {
        $house = HousType::find($floor->hous_type_id);
        $settings = $house ? WindowHouseSetting::where('hous_type_id', $house->id)->first() : null;
        $state = $this->floorState($floor);
        $image = $floor->images()->where('type', 'main')->orderBy('order')->first();
        $plan = $state['plan'] ?? null;
        $rows = $plan ? WindowPlanWindow::where('plan_hash', $plan->hash)->orderBy('id')->get()->groupBy('contour_hash') : collect();
        $flats = [];
        foreach (Apartment::where('floor_id', $floor->id)->orderBy('id')->get(['id', 'title', 'svg_content', 'square_value', 'is_disabled']) as $a) {
            $poly = SvgOutline::parse($a->svg_content);
            if (!$poly) {
                continue;
            }
            $key = SvgOutline::hash($poly);
            $flats[] = [
                'id' => $a->id, 'title' => $a->title, 'area' => (float) $a->square_value, 'poly' => $poly, 'contour' => $key,
                'read' => $plan && in_array($key, $plan->contours ?? [], true),
                'windows' => ($rows[$key] ?? collect())->map(fn ($w) => $this->describe($w, $settings, $floor->entrance_number))->values()->all(),
            ];
        }
        $sharing = $plan ? WindowFloorPlan::where('plan_hash', $plan->hash)->count() : 0;
        return [
            'floor' => ['id' => $floor->id, 'title' => $floor->title, 'entrance' => $floor->entrance_number, 'number' => $floor->floor_number],
            'house' => $house ? ['id' => $house->id, 'title' => $house->title] : null,
            'image' => $image?->getUrl(''),
            'width' => WindowFinder::PW,
            'height' => WindowFinder::PH,
            'north' => $settings?->north,
            'labels' => $settings?->labels ?? [],
            'plan' => $plan ? [
                'hash' => $plan->hash, 'status' => $plan->status, 'scale' => $plan->scale,
                'computedAt' => optional($plan->computed_at)->format('d.m.Y H:i'),
                'reviewedAt' => optional($plan->reviewed_at)->format('d.m.Y H:i'),
                'floors' => $sharing,
            ] : null,
            'stale' => (bool) ($state['stale'] ?? false),
            'error' => $state['map']->error ?? null,
            'flats' => $flats,
        ];
    }

    /** the floors of a house with the state of their windows, for the house's tab */
    public function houseOverview(HousType $house): array
    {
        $floors = Floor::where('hous_type_id', $house->id)->orderBy('entrance_number')->orderBy('floor_number')->get();
        $maps = WindowFloorPlan::whereIn('floor_id', $floors->pluck('id'))->get()->keyBy('floor_id');
        $plans = WindowPlan::whereIn('hash', $maps->pluck('plan_hash')->filter()->unique())->get()->keyBy('hash');
        $counts = WindowPlanWindow::whereIn('plan_hash', $plans->keys())->select('plan_hash', DB::raw('count(*) as c'))->groupBy('plan_hash')->pluck('c', 'plan_hash');
        $images = Image::where('imageable_type', Floor::class)->whereIn('imageable_id', $floors->pluck('id'))->where('type', 'main')->get()->groupBy('imageable_id');
        $out = [];
        foreach ($floors as $f) {
            $map = $maps[$f->id] ?? null;
            $plan = $map && $map->plan_hash ? ($plans[$map->plan_hash] ?? null) : null;
            $img = ($images[$f->id] ?? collect())->sortBy('order')->first();
            $state = !$map ? 'none' : ($map->error ? 'error' : (!$img || $img->id !== (int) $map->image_id || $img->path !== $map->image_path ? 'stale' : ($plan->status ?? 'none')));
            $out[] = [
                'id' => $f->id, 'title' => $f->title ?: $f->slug, 'entrance' => $f->entrance_number, 'number' => $f->floor_number,
                'state' => $state, 'error' => $map?->error, 'windows' => $plan ? (int) ($counts[$plan->hash] ?? 0) : 0,
                'plan' => $plan ? substr($plan->hash, 0, 8) : null,
                'image' => $img?->getUrl('plan'),
            ];
        }
        return $out;
    }
}
