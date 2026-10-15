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
        $filters = self::getFiltersData();
        $showResults = false;

        if ($request->hasAny(['quarters', 'realty_types', 'floors', 'rooms', 'min_square', 'max_square', 'studio', 'is_finished', 'window_views'])) {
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

        return $this->view('index2024.search.index', compact('filters', 'apartments', 'showResults', 'request'), [], true);
    }

    public static function searchApartments()
    {
        $query = Apartment::query()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->with(['apartmentDecorations', 'customAttributeRelation']);
        self::excludeParkingApartments($query);

        if (request()->input('rooms')) {
            $query->whereIn('rooms', request()->input('rooms'));
        }

        if ($floors = request()->input('floors')) {
            $query->whereHas('floor', function ($q) use ($floors) {
                $q->whereIn('floor_number', $floors);
            });
        }

        $currency = request()->input('currency', 'usd');
        if ($priceMMin = request()->input('price_m_min')) {
            $priceMMin = (float) $priceMMin - 0.5;
            if ($currency == 'byn') {
                $priceMMin = $priceMMin / CurrencyController::getBynUsd();
            } elseif ($currency == 'rub') {
                $priceMMin = $priceMMin / (CurrencyController::getUsdRub() * 100);
            }
            $query->where('price', '>=', $priceMMin);
        }

        if ($priceMMax = request()->input('price_m_max')) {
            $priceMMax = (float) $priceMMax + 0.5;
            if ($currency == 'byn') {
                $priceMMax = $priceMMax / CurrencyController::getBynUsd();
            } elseif ($currency == 'rub') {
                $priceMMax = $priceMMax / (CurrencyController::getUsdRub() * 100);
            }
            $query->where('price', '<', $priceMMax);
        }

        $query->whereHas('houseType', function ($q) {
            $q->where('hous_types.is_disabled', 0);
        });

        if ($decorationIds = request()->input('decorations')) {
            if (!in_array('any', (array) $decorationIds)) {
                $query->whereHas('apartmentDecorations', function ($q) use ($decorationIds) {
                    $q->whereIn('apartment_decorations.id', $decorationIds)
                        ->orWhereIn('apartment_decorations.parent_id', $decorationIds);
                });
            }
        }

        if ($typeIds = array_diff(request()->input('types', []), [0])) {
            $query->whereHas('apartmentTypes', function ($q) use ($typeIds) {
                $q->whereIn('apartment_types.id', $typeIds);
            });
        }

        if ($minSquare = (float) request()->input('min_square')) {
            $query->where('square_value', '>=', $minSquare);
        }
        if ($maxSquare = (float) request()->input('max_square')) {
            $query->where('square_value', '<=', $maxSquare);
        }
        if ($minPrice = (int) request()->input('min_price')) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice = (int) request()->input('max_price')) {
            $query->where('price', '<=', $maxPrice);
        }

        if ($houseTypeId = (int) request()->input('hous_type_id')) {
            $query->whereHas('floor', function ($q) use ($houseTypeId) {
                $q->where('hous_type_id', $houseTypeId);
            });
        }

        if ($realtyTypeIds = request()->input('realty_types')) {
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
                    $query->whereHas('floor', function ($q) use ($houseTypeIds) {
                        $q->whereIn('hous_type_id', $houseTypeIds);
                    });
                } else {
                    $query->where('id', 0);
                }
            }
        }

        if (request()->input('is_finished')) {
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
                $query->whereIn('id', $apartmentWithIsFinishedIds);
            } else {
                $query->where('id', 0);
            }
        }

        if (request()->input('studio') == 1) {
            $query->where('studio', 1);
        }

        //window_view
        $windowViews = request()->input('window_views');
        if ($windowViews && !in_array('any', (array) $windowViews)) {
            $query->whereHas('windowView', function ($q) use ($windowViews) {
                $q->whereIn('window_views.id', (array) $windowViews);
            });
        }
        //
        

        if (request()->input('special_offer')) {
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

        $sortField = request()->input('sort_field', 'id');
        $sortDir = request()->input('sort_order', 'desc');
        if (!in_array($sortField, ['id', 'price', 'square_value'])) {
            $sortField = 'id';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        if (request()->input('booked') == 1){
            $query->whereNotIn('status', [0, 2, 3]);
        }

        $apartments =  $query->orderBy($sortField, $sortDir)->paginate(15)->withQueryString();

        if ($apartments instanceof \Illuminate\Database\Eloquent\Model) {
            $apartments->price_byn = $apartments->price * CurrencyController::getBynUsd();
            $apartments = collect([$apartments]);
        } else {
            $apartments->each(function ($apartment) {
                $apartment->price_byn = $apartment->price * CurrencyController::getBynUsd();
            });
        }

        return $apartments;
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

        $pricesQuery = Apartment::where('is_disabled', 0)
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
                $baseQuery->where('price', '>=', $priceMMin);
            }
            if ($priceMMax = request()->input('price_m_max')) {
                $priceMMax = (float) $priceMMax + 0.5;
                if ($currency == 'byn') {
                    $priceMMax = $priceMMax / CurrencyController::getBynUsd();
                } elseif ($currency == 'rub') {
                    $priceMMax = $priceMMax / (CurrencyController::getUsdRub() * 100);
                }
                $baseQuery->where('price', '<', $priceMMax);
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
        
        // Если нет результатов - берем абсолютный максимум из всех квартир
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

        $windowViewsQuery = clone $baseQuery;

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
        $originalPricesQuery = Apartment::query()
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


   /* public static function getDynamicFiltersData()
    {
        $query = Apartment::query()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status');

        $query->whereHas('houseType', function ($q) {
            $q->where('hous_types.is_disabled', 0);
        });

        if ($rooms = request()->input('rooms')) {
            $query->whereIn('rooms', (array) $rooms);
        }

        if ($floors = request()->input('floors')) {
            $query->whereHas('floor', function ($q) use ($floors) {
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
                    $query->whereHas('floor', function ($q) use ($houseTypeIds) {
                        $q->whereIn('hous_type_id', $houseTypeIds);
                    });
                } else {
                    $query->where('id', 0);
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
                    $query->whereHas('floor', function ($q) use ($houseTypeIds) {
                        $q->whereIn('hous_type_id', $houseTypeIds);
                    });
                } else {
                    $query->where('id', 0);
                }
            }
        }

        if ($decorationIds = request()->input('decorations')) {
            if (!in_array('any', (array) $decorationIds)) {
                $query->whereHas('apartmentDecorations', function ($q) use ($decorationIds) {
                    $q->whereIn('apartment_decorations.id', $decorationIds)
                        ->orWhereIn('apartment_decorations.parent_id', $decorationIds);
                });
            }
        }

        if ($typeIds = array_diff(request()->input('types', []), [0])) {
            $query->whereHas('apartmentTypes', function ($q) use ($typeIds) {
                $q->whereIn('apartment_types.id', $typeIds);
            });
        }

        if ($minSquare = (int) request()->input('min_square')) {
            $query->where('square_value', '>=', $minSquare);
        }
        if ($maxSquare = (int) request()->input('max_square')) {
            $query->where('square_value', '<=', $maxSquare);
        }

        if ($currency = request()->input('currency', 'usd')) {
            if ($priceMMin = request()->input('price_m_min')) {
                if ($currency == 'byn') {
                    $priceMMin = $priceMMin / CurrencyController::getBynUsd();
                }
                $query->where('price', '>=', $priceMMin);
            }
            if ($priceMMax = request()->input('price_m_max')) {
                if ($currency == 'byn') {
                    $priceMMax = $priceMMax / CurrencyController::getBynUsd();
                }
                $query->where('price', '<=', $priceMMax);
            }
        }

        if (request()->input('studio') == 1) {
            $query->where('studio', 1);
        }

        $windowViews = request()->input('window_views');
        if ($windowViews && !in_array('any', (array) $windowViews)) {
            $query->whereHas('windowView', function ($q) use ($windowViews) {
                $q->whereIn('window_views.id', (array) $windowViews);
            });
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
                $query->whereIn('id', $apartmentWithIsFinishedIds);
            } else {
                $query->where('id', 0);
            }
        }

        if ($houseTypeId = (int) request()->input('hous_type_id')) {
            $query->whereHas('floor', function ($q) use ($houseTypeId) {
                $q->where('hous_type_id', $houseTypeId);
            });
        }

        $allQuarters = Quarter::active()->orderBy('title', 'ASC')->get()->map(function ($quarter) use ($query) {
            $tempQuery = $query->clone();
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

        $allRealtyTypes = RealtyType::active()
            ->where('hide_in_search', 0)
            ->get()
            ->map(function ($realtyType) use ($query) {
                $tempQuery = $query->clone();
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

        $allApartmentDecorations = ApartmentDecoration::whereNull('parent_id')->get()->map(function ($decoration) use ($query) {
            $tempQuery = $query->clone();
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

        $allApartmentTypes = ApartmentType::active()->get()->map(function ($type) use ($query) {
            $tempQuery = $query->clone();
            $count = $tempQuery->whereHas('apartmentTypes', function ($q) use ($type) {
                $q->where('apartment_types.id', $type->id);
            })->count();
            return [
                'id' => $type->id,
                'title' => $type->title,
                'filter_status' => $count > 0 ? 1 : 0,
            ];
        });

        $maxFloor = Floor::whereHas('apartments', function ($q) use ($query) {
            $q->mergeConstraintsFrom($query);
        })->max('floor_number');
        $floors = $maxFloor ? collect(range(1, $maxFloor))->map(function ($floor) use ($query) {
            $tempQuery = $query->clone();
            $count = $tempQuery->whereHas('floor', function ($q) use ($floor) {
                $q->where('floor_number', $floor);
            })->count();
            return [
                'floor_number' => $floor,
                'filter_status' => $count > 0 ? 1 : 0,
            ];
        })->toArray() : [];
        
        
        $maxRooms = $query->clone()->max('rooms');
        $rooms = $maxRooms ? collect(range(1, $maxRooms))->map(function ($room) use ($query) {
            $tempQuery = $query->clone();
            $count = $tempQuery->where('rooms', $room)->count();
            return [
                'room_count' => $room,
                'filter_status' => $count > 0 ? 1 : 0,
            ];
        })->toArray() : [];

        $isFinishedQuery = $query->clone();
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



        $baseQuery = Apartment::query()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status');
        
        // Копируем все фильтры кроме window_view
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
                }
            }
        }
        if ($quarterIds = request()->input('quarters')) {
            if (!in_array('any', (array) $quarterIds)) {
                $houseTypeIds = HousType::active()
                    ->whereHas('quarters', function ($innerQuery) use ($quarterIds) {
                        $innerQuery->whereIn('quarters.id', $quarterIds);
                    })
                    ->pluck('id')
                    ->toArray();
                if ($houseTypeIds) {
                    $baseQuery->whereHas('floor', function ($q) use ($houseTypeIds) {
                        $q->whereIn('hous_type_id', $houseTypeIds);
                    });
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
        if ($minSquare = (int) request()->input('min_square')) {
            $baseQuery->where('square_value', '>=', $minSquare);
        }
        if ($maxSquare = (int) request()->input('max_square')) {
            $baseQuery->where('square_value', '<=', $maxSquare);
        }
        if ($currency = request()->input('currency', 'usd')) {
            if ($priceMMin = request()->input('price_m_min')) {
                if ($currency == 'byn') {
                    $priceMMin = $priceMMin / CurrencyController::getBynUsd();
                }
                $baseQuery->where('price', '>=', $priceMMin);
            }
            if ($priceMMax = request()->input('price_m_max')) {
                if ($currency == 'byn') {
                    $priceMMax = $priceMMax / CurrencyController::getBynUsd();
                }
                $baseQuery->where('price', '<=', $priceMMax);
            }
        }
        if (request()->input('studio') == 1) {
            $baseQuery->where('studio', 1);
        }
        if (request()->input('is_finished') == 1) {
            $finishedIds = DB::table('custom_attributes')
                ->where('attributable_type', 'App\Models\Apartment')
                ->where('data', 'LIKE', '%is_finished%')
                ->where(function ($q) {
                    $q->where('data', 'LIKE', '%is_finished":true%')
                        ->orWhere('data', 'LIKE', '%is_finished":"1"%')
                        ->orWhere('data', 'LIKE', '%is_finished":1%');
                })
                ->pluck('attributable_id')
                ->toArray();
            if ($finishedIds) {
                $baseQuery->whereIn('id', $finishedIds);
            }
        }
        if ($houseTypeId = (int) request()->input('hous_type_id')) {
            $baseQuery->whereHas('floor', function ($q) use ($houseTypeId) {
                $q->where('hous_type_id', $houseTypeId);
            });
        }
        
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

        

        $originalPricesQuery = Apartment::query()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->whereNotNull('price')
            ->where('price', '>', 0);

        if ($selectedRooms = request()->input('rooms')) {
            $originalPricesQuery->whereIn('rooms', (array)$selectedRooms);
        }

        $originalPricesData = $originalPricesQuery->selectRaw('MAX(price) as max, MIN(price) as min')
            ->first()
            ->toArray();

        $originalPricesData['min'] = $originalPricesData['min'] ?? 0;
        $originalPricesData['max'] = $originalPricesData['max'] ?? 0;

        $filteredPricesData = $query->clone()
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
            'min' => floor($originalPricesData['min'] * CurrencyController::getBynUsd()),
            'max' => ceil($originalPricesData['max'] * CurrencyController::getBynUsd()),
            'minInput' => floor($filteredPricesData['min'] * CurrencyController::getBynUsd()),
            'maxInput' => ceil($filteredPricesData['max'] * CurrencyController::getBynUsd()),
        ];

        $currency = request()->input('currency', 'usd');
        if ($currency == 'byn') {
            $prices['byn']['minInput'] = request()->input('price_m_min', $prices['byn']['minInput']);
            $prices['byn']['maxInput'] = request()->input('price_m_max', $prices['byn']['maxInput']);
            $prices['usd']['minInput'] = floor($prices['byn']['minInput'] / CurrencyController::getBynUsd());
            $prices['usd']['maxInput'] = ceil($prices['byn']['maxInput'] / CurrencyController::getBynUsd());
        } else {
            $prices['usd']['minInput'] = request()->input('price_m_min', $prices['usd']['minInput']);
            $prices['usd']['maxInput'] = request()->input('price_m_max', $prices['usd']['maxInput']);
            $prices['byn']['minInput'] = floor($prices['usd']['minInput'] * CurrencyController::getBynUsd());
            $prices['byn']['maxInput'] = ceil($prices['usd']['maxInput'] * CurrencyController::getBynUsd());
        }

        $originalSquareQuery = Apartment::query()
            ->where('is_disabled', 0)
            ->whereNotIn('status', [0, 2])
            ->whereNotNull('status')
            ->whereNotNull('square_value');

        if ($selectedRooms = request()->input('rooms')) {
            $originalSquareQuery->whereIn('rooms', (array)$selectedRooms);
        }

        $originalSquare = $originalSquareQuery->selectRaw('MAX(square_value) as max, MIN(square_value) as min')
            ->first()
            ->toArray();

        $originalSquare['min'] = $originalSquare['min'] ?? 0;
        $originalSquare['max'] = $originalSquare['max'] ?? 0;

        // Вычисление minInput и maxInput для square (со ВСЕМИ фильтрами)
        $filteredSquare = $query->clone()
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
            'count' => $query->count(),
        ];
    }
    */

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
