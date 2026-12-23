<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use App\Models\RealtyType;
//use App\Models\GenPlanScheme;
use App\Models\Quarter;
use App\Models\ApartmentDecoration;
use App\Models\ApartmentType;
use App\Models\WindowView;
use DB;
use App\Http\Controllers\CurrencyController;
use App\Services\HouseDeliveryDate;

class RealtySearchController extends Controller
{
    private const PARKING_REALTY_TYPE_ID = 16;

    private static function excludeParkingApartments($query)
    {
        return $query->whereDoesntHave('houseType.realityTypes', function ($realtyTypeQuery) {
            $realtyTypeQuery->where('realty_types.id', self::PARKING_REALTY_TYPE_ID);
        });
    }

    public function index(Request $request)
    {
        // Easy Finder counter: /realty-search?ef_count=1&<the result URL's parameters> answers JSON (easyFinderCounts()),
        // only while Easy Finder is on; with Easy Finder off the parameter is a 404.
        if ($request->has('ef_count')) {
            if (!config('easy_finder.enabled', false)) {
                abort(404);
            }
            return response()->json(self::easyFinderCounts($request))
                ->header('Cache-Control', 'no-store, private')
                ->header('X-Robots-Tag', 'noindex');
        }

        $filters = self::getFiltersData();
        $showResults = false;

        $searchKeys = ['quarters', 'realty_types', 'floors', 'rooms', 'min_square', 'max_square', 'price_m_min', 'price_m_max', 'studio', 'is_finished', 'window_views'];
        $easyFinderEnabled = (bool) config('easy_finder.enabled', false);
        if ($easyFinderEnabled) {
            $searchKeys[] = 'easy_finder';
        }
        if ($request->hasAny($searchKeys)) {
            $showResults = true;
        }

        $apartments = collect();

        if ($showResults) {
            $apartments = self::searchApartments();
        }

        if ($request->ajax()) {
            $apartmentsHtml = view('index2024.apartments.card', ['apartments' => $apartments])->render();
            return response()->json([
                'html' => $apartmentsHtml,
                'next_page_url' => $apartments->nextPageUrl(),
            ]);
        }

        $easyFinder = $easyFinderEnabled ? self::easyFinderData() : null;

        return $this->view('index2024.search.index', compact('filters', 'apartments', 'showResults', 'request', 'easyFinder'), [], true);
    }

    public static function searchApartments()
    {
        $query = self::searchApartmentsQuery(request());

        $apartments = $query->paginate(15)->withQueryString();

        if ($apartments->isNotEmpty()) {
            $apartments->each(function ($apartment) {
                $apartment->price_byn = $apartment->price * CurrencyController::getBynUsd();
            });
        }

        return $apartments;
    }

    /**
     * The search query of searchApartments() for the given request parameters, sorted but not paginated:
     * the one source of truth for the /realty-search results and for the Easy Finder counter (easyFinderCounts()).
     */
    public static function searchApartmentsQuery(Request $r)
    {
        $query = Apartment::query()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->with(['apartmentDecorations', 'customAttributeRelation']);
        self::excludeParkingApartments($query);

        if ($r->input('rooms')) {
            $query->whereIn('rooms', $r->input('rooms'));
        }

        if ($floors = $r->input('floors')) {
            $query->whereHas('floor', function ($q) use ($floors) {
                $q->whereIn('floor_number', $floors);
            });
        }

        $currency = $r->input('currency', 'usd');
        if ($priceMMin = $r->input('price_m_min')) {
            $priceMMin = (float) $priceMMin - 0.5;
            if ($currency == 'byn') {
                $priceMMin = $priceMMin / CurrencyController::getBynUsd();
            } elseif ($currency == 'rub') {
                $priceMMin = $priceMMin / (CurrencyController::getUsdRub() * 100);
            }
            $query->wherePriceOrHidden('>=', $priceMMin);
        }

        if ($priceMMax = $r->input('price_m_max')) {
            $priceMMax = (float) $priceMMax + 0.5;
            if ($currency == 'byn') {
                $priceMMax = $priceMMax / CurrencyController::getBynUsd();
            } elseif ($currency == 'rub') {
                $priceMMax = $priceMMax / (CurrencyController::getUsdRub() * 100);
            }
            $query->wherePriceOrHidden('<', $priceMMax);
        }

        $query->whereHas('houseType', function ($q) {
            $q->where('hous_types.is_disabled', 0);
        });

        $decorationIds = array_values(array_filter((array) $r->input('decorations', []), function ($value) {
            return $value !== '' && $value !== null;
        }));
        if ($decorationIds && !in_array('any', $decorationIds)) {
            $query->whereHas('apartmentDecorations', function ($q) use ($decorationIds) {
                $q->whereIn('apartment_decorations.id', $decorationIds)
                    ->orWhereIn('apartment_decorations.parent_id', $decorationIds);
            });
        }

        $typeIds = array_values(array_filter(array_diff((array) $r->input('types', []), [0]), function ($value) {
            return $value !== '' && $value !== null;
        }));
        if ($typeIds) {
            $query->whereHas('apartmentTypes', function ($q) use ($typeIds) {
                $q->whereIn('apartment_types.id', $typeIds);
            });
        }

        if ($minSquare = (float) $r->input('min_square')) {
            $query->where('square_value', '>=', $minSquare);
        }
        if ($maxSquare = (float) $r->input('max_square')) {
            $query->where('square_value', '<=', $maxSquare);
        }
        if ($minPrice = (int) $r->input('min_price')) {
            $query->wherePriceOrHidden('>=', $minPrice);
        }
        if ($maxPrice = (int) $r->input('max_price')) {
            $query->wherePriceOrHidden('<=', $maxPrice);
        }

        if ($houseTypeId = (int) $r->input('hous_type_id')) {
            $query->whereHas('floor', function ($q) use ($houseTypeId) {
                $q->where('hous_type_id', $houseTypeId);
            });
        }

        if ($realtyTypeIds = $r->input('realty_types')) {
            if (!in_array('any', (array) $realtyTypeIds)) {
                $houseTypeIds = DB::table('hous_type_realty_type')
                    ->whereIn('realty_type_id', $realtyTypeIds)
                    ->pluck('hous_type_id')
                    ->toArray();
                if ($houseTypeIds) {
                    $query->whereHas('floor', function ($q) use ($houseTypeIds) {
                        $q->whereIn('hous_type_id', $houseTypeIds);
                    });
                } else {
                    $query->where('id', 0);
                }
            }
        }

        if ($quarterIds = $r->input('quarters')) {
            if (!in_array('any', (array) $quarterIds)) {
                $houseTypeIds = self::efMemo('quarters:' . json_encode($quarterIds), function () use ($quarterIds) {
                    return HousType::active()
                        ->whereHas('quarters', function ($innerQuery) use ($quarterIds) {
                            $innerQuery->whereIn('quarters.id', $quarterIds)
                                ->where('is_disabled', 0);
                        })
                        ->pluck('id')
                        ->toArray();
                });
                if ($houseTypeIds) {
                    $query->whereHas('floor', function ($q) use ($houseTypeIds) {
                        $q->whereIn('hous_type_id', $houseTypeIds);
                    });
                } else {
                    $query->where('id', 0);
                }
            }
        }

        if ($r->has('is_finished') && $r->input('is_finished') !== '' && $r->input('is_finished') !== null) {
            $apartmentWithIsFinishedIds = DB::table('custom_attributes')
                ->where('attributable_type', 'App\Models\Apartment')
                ->where('data', 'LIKE', '%is_finished%')
                ->where(function ($q) {
                    $q->where('data', 'LIKE', '%is_finished":true%')
                    ->orWhere('data', 'LIKE', '%is_finished":"1"%')
                    ->orWhere('data', 'LIKE', '%is_finished":1%');
                })
                ->pluck('attributable_id')
                ->toArray();

            if ((string) $r->input('is_finished') === '0') {
                // is_finished=0: flats not marked «Строительство завершено» (Easy Finder step 3 sent it until
                // 10.11.2026; it now sends finishing=with|without, see applyFinishingFilter()).
                if ($apartmentWithIsFinishedIds) {
                    $query->whereNotIn('id', $apartmentWithIsFinishedIds);
                }
            } elseif ($apartmentWithIsFinishedIds) {
                $query->whereIn('id', $apartmentWithIsFinishedIds);
            } else {
                $query->where('id', 0);
            }
        }

        // Easy Finder step 6 «Когда хотите переехать?»: move=soon|this_year|no_rush (config easy_finder.move), only
        // while Easy Finder is on; by the delivery year of the flat's house type, see applyMoveFilter().
        $move = $r->input('move');
        if (config('easy_finder.enabled', false) && is_string($move) && preg_match('/^[a-z_]{1,20}$/', $move)
            && is_array($moveRule = config('easy_finder.move.' . $move))) {
            self::applyMoveFilter($query, $moveRule);
        }

        // Easy Finder step 3 «Отделка от застройщика?»: finishing=with|without, only while Easy Finder is on; by the
        // flat's «Отделка» (the same apartment decorations as the site's own «Отделка» filter), see applyFinishingFilter().
        $finishing = $r->input('finishing');
        if (config('easy_finder.enabled', false) && ($finishing === 'with' || $finishing === 'without')) {
            self::applyFinishingFilter($query, $finishing);
        }

        if ($r->input('studio') == 1) {
            $query->where('studio', 1);
        }

        //window_view
        $windowViews = $r->input('window_views');
        if ($windowViews && !in_array('any', (array) $windowViews)) {
            $query->whereHas('windowView', function ($q) use ($windowViews) {
                $q->whereIn('window_views.id', (array) $windowViews);
            });
        }

        if ($r->input('special_offer')) {
            $apartmentWithSpecialOfferIds = DB::table('custom_attributes')
                ->where('attributable_type', 'App\Models\Apartment')
                ->where('data', 'LIKE', '%special_offer%')
                ->where('data', 'NOT LIKE', '%special_offer":null%')
                ->pluck('attributable_id')
                ->toArray();
            if ($apartmentWithSpecialOfferIds) {
                $query->whereIn('id', $apartmentWithSpecialOfferIds);
            } else {
                $query->where('id', 0);
            }
        }

        if ($r->input('booked') == 1) {
            $query->where('status', '!=', 3);
        }

        $sortField = $r->input('sort_field', 'id');
        $sortDir = $r->input('sort_order', 'desc');
        
        $allowedSortFields = ['id', 'price', 'square_value'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'id';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }
        
        if ($sortField === 'price') {
            $visible = Apartment::visiblePriceSql();
            $query->orderByRaw('CASE WHEN ' . $visible . ' THEN 0 ELSE 1 END')
                ->orderByRaw('CASE WHEN ' . $visible . ' THEN apartments.price ELSE NULL END ' . $sortDir)
                ->orderBy('apartments.id', 'desc');
        } else {
            $query->orderBy($sortField, $sortDir);
        }

        return $query;
    }

    /**
     * Easy Finder counter (ef_count=1). Takes the parameters the modal puts in its result URL, keeps only the ones the
     * modal sends (whitelisted and normalized, nothing else reaches the query, nothing is echoed back) and counts with
     * searchApartmentsQuery() - the same query the result page paginates, so a count equals that page's total.
     *   total: every answer applied;
     *   facets: for each step that has options, each option on its own with every OTHER step's answer applied
     *   (bedrooms 1-4 via bedrooms_to_rooms, quarters by id, finishing with|without, move by config key).
     * Price and area have no facets: they only narrow the total.
     */
    public static function easyFinderCounts(Request $request): array
    {
        self::$efMemo = [];
        try {
            return self::easyFinderCountsMemoized($request);
        } finally {
            self::$efMemo = null;
        }
    }

    /**
     * Lookups searchApartmentsQuery() makes that do not depend on the flat (house types of the chosen quarters,
     * delivery years, ready flats, «Без отделки» ids), kept only while one easyFinderCounts() runs: its ~20 counts
     * would ask them again and again. null = off: everywhere else every lookup runs as before.
     */
    private static ?array $efMemo = null;

    private static function efMemo(string $key, callable $compute)
    {
        if (self::$efMemo === null) {
            return $compute();
        }
        if (!array_key_exists($key, self::$efMemo)) {
            self::$efMemo[$key] = $compute();
        }
        return self::$efMemo[$key];
    }

    private static function easyFinderCountsMemoized(Request $request): array
    {
        $base = self::easyFinderCountParams($request);
        $count = function (array $params) {
            return (int) self::searchApartmentsQuery(Request::create('/realty-search', 'GET', $params))
                ->toBase()->getCountForPagination();
        };
        $without = function (string $key) use ($base) {
            $p = $base;
            unset($p[$key]);
            return $p;
        };

        $facets = ['bedrooms' => [], 'quarters' => [], 'finishing' => [], 'move' => []];
        $noRooms = $without('rooms');
        foreach ((array) config('easy_finder.bedrooms_to_rooms', []) as $bedrooms => $rooms) {
            $facets['bedrooms'][(string) $bedrooms] = $count($noRooms + ['rooms' => array_map('strval', (array) $rooms)]);
        }
        $noQuarters = $without('quarters');
        foreach (Quarter::active()->orderBy('id')->pluck('id') as $quarterId) {
            $facets['quarters'][(string) $quarterId] = $count($noQuarters + ['quarters' => [(string) $quarterId]]);
        }
        $noFinishing = $without('finishing');
        foreach (['with', 'without'] as $answer) {
            $facets['finishing'][$answer] = $count($noFinishing + ['finishing' => $answer]);
        }
        $noMove = $without('move');
        foreach (self::easyFinderMoveKeys() as $key) {
            $facets['move'][$key] = $count($noMove + ['move' => $key]);
        }

        // groups as JSON objects even when their keys happen to be 0..n-1
        return ['total' => $count($base), 'facets' => array_map(fn ($group) => (object) $group, $facets)];
    }

    /** Move answers the search knows (config easy_finder.move), in the shape searchApartmentsQuery() accepts. */
    private static function easyFinderMoveKeys(): array
    {
        $keys = [];
        foreach ((array) config('easy_finder.move', []) as $key => $rule) {
            if (is_string($key) && preg_match('/^[a-z_]{1,20}$/', $key) && is_array($rule)) {
                $keys[] = $key;
            }
        }
        return $keys;
    }

    /**
     * The Easy Finder result URL's parameters, whitelisted: rooms[] (the rooms bedrooms_to_rooms can produce),
     * quarters[] (ids), finishing, move, currency + price_m_min/max (digits), min/max_square (numbers), booked=1,
     * easy_finder=1. Values outside these shapes are dropped, i.e. treated as an unanswered step.
     */
    private static function easyFinderCountParams(Request $request): array
    {
        $ints = function ($values, int $max) {
            $out = [];
            foreach (array_slice((array) $values, 0, $max) as $v) {
                if (is_scalar($v) && preg_match('/^[1-9][0-9]{0,8}$/', (string) $v) && !in_array((string) $v, $out, true)) {
                    $out[] = (string) $v;
                }
            }
            return $out;
        };
        $p = ['easy_finder' => '1'];

        $knownRooms = [];
        foreach ((array) config('easy_finder.bedrooms_to_rooms', []) as $rooms) {
            foreach ((array) $rooms as $room) {
                $knownRooms[] = (string) $room;
            }
        }
        $rooms = array_values(array_intersect($ints($request->input('rooms'), 50), $knownRooms));
        if ($rooms) {
            $p['rooms'] = $rooms;
        }
        if ($quarters = $ints($request->input('quarters'), 50)) {
            $p['quarters'] = $quarters;
        }
        $finishing = $request->input('finishing');
        if ($finishing === 'with' || $finishing === 'without') {
            $p['finishing'] = $finishing;
        }
        $move = $request->input('move');
        if (is_string($move) && in_array($move, self::easyFinderMoveKeys(), true)) {
            $p['move'] = $move;
        }
        $currency = $request->input('currency');
        if (is_string($currency) && in_array($currency, ['usd', 'byn', 'rub'], true)) {
            $p['currency'] = $currency;
        }
        foreach (['price_m_min', 'price_m_max'] as $key) {
            $v = $request->input($key);
            if (is_scalar($v) && preg_match('/^[0-9]{1,12}$/', (string) $v)) {
                $p[$key] = (string) $v;
            }
        }
        foreach (['min_square', 'max_square'] as $key) {
            $v = $request->input($key);
            if (is_scalar($v) && preg_match('/^[0-9]{1,6}(\.[0-9]{1,2})?$/', (string) $v)) {
                $p[$key] = (string) $v;
            }
        }
        if ((string) $request->input('booked') === '1') {
            $p['booked'] = '1';
        }
        return $p;
    }

    /**
     * Step 6 of "Простой подбор": keeps flats whose house type is delivered within the rule's years, counted from
     * the current year at request time (year_from / year_to: 0 = this year, 1 = next one, null = no bound), plus,
     * when the rule says ready, the flats marked «Строительство завершено» (apartment is_finished) whatever the date.
     * Houses with no delivery date never match a year rule. Dates: App\Services\HouseDeliveryDate.
     */
    private static function applyMoveFilter($query, array $rule)
    {
        $year = (int) now()->year;
        $from = array_key_exists('year_from', $rule) && $rule['year_from'] !== null ? $year + (int) $rule['year_from'] : null;
        $to = array_key_exists('year_to', $rule) && $rule['year_to'] !== null ? $year + (int) $rule['year_to'] : null;
        if (self::$efMemo === null) {
            $houseTypeIds = HouseDeliveryDate::houseTypeIdsByYear($from, $to);
        } else {
            // inside easyFinderCounts(): the years are read once for all move answers; the same filter as
            // HouseDeliveryDate::houseTypeIdsByYear() (the R3 check compares every count with the path above)
            $houseTypeIds = [];
            foreach (self::efMemo('house-years', fn () => HouseDeliveryDate::yearsByHouseType()) as $id => $houseYear) {
                if (($from === null || $houseYear >= $from) && ($to === null || $houseYear <= $to)) {
                    $houseTypeIds[] = $id;
                }
            }
        }

        $readyIds = [];
        if (!empty($rule['ready'])) {
            $readyIds = self::efMemo('move-ready', function () {
                return DB::table('custom_attributes')
                    ->where('attributable_type', 'App\Models\Apartment')
                    ->where('data', 'LIKE', '%is_finished%')
                    ->where(function ($q) {
                        $q->where('data', 'LIKE', '%is_finished":true%')
                            ->orWhere('data', 'LIKE', '%is_finished":"1"%')
                            ->orWhere('data', 'LIKE', '%is_finished":1%');
                    })
                    ->pluck('attributable_id')
                    ->toArray();
            });
        }

        $query->where(function ($q) use ($houseTypeIds, $readyIds) {
            $q->whereRaw('1 = 0');
            if ($houseTypeIds) {
                $q->orWhereHas('floor', function ($f) use ($houseTypeIds) {
                    $f->whereIn('hous_type_id', $houseTypeIds);
                });
            }
            if ($readyIds) {
                $q->orWhereIn('id', $readyIds);
            }
        });
    }

    /**
     * Step 3 of "Простой подбор": with = flats that have a decoration («Отделка») other than «Без отделки»,
     * without = flats that have no other one (every flat on sale has exactly one decoration, so the two answers split
     * all flats). When no decoration is recognized as «Без отделки» the answer does not narrow the search.
     */
    private static function applyFinishingFilter($query, string $answer)
    {
        $noneIds = self::efMemo('finishing-none', function () {
            return self::finishingNoneDecorationIds();
        });
        if (!$noneIds) {
            return;
        }
        $finished = function ($q) use ($noneIds) {
            $q->whereNotIn('apartment_decorations.id', $noneIds);
        };
        if ($answer === 'with') {
            $query->whereHas('apartmentDecorations', $finished);
        } else {
            $query->whereDoesntHave('apartmentDecorations', $finished);
        }
    }

    /**
     * Ids of the «Без отделки» decorations: titles listed in config easy_finder.finishing_none_titles (case and outer
     * spaces ignored) plus their sub-items, the way the site's «Отделка» filter takes a parent with its children.
     */
    public static function finishingNoneDecorationIds(): array
    {
        $titles = [];
        foreach ((array) config('easy_finder.finishing_none_titles', []) as $title) {
            $titles[] = mb_strtolower(trim((string) $title));
        }
        $rows = DB::table('apartment_decorations')->get(['id', 'parent_id', 'title']);
        $ids = [];
        foreach ($rows as $row) {
            if (in_array(mb_strtolower(trim((string) $row->title)), $titles, true)) {
                $ids[] = (int) $row->id;
            }
        }
        if ($ids) {
            foreach ($rows as $row) {
                if ($row->parent_id !== null && in_array((int) $row->parent_id, $ids, true) && !in_array((int) $row->id, $ids, true)) {
                    $ids[] = (int) $row->id;
                }
            }
        }
        return $ids;
    }

    /**
     * Data for the "Простой подбор" modal (config/easy_finder.php): quarters that have flats on sale,
     * price and area bounds over all flats on sale (same conditions as the main filter, without its
     * request-dependent narrowing) and currency rates for the BYN / USD / RUB switch.
     */
    public static function easyFinderData()
    {
        $onSale = function () {
            $query = Apartment::query()
                ->where('is_disabled', 0)
                ->whereNotIn('status', [0, 2])
                ->whereNotNull('status')
                ->whereHas('houseType', function ($q) {
                    $q->where('hous_types.is_disabled', 0);
                });
            self::excludeParkingApartments($query);
            return $query;
        };

        $quarters = [];
        foreach (Quarter::active()->with('images')->orderBy('title', 'ASC')->get() as $quarter) {
            $houseTypeIds = HousType::active()
                ->whereHas('quarters', function ($q) use ($quarter) {
                    $q->where('quarters.id', $quarter->id);
                })
                ->pluck('id')
                ->toArray();
            if (!$houseTypeIds) {
                continue;
            }
            $hasFlats = $onSale()
                ->whereHas('floor', function ($q) use ($houseTypeIds) {
                    $q->whereIn('hous_type_id', $houseTypeIds);
                })
                ->exists();
            if (!$hasFlats) {
                continue;
            }
            $image = $quarter->images->firstWhere('type', 'map') ?: $quarter->images->first();
            $quarters[] = [
                'id' => $quarter->id,
                'title' => $quarter->short_title,
                'image' => $image ? $image->getUrl('original', $quarter) : null,
            ];
        }

        $price = $onSale()->withVisiblePrice()->where('price', '>', 0)->selectRaw('MIN(price) as min, MAX(price) as max')->first();
        $square = $onSale()->whereNotNull('square_value')->selectRaw('MIN(square_value) as min, MAX(square_value) as max')->first();

        return [
            'quarters' => $quarters,
            'price_usd' => ['min' => (int) floor($price->min ?? 0), 'max' => (int) ceil($price->max ?? 0)],
            'square' => ['min' => (int) floor($square->min ?? 0), 'max' => (int) ceil($square->max ?? 0)],
            // Same rates as searchApartments(): BYN = USD * getBynUsd(), RUB = USD * getUsdRub() * 100.
            'rates' => [
                'usd' => 1,
                'byn' => (float) CurrencyController::getBynUsd(),
                'rub' => (float) CurrencyController::getUsdRub() * 100,
            ],
            'bedrooms_to_rooms' => config('easy_finder.bedrooms_to_rooms', []),
        ];
    }

    public static function getFiltersData()
    {
        $quarters = Quarter::active()->orderBy('title', 'ASC')->get();
        $realtyTypes = RealtyType::active()
            ->where('hide_in_search', 0)
            ->whereHas('housTypes', function ($queryHouseTypes) {
                $queryHouseTypes->where('hous_types.is_disabled', 0)
                    ->whereHas('apartments', function ($queryApartments) {
                        $queryApartments->where('is_disabled', 0)
                            ->whereNotIn('status', [0, 2])
                            ->whereNotNull('status');
                        self::excludeParkingApartments($queryApartments);
                    });
            })
            ->get();

        $apartmentDecorations = ApartmentDecoration::whereNull('parent_id')
            ->whereHas('apartments', function ($queryApartments) {
                $queryApartments->where('is_disabled', 0)
                    ->whereNotIn('status', [0, 2])
                    ->whereNotNull('status');
                self::excludeParkingApartments($queryApartments);
                if (request()->input('hous_type_id')) {
                    $queryApartments->whereHas('houseType', function ($houseTypeQuery) {
                        $houseTypeQuery->where('hous_types.id', request()->input('hous_type_id'));
                    });
                }
            })
            ->orWhereHas('children', function ($q) {
                $q->whereHas('apartments', function ($queryApartments) {
                    $queryApartments->where('is_disabled', 0)
                        ->whereNotIn('status', [0, 2])
                        ->whereNotNull('status');
                    self::excludeParkingApartments($queryApartments);
                    if (request()->input('hous_type_id')) {
                        $queryApartments->whereHas('houseType', function ($houseTypeQuery) {
                            $houseTypeQuery->where('hous_types.id', request()->input('hous_type_id'));
                        });
                    }
                });
            })
            ->get();

        $apartmentTypes = ApartmentType::active()
            ->whereHas('apartments', function ($queryApartments) {
                $queryApartments->where('is_disabled', 0)
                    ->whereNotIn('status', [0, 2])
                    ->whereNotNull('status');
                self::excludeParkingApartments($queryApartments);
                if (request()->input('hous_type_id')) {
                    $queryApartments->whereHas('houseType', function ($houseTypeQuery) {
                        $houseTypeQuery->where('hous_types.id', request()->input('hous_type_id'));
                    });
                }
            })
            ->get();

        $floors = [];
        $maxFloor = Floor::max('floor_number');
        if ($maxFloor) {
            $floors = range(1, $maxFloor);
        }

        $rooms = [];
        $maxRoomsQuery = self::excludeParkingApartments(Apartment::query());
        $maxRooms = $maxRoomsQuery->max('rooms');
        if ($maxRooms) {
            $rooms = range(1, $maxRooms);
        }

        $pricesQuery = Apartment::withVisiblePrice()
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->whereNotNull('price')
            ->where('price', '>', 0);
        self::excludeParkingApartments($pricesQuery);
        $pricesQuery->whereHas('houseType', function ($q) {
            $q->where('hous_types.is_disabled', 0);
        });

        if ($selectedRooms = request()->input('rooms')) {
            $pricesQuery->whereIn('rooms', (array)$selectedRooms);
        }

        $pricesData = $pricesQuery->selectRaw('MAX(price) as max, MIN(price) as min')
            ->first()
            ->toArray();

        if (empty($pricesData['min'])) {
            $pricesData['min'] = 0;
        }
        if (empty($pricesData['max'])) {
            $pricesData['max'] = 0;
        }

        $prices = [];
        $prices['usd'] = [
            'min' => floor($pricesData['min']),
            'max' => ceil($pricesData['max']),
        ];
        $prices['byn'] = [
            'min' => round($pricesData['min'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
            'max' => round($pricesData['max'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
        ];
        $prices['rub'] = [
            'min' => floor($pricesData['min'] * (CurrencyController::getUsdRub() * 100)),
            'max' => ceil($pricesData['max'] * (CurrencyController::getUsdRub() * 100)),
        ];

        $currency = request()->input('currency', 'usd');
        if ($currency == 'byn') {
            $prices['byn']['minInput'] = request()->input('price_m_min', $prices['byn']['min']);
            $prices['byn']['maxInput'] = request()->input('price_m_max', $prices['byn']['max']);
            $prices['usd']['minInput'] = floor($prices['byn']['minInput'] / CurrencyController::getBynUsd());
            $prices['usd']['maxInput'] = ceil($prices['byn']['maxInput'] / CurrencyController::getBynUsd());
        } elseif ($currency == 'rub') {
            $prices['rub']['minInput'] = request()->input('price_m_min', $prices['rub']['min']);
            $prices['rub']['maxInput'] = request()->input('price_m_max', $prices['rub']['max']);
            $prices['usd']['minInput'] = floor($prices['rub']['minInput'] / (CurrencyController::getUsdRub() * 100));
            $prices['usd']['maxInput'] = ceil($prices['rub']['maxInput'] / (CurrencyController::getUsdRub() * 100));
        } else {
            $prices['usd']['minInput'] = request()->input('price_m_min', $prices['usd']['min']);
            $prices['usd']['maxInput'] = request()->input('price_m_max', $prices['usd']['max']);
            $prices['byn']['minInput'] = floor($prices['usd']['minInput'] * CurrencyController::getBynUsd());
            $prices['byn']['maxInput'] = ceil($prices['usd']['maxInput'] * CurrencyController::getBynUsd());
            $prices['rub']['minInput'] = floor($prices['usd']['minInput'] * (CurrencyController::getUsdRub() * 100));
            $prices['rub']['maxInput'] = ceil($prices['usd']['maxInput'] * (CurrencyController::getUsdRub() * 100));
        }
        $squareQuery = Apartment::where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->whereNotNull('square_value');
        self::excludeParkingApartments($squareQuery);
        $squareQuery->whereHas('houseType', function ($q) {
            $q->where('hous_types.is_disabled', 0);
        });

        if ($selectedRooms = request()->input('rooms')) {
            $squareQuery->whereIn('rooms', (array)$selectedRooms);
        }

        $squareData = $squareQuery->selectRaw('MAX(square_value) as max, MIN(square_value) as min')
            ->first()
            ->toArray();

        if (empty($squareData['min'])) {
            $squareData['min'] = 0;
        }
        if (empty($squareData['max'])) {
            $squareData['max'] = 0;
        }
        $square = [
            'min' => floor($squareData['min']),
            'max' => ceil($squareData['max']),
            'minInput' => request()->input('min_square', floor($squareData['min'])),
            'maxInput' => request()->input('max_square', ceil($squareData['max'])),
        ];

        $windowViews = WindowView::whereHas('apartments', function ($queryApartments) {
                $queryApartments->where('is_disabled', 0)
                    ->whereNotIn('status', [0, 2])
                    ->whereNotNull('status');
                self::excludeParkingApartments($queryApartments);
                if (request()->input('hous_type_id')) {
                    $queryApartments->whereHas('floor', function ($floorQuery) {
                        $floorQuery->where('hous_type_id', request()->input('hous_type_id'));
                    });
                }
            })
            ->get(['id', 'title']);

        return compact('quarters', 'realtyTypes', 'floors', 'rooms', 'square', 'apartmentDecorations', 'apartmentTypes', 'prices', 'windowViews');
    }

    public static function getDynamicFiltersData()
    {
        // Базовый запрос - единый источник правды для всех фильтров
        $baseQuery = Apartment::query()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->whereHas('houseType', function ($q) {
                $q->where('hous_types.is_disabled', 0);
            });
        self::excludeParkingApartments($baseQuery);

        // ========== ФИЛЬТР ПО ЗАБРОНИРОВАННЫМ ==========
        if (request()->input('booked') == 1) {
            $baseQuery->where('status', '!=', 3);
        }

        // Применяем ВСЕ фильтры к $baseQuery
        if ($rooms = request()->input('rooms')) {
            $baseQuery->whereIn('rooms', (array) $rooms);
        }

        if ($floors = request()->input('floors')) {
            $baseQuery->whereHas('floor', function ($q) use ($floors) {
                $q->whereIn('floor_number', (array) $floors);
            });
        }

        if ($realtyTypeIds = request()->input('realty_types')) {
            if (!in_array('any', (array) $realtyTypeIds)) {
                $houseTypeIds = DB::table('hous_type_realty_type')
                    ->whereIn('realty_type_id', $realtyTypeIds)
                    ->pluck('hous_type_id')
                    ->toArray();
                if ($houseTypeIds) {
                    $baseQuery->whereHas('floor', function ($q) use ($houseTypeIds) {
                        $q->whereIn('hous_type_id', $houseTypeIds);
                    });
                } else {
                    $baseQuery->where('id', 0);
                }
            }
        }

        if ($quarterIds = request()->input('quarters')) {
            if (!in_array('any', (array) $quarterIds)) {
                $houseTypeIds = HousType::active()
                    ->whereHas('quarters', function ($innerQuery) use ($quarterIds) {
                        $innerQuery->whereIn('quarters.id', $quarterIds)
                            ->where('is_disabled', 0);
                    })
                    ->pluck('id')
                    ->toArray();
                if ($houseTypeIds) {
                    $baseQuery->whereHas('floor', function ($q) use ($houseTypeIds) {
                        $q->whereIn('hous_type_id', $houseTypeIds);
                    });
                } else {
                    $baseQuery->where('id', 0);
                }
            }
        }

        if ($decorationIds = request()->input('decorations')) {
            if (!in_array('any', (array) $decorationIds)) {
                $baseQuery->whereHas('apartmentDecorations', function ($q) use ($decorationIds) {
                    $q->whereIn('apartment_decorations.id', $decorationIds)
                        ->orWhereIn('apartment_decorations.parent_id', $decorationIds);
                });
            }
        }

        if ($typeIds = array_diff(request()->input('types', []), [0])) {
            $baseQuery->whereHas('apartmentTypes', function ($q) use ($typeIds) {
                $q->whereIn('apartment_types.id', $typeIds);
            });
        }

        if ($minSquare = (float) request()->input('min_square')) {
            $baseQuery->where('square_value', '>=', $minSquare);
        }
        if ($maxSquare = (float) request()->input('max_square')) {
            $baseQuery->where('square_value', '<=', $maxSquare);
        }

        if ($currency = request()->input('currency', 'usd')) {
            if ($priceMMin = request()->input('price_m_min')) {
                $priceMMin = (float) $priceMMin - 0.5;
                if ($currency == 'byn') {
                    $priceMMin = $priceMMin / CurrencyController::getBynUsd();
                } elseif ($currency == 'rub') {
                    $priceMMin = $priceMMin / (CurrencyController::getUsdRub() * 100);
                }
                $baseQuery->wherePriceOrHidden('>=', $priceMMin);
            }
            if ($priceMMax = request()->input('price_m_max')) {
                $priceMMax = (float) $priceMMax + 0.5;
                if ($currency == 'byn') {
                    $priceMMax = $priceMMax / CurrencyController::getBynUsd();
                } elseif ($currency == 'rub') {
                    $priceMMax = $priceMMax / (CurrencyController::getUsdRub() * 100);
                }
                $baseQuery->wherePriceOrHidden('<', $priceMMax);
            }
        }

        if (request()->input('studio') == 1) {
            $baseQuery->where('studio', 1);
        }

        if (request()->input('is_finished') == 1) {
            $apartmentWithIsFinishedIds = DB::table('custom_attributes')
                ->where('attributable_type', 'App\Models\Apartment')
                ->where('data', 'LIKE', '%is_finished%')
                ->where(function ($q) {
                    $q->where('data', 'LIKE', '%is_finished":true%')
                        ->orWhere('data', 'LIKE', '%is_finished":"1"%')
                        ->orWhere('data', 'LIKE', '%is_finished":1%');
                })
                ->pluck('attributable_id')
                ->toArray();
            
            if ($apartmentWithIsFinishedIds) {
                $baseQuery->whereIn('id', $apartmentWithIsFinishedIds);
            } else {
                $baseQuery->where('id', 0);
            }
        }

        if ($houseTypeId = (int) request()->input('hous_type_id')) {
            $baseQuery->whereHas('floor', function ($q) use ($houseTypeId) {
                $q->where('hous_type_id', $houseTypeId);
            });
        }
        
        $windowViewsFilter = request()->input('window_views');
        if ($windowViewsFilter && !in_array('any', (array) $windowViewsFilter)) {
            $baseQuery->whereHas('windowView', function ($q) use ($windowViewsFilter) {
                $q->whereIn('window_views.id', (array) $windowViewsFilter);
            });
        }

        // ========== КВАРТАЛЫ ==========
        $allQuarters = Quarter::active()->orderBy('title', 'ASC')->get()->map(function ($quarter) use ($baseQuery) {
            $tempQuery = $baseQuery->clone();
            $houseTypeIds = HousType::active()
                ->whereHas('quarters', function ($innerQuery) use ($quarter) {
                    $innerQuery->where('quarters.id', $quarter->id)
                        ->where('is_disabled', 0);
                })
                ->pluck('id')
                ->toArray();
            $count = $houseTypeIds ? $tempQuery->whereHas('floor', function ($q) use ($houseTypeIds) {
                $q->whereIn('hous_type_id', $houseTypeIds);
            })->count() : 0;
            return [
                'id' => $quarter->id,
                'title' => $quarter->title,
                'filter_status' => $count > 0 ? 1 : 0,
            ];
        });

        // ========== ТИПЫ НЕДВИЖИМОСТИ ==========
        $allRealtyTypes = RealtyType::active()
            ->where('hide_in_search', 0)
            ->get()
            ->map(function ($realtyType) use ($baseQuery) {
                $tempQuery = $baseQuery->clone();
                $houseTypeIds = DB::table('hous_type_realty_type')
                    ->where('realty_type_id', $realtyType->id)
                    ->pluck('hous_type_id')
                    ->toArray();
                $count = $houseTypeIds ? $tempQuery->whereHas('floor', function ($q) use ($houseTypeIds) {
                    $q->whereIn('hous_type_id', $houseTypeIds);
                })->count() : 0;
                return [
                    'id' => $realtyType->id,
                    'title' => $realtyType->title,
                    'filter_status' => $count > 0 ? 1 : 0,
                ];
            });

        // ========== ОТДЕЛКА ==========
        $allApartmentDecorations = ApartmentDecoration::whereNull('parent_id')->get()->map(function ($decoration) use ($baseQuery) {
            $tempQuery = $baseQuery->clone();
            $count = $tempQuery->whereHas('apartmentDecorations', function ($q) use ($decoration) {
                $q->where('apartment_decorations.id', $decoration->id)
                    ->orWhere('apartment_decorations.parent_id', $decoration->id);
            })->count();
            return [
                'id' => $decoration->id,
                'title' => $decoration->title,
                'filter_status' => $count > 0 ? 1 : 0,
            ];
        });

        // ========== ТИПЫ КВАРТИР ==========
        $allApartmentTypes = ApartmentType::active()->get()->map(function ($type) use ($baseQuery) {
            $tempQuery = $baseQuery->clone();
            $count = $tempQuery->whereHas('apartmentTypes', function ($q) use ($type) {
                $q->where('apartment_types.id', $type->id);
            })->count();
            return [
                'id' => $type->id,
                'title' => $type->title,
                'filter_status' => $count > 0 ? 1 : 0,
            ];
        });

        // ========== ЭТАЖИ ==========
        $maxFloor = Floor::whereHas('apartments', function ($q) use ($baseQuery) {
            $q->mergeConstraintsFrom($baseQuery);
        })->max('floor_number');
        
        $floors = $maxFloor ? collect(range(1, $maxFloor))->map(function ($floor) use ($baseQuery) {
            $tempQuery = $baseQuery->clone();
            $count = $tempQuery->whereHas('floor', function ($q) use ($floor) {
                $q->where('floor_number', $floor);
            })->count();
            return [
                'floor_number' => $floor,
                'filter_status' => $count > 0 ? 1 : 0,
            ];
        })->toArray() : [];

        // ========== КОМНАТЫ ==========
        $maxRooms = $baseQuery->clone()->max('rooms');
        
        if ($maxRooms === null) {
            $maxRoomsQuery = self::excludeParkingApartments(Apartment::query());
            $maxRooms = $maxRoomsQuery->max('rooms');
        }
        
        $rooms = $maxRooms ? collect(range(1, $maxRooms))->map(function ($room) use ($baseQuery) {
            $tempQuery = $baseQuery->clone();
            $count = $tempQuery->where('rooms', $room)->count();
            return [
                'room_count' => $room,
                'filter_status' => $count > 0 ? 1 : 0,
            ];
        })->toArray() : [];

        // ========== ГОТОВЫЕ КВАРТИРЫ ==========
        $isFinishedQuery = $baseQuery->clone();
        $finishedApartmentIds = DB::table('custom_attributes')
            ->where('attributable_type', 'App\Models\Apartment')
            ->where('data', 'LIKE', '%is_finished%')
            ->where(function ($q) {
                $q->where('data', 'LIKE', '%is_finished":true%')
                    ->orWhere('data', 'LIKE', '%is_finished":"1"%')
                    ->orWhere('data', 'LIKE', '%is_finished":1%');
            })
            ->pluck('attributable_id')
            ->toArray();

        $isFinishedCount = 0;
        if ($finishedApartmentIds) {
            $isFinishedCount = $isFinishedQuery->whereIn('id', $finishedApartmentIds)->count();
        }

        $isFinished = [
            'filter_status' => $isFinishedCount > 0 ? 1 : 0,
        ];

        // ========== ВИД ИЗ ОКОН ==========
        $allWindowViews = WindowView::all()
            ->map(function ($windowView) use ($baseQuery) {
                $tempQuery = $baseQuery->clone();
                $count = $tempQuery->whereHas('windowView', function ($q) use ($windowView) {
                    $q->where('window_views.id', $windowView->id);
                })->count();
                
                return [
                    'id' => $windowView->id,
                    'title' => $windowView->title,
                    'filter_status' => $count > 0 ? 1 : 0,
                ];
            });

        // ========== ЦЕНЫ ==========
        $originalPricesQuery = Apartment::withVisiblePrice()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->whereNotNull('price')
            ->where('price', '>', 0);
        self::excludeParkingApartments($originalPricesQuery);
        $originalPricesQuery->whereHas('houseType', function ($q) {
            $q->where('hous_types.is_disabled', 0);
        });

        if ($selectedRooms = request()->input('rooms')) {
            $originalPricesQuery->whereIn('rooms', (array)$selectedRooms);
        }

        $originalPricesData = $originalPricesQuery->selectRaw('MAX(price) as max, MIN(price) as min')
            ->first()
            ->toArray();

        $originalPricesData['min'] = $originalPricesData['min'] ?? 0;
        $originalPricesData['max'] = $originalPricesData['max'] ?? 0;

        $filteredPricesData = $baseQuery->clone()
            ->withVisiblePrice()
            ->selectRaw('MAX(price) as max, MIN(price) as min')
            ->whereNotNull('price')
            ->where('price', '>', 0)
            ->first()
            ->toArray();

        if (empty($filteredPricesData['min']) || empty($filteredPricesData['max'])) {
            $filteredPricesData['min'] = $originalPricesData['min'];
            $filteredPricesData['max'] = $originalPricesData['max'];
        }

        $prices = [];
        $prices['usd'] = [
            'min' => floor($originalPricesData['min']),
            'max' => ceil($originalPricesData['max']),
            'minInput' => floor($filteredPricesData['min']),
            'maxInput' => ceil($filteredPricesData['max']),
        ];
        $prices['byn'] = [
            'min' => round($originalPricesData['min'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
            'max' => round($originalPricesData['max'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
            'minInput' => round($filteredPricesData['min'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
            'maxInput' => round($filteredPricesData['max'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
        ];
        $prices['rub'] = [
            'min' => floor($originalPricesData['min'] * (CurrencyController::getUsdRub() * 100)),
            'max' => ceil($originalPricesData['max'] * (CurrencyController::getUsdRub() * 100)),
            'minInput' => floor($filteredPricesData['min'] * (CurrencyController::getUsdRub() * 100)),
            'maxInput' => ceil($filteredPricesData['max'] * (CurrencyController::getUsdRub() * 100)),
        ];

        $currency = request()->input('currency', 'usd');
        if ($currency == 'byn') {
            $prices['byn']['minInput'] = request()->input('price_m_min', $prices['byn']['minInput']);
            $prices['byn']['maxInput'] = request()->input('price_m_max', $prices['byn']['maxInput']);
            $prices['usd']['minInput'] = floor($prices['byn']['minInput'] / CurrencyController::getBynUsd());
            $prices['usd']['maxInput'] = ceil($prices['byn']['maxInput'] / CurrencyController::getBynUsd());
        } elseif ($currency == 'rub') {
            $prices['rub']['minInput'] = request()->input('price_m_min', $prices['rub']['minInput']);
            $prices['rub']['maxInput'] = request()->input('price_m_max', $prices['rub']['maxInput']);
            $prices['usd']['minInput'] = floor($prices['rub']['minInput'] / (CurrencyController::getUsdRub() * 100));
            $prices['usd']['maxInput'] = ceil($prices['rub']['maxInput'] / (CurrencyController::getUsdRub() * 100));
        } else {
            $prices['usd']['minInput'] = request()->input('price_m_min', $prices['usd']['minInput']);
            $prices['usd']['maxInput'] = request()->input('price_m_max', $prices['usd']['maxInput']);
            $prices['byn']['minInput'] = floor($prices['usd']['minInput'] * CurrencyController::getBynUsd());
            $prices['byn']['maxInput'] = ceil($prices['usd']['maxInput'] * CurrencyController::getBynUsd());
            $prices['rub']['minInput'] = floor($prices['usd']['minInput'] * (CurrencyController::getUsdRub() * 100));
            $prices['rub']['maxInput'] = ceil($prices['usd']['maxInput'] * (CurrencyController::getUsdRub() * 100));
        }

        // ========== ПЛОЩАДЬ ==========
        $originalSquareQuery = Apartment::query()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->whereNotNull('square_value');
        self::excludeParkingApartments($originalSquareQuery);
        $originalSquareQuery->whereHas('houseType', function ($q) {
            $q->where('hous_types.is_disabled', 0);
        });

        if ($selectedRooms = request()->input('rooms')) {
            $originalSquareQuery->whereIn('rooms', (array)$selectedRooms);
        }

        $originalSquare = $originalSquareQuery->selectRaw('MAX(square_value) as max, MIN(square_value) as min')
            ->first()
            ->toArray();

        $originalSquare['min'] = $originalSquare['min'] ?? 0;
        $originalSquare['max'] = $originalSquare['max'] ?? 0;

        $filteredSquare = $baseQuery->clone()
            ->selectRaw('MAX(square_value) as max, MIN(square_value) as min')
            ->whereNotNull('square_value')
            ->first()
            ->toArray();

        if (empty($filteredSquare['min']) || empty($filteredSquare['max'])) {
            $filteredSquare['min'] = $originalSquare['min'];
            $filteredSquare['max'] = $originalSquare['max'];
        }

        $square = [
            'min' => floor($originalSquare['min']),
            'max' => ceil($originalSquare['max']),
            'minInput' => floor($filteredSquare['min']),
            'maxInput' => ceil($filteredSquare['max']),
        ];
        $square['minInput'] = request()->input('min_square', $square['minInput']);
        $square['maxInput'] = request()->input('max_square', $square['maxInput']);

        return [
            'quarters' => $allQuarters,
            'realty_types' => $allRealtyTypes,
            'floors' => $floors,
            'rooms' => $rooms,
            'square' => $square,
            'decorations' => $allApartmentDecorations,
            'types' => $allApartmentTypes,
            'prices' => $prices,
            'is_finished' => $isFinished,
            'window_views' => $allWindowViews,
            'count' => $baseQuery->count(),
        ];
    }

    public function byRooms(Request $request, $rooms = null)
    {
        if ($rooms === null) {
            return $this->index($request);
        }
        
        if (!in_array((int)$rooms, [1, 2, 3, 4, 5, 6])) {
            abort(404);
        }

        $request->merge(['rooms' => [(int)$rooms]]);
        
        $filters = self::getFiltersData();
        
        $apartments = self::searchApartments();


        $showResults = true;
        
        $roomTitles = [
            1 => '1-комнатные квартиры',
            2 => '2-комнатные квартиры', 
            3 => '3-комнатные квартиры',
            4 => '4-комнатные квартиры',
            5 => '5-комнатные квартиры',
            6 => '6-комнатные квартиры'
        ];
        
        
        if ($request->ajax()) {
            $apartmentsHtml = view('index2024.apartments.card', ['apartments' => $apartments])->render();
            return response()->json([
                'html' => $apartmentsHtml,
                'next_page_url' => $apartments->nextPageUrl(),
            ]);
        }


        if(!$apartments->total()){
            return $this->view('index2024.search.empty', compact('rooms'));
        }else{
            return $this->view('index2024.search.rooms', compact('filters', 'apartments', 'rooms', 'showResults'), [], true);
        }
    }
}