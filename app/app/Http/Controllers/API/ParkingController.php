<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\Apartment;
use App\Models\Floor;
use Illuminate\Http\Request;
use App\Http\Controllers\CurrencyController;

class ParkingController extends Controller
{
    public function index(Request $request)
    {
        $parkings = HousType::active()
            ->where('is_disabled', 0)
            ->whereHas('getRealityType', function($q) {
                $q->where('id', 16);
            })
            ->with(['apartments' => function($q) use ($request) {
                $q->where('status', '!=', 2)
                  ->where('is_disabled', 0)
                  ->with('floor');
                
                if ($request->has('charged_station')) {
                    $chargedStation = filter_var($request->input('charged_station'), FILTER_VALIDATE_BOOLEAN);
                    $q->where('charged_station', $chargedStation);
                }
            }])
            ->get();

        $result = [];
        
        foreach ($parkings as $parking) {
            $apartments = $parking->apartments;
            
            $floors = [];
            foreach ($apartments as $apartment) {
                $floorNumber = $apartment->floor ? $apartment->floor->floor_number : null;
                if ($floorNumber !== null) {
                    if (!isset($floors[$floorNumber])) {
                        $floors[$floorNumber] = [];
                    }
                    $floors[$floorNumber][] = [
                        'id' => $apartment->id,
                        'price' => $apartment->price,
                        'square_value' => $apartment->square_value,
                        'status' => $apartment->status,
                        'number' => $apartment->number,
                        'charged_station' => $apartment->charged_station,
                    ];
                }
            }

            ksort($floors);

            $result[] = [
                'id' => $parking->id,
                'name' => $parking->name,
                'slug' => $parking->slug,
                'address' => $parking->address,
                'floors' => $floors,
                'total_spaces' => $apartments->count(),
                'available_spaces' => $apartments->where('status', 1)->count(),
                'min_price' => $apartments->isNotEmpty() ? floor($apartments->min('price')) : 0,
                'max_price' => $apartments->isNotEmpty() ? ceil($apartments->max('price')) : 0,
            ];
        }

        return response()->json($result);
    }

    /**
     * Получить конкретный паркинг с этажами
     */
    public function show($slug, Request $request)
    {
        $houseType = HousType::active()
            ->where([['slug', $slug], ['is_disabled', 0]])
            ->with('floors')
            ->firstOrFail();

        $realtyType = $houseType->getRealityType();
        
        if ($realtyType->id !== 16) {
            return response()->json([
                'error' => 'Этот объект не является паркингом'
            ], 400);
        }

        $query = Apartment::whereHas('floor', function($q) use ($houseType) {
                $q->where('hous_type_id', $houseType->id);
            })
            ->where('status', '!=', 2)
            ->where('is_disabled', 0)
            ->with('floor');

        $query = $this->applyFilters($query, $request);

        $sortField = $request->input('sort_field', 'price');
        $sortDir = $request->input('sort_order', 'asc');
        if (!in_array($sortField, ['id', 'price', 'square_value', 'charged_station'])) {
            $sortField = 'price';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        $apartments = $query->orderBy($sortField, $sortDir)->get();

        $apartments->each(function ($apartment) {
            $apartment->price_byn = $apartment->price * CurrencyController::getBynUsd();
            $apartment->price_rub = $apartment->price * (CurrencyController::getUsdRub() * 100);
        });

        $filtersData = $this->getFiltersData($houseType, $request);

        $floorsData = [];
        foreach ($apartments as $apartment) {
            $floorNumber = $apartment->floor ? $apartment->floor->floor_number : null;
            if ($floorNumber !== null) {
                if (!isset($floorsData[$floorNumber])) {
                    $floorsData[$floorNumber] = [];
                }
                
                $apartmentData = $apartment->toArray();
                unset($apartmentData['floor']);
                
                $floorsData[$floorNumber][] = $apartmentData;
            }
        }

        ksort($floorsData);

        $result = [
            'id' => $houseType->id,
            'number' => explode(" ", $houseType->title)[1],
            'label_image' => $houseType->image->getUrl('label') ?? 0,
            'slug' => $houseType->slug,
            'floors' => [],
            'filters' => $filtersData
        ];

        foreach ($floorsData as $floorNumber => $apartmentsList) {
            $floorImage = null;
            $floor = $houseType->floors->where('floor_number', $floorNumber)->first();
            if ($floor && $floor->image) {
                $floorImage = $floor->image->getUrl('index');
            }

            $result['floors'][] = [
                'number' => (int) $floorNumber,
                'image' => $floorImage,
                'apartments' => $apartmentsList
            ];
        }

        return response()->json($result);
    }

    /**
     * Получить данные по конкретному этажу паркинга
     */
    public function floor($slug, $floorNumber, Request $request)
    {
        $houseType = HousType::active()
            ->where([['slug', $slug], ['is_disabled', 0]])
            ->with('floors')
            ->firstOrFail();

        $realtyType = $houseType->getRealityType();
        
        if ($realtyType->id !== 16) {
            return response()->json([
                'error' => 'Этот объект не является паркингом'
            ], 400);
        }

        $floor = $houseType->floors()
            ->where('floor_number', $floorNumber)
            ->first();

        $query = Apartment::whereHas('floor', function($q) use ($floorNumber, $houseType) {
                $q->where('floor_number', $floorNumber)
                ->where('hous_type_id', $houseType->id);
            })
            ->where('status', '!=', 2)
            ->where('is_disabled', 0)
            ->with('floor');

        $query = $this->applyFilters($query, $request);

        $sortField = $request->input('sort_field', 'price');
        $sortDir = $request->input('sort_order', 'asc');
        if (!in_array($sortField, ['id', 'price', 'square_value', 'charged_station'])) {
            $sortField = 'price';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        $apartments = $query->orderBy($sortField, $sortDir)->get();

        $apartments->each(function ($apartment) {
            $apartment->price_byn = $apartment->price * CurrencyController::getBynUsd();
            $apartment->price_rub = $apartment->price * (CurrencyController::getUsdRub() * 100);
        });

        $filtersData = $this->getFiltersData($houseType, $request, $floorNumber);

        $floorImage = null;
        if ($floor && $floor->image) {
            $floorImage = $floor->image->getUrl('index');
        }

        return response()->json([
            'id' => $houseType->id,
            'number' => explode(" ", $houseType->title)[1],
            'label_image' => $houseType->image->getUrl('label') ?? 0,
            'slug' => $houseType->slug,
            'floor' => [
                'number' => (int) $floorNumber,
                'image' => $floorImage,
            ],
            'apartments' => $apartments,
            'filters' => $filtersData
        ]);
    }

    private function applyFilters($query, Request $request)
    {
        $currency = $request->input('currency', 'usd');
        
        if ($priceMin = $request->input('price_min')) {
            $priceMin = (float) $priceMin - 0.5;
            if ($currency == 'byn') {
                $priceMin = $priceMin / CurrencyController::getBynUsd();
            } elseif ($currency == 'rub') {
                $priceMin = $priceMin / (CurrencyController::getUsdRub() * 100);
            }
            $query->where('price', '>=', $priceMin);
        }

        if ($priceMax = $request->input('price_max')) {
            $priceMax = (float) $priceMax + 0.5;
            if ($currency == 'byn') {
                $priceMax = $priceMax / CurrencyController::getBynUsd();
            } elseif ($currency == 'rub') {
                $priceMax = $priceMax / (CurrencyController::getUsdRub() * 100);
            }
            $query->where('price', '<', $priceMax);
        }

        if ($request->filled('min_square')) {
            $minSquare = (float) $request->input('min_square') - 0.5;
            $query->where('square_value', '>=', $minSquare);
        }
        if ($request->filled('max_square')) {
            $maxSquare = (float) $request->input('max_square') + 0.5;
            $query->where('square_value', '<', $maxSquare);
        }

        if ($request->has('charged_station')) {
            $chargedStation = filter_var($request->input('charged_station'), FILTER_VALIDATE_BOOLEAN);
            $query->where('charged_station', $chargedStation);
        }

        if ($request->input('available') == 1) {
            $query->where('status', 1);
        }

        return $query;
    }

    private function getFiltersData($houseType, Request $request = null, $floorNumber = null)
    {
        if (!$request) {
            $request = request();
        }

        $baseQuery = Apartment::whereHas('floor', function($q) use ($houseType, $floorNumber) {
                $q->where('hous_type_id', $houseType->id);
                if ($floorNumber !== null) {
                    $q->where('floor_number', $floorNumber);
                }
            })
            ->where('status', '!=', 2)
            ->where('is_disabled', 0);

        $filteredQuery = clone $baseQuery;
        $filteredQuery = $this->applyFilters($filteredQuery, $request);

        $originalPrices = $baseQuery->clone()
            ->whereNotNull('price')
            ->where('price', '>', 0)
            ->selectRaw('MAX(price) as max, MIN(price) as min')
            ->first()
            ->toArray();

        $originalPrices['min'] = $originalPrices['min'] ?? 0;
        $originalPrices['max'] = $originalPrices['max'] ?? 0;

        $filteredPrices = $filteredQuery->clone()
            ->whereNotNull('price')
            ->where('price', '>', 0)
            ->selectRaw('MAX(price) as max, MIN(price) as min')
            ->first()
            ->toArray();

        if (empty($filteredPrices['min']) || empty($filteredPrices['max'])) {
            $filteredPrices['min'] = $originalPrices['min'];
            $filteredPrices['max'] = $originalPrices['max'];
        }

        $prices = [
            'usd' => [
                'min' => round($originalPrices['min'], 0, PHP_ROUND_HALF_UP),
                'max' => round($originalPrices['max'], 0, PHP_ROUND_HALF_UP),
                'minInput' => round($filteredPrices['min'], 0, PHP_ROUND_HALF_UP),
                'maxInput' => round($filteredPrices['max'], 0, PHP_ROUND_HALF_UP),
            ],
            'byn' => [
                'min' => round($originalPrices['min'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
                'max' => round($originalPrices['max'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
                'minInput' => round($filteredPrices['min'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
                'maxInput' => round($filteredPrices['max'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
            ],
            'rub' => [
                'min' => round($originalPrices['min'] * (CurrencyController::getUsdRub() * 100), 0, PHP_ROUND_HALF_UP),
                'max' => round($originalPrices['max'] * (CurrencyController::getUsdRub() * 100), 0, PHP_ROUND_HALF_UP),
                'minInput' => round($filteredPrices['min'] * (CurrencyController::getUsdRub() * 100), 0, PHP_ROUND_HALF_UP),
                'maxInput' => round($filteredPrices['max'] * (CurrencyController::getUsdRub() * 100), 0, PHP_ROUND_HALF_UP),
            ]
        ];

        $currency = $request->input('currency', 'usd');
        if ($currency == 'byn') {
            $prices['byn']['minInput'] = $request->input('price_min', $prices['byn']['minInput']);
            $prices['byn']['maxInput'] = $request->input('price_max', $prices['byn']['maxInput']);
            $prices['usd']['minInput'] = round($prices['byn']['minInput'] / CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP);
            $prices['usd']['maxInput'] = round($prices['byn']['maxInput'] / CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP);
        } elseif ($currency == 'rub') {
            $prices['rub']['minInput'] = $request->input('price_min', $prices['rub']['minInput']);
            $prices['rub']['maxInput'] = $request->input('price_max', $prices['rub']['maxInput']);
            $prices['usd']['minInput'] = round($prices['rub']['minInput'] / (CurrencyController::getUsdRub() * 100), 0, PHP_ROUND_HALF_UP);
            $prices['usd']['maxInput'] = round($prices['rub']['maxInput'] / (CurrencyController::getUsdRub() * 100), 0, PHP_ROUND_HALF_UP);
        } else {
            $prices['usd']['minInput'] = $request->input('price_min', $prices['usd']['minInput']);
            $prices['usd']['maxInput'] = $request->input('price_max', $prices['usd']['maxInput']);
            $prices['byn']['minInput'] = round($prices['usd']['minInput'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP);
            $prices['byn']['maxInput'] = round($prices['usd']['maxInput'] * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP);
            $prices['rub']['minInput'] = round($prices['usd']['minInput'] * (CurrencyController::getUsdRub() * 100), 0, PHP_ROUND_HALF_UP);
            $prices['rub']['maxInput'] = round($prices['usd']['maxInput'] * (CurrencyController::getUsdRub() * 100), 0, PHP_ROUND_HALF_UP);
        }

        $originalSquare = $baseQuery->clone()
            ->whereNotNull('square_value')
            ->selectRaw('MAX(square_value) as max, MIN(square_value) as min')
            ->first()
            ->toArray();

        $originalSquare['min'] = $originalSquare['min'] ?? 0;
        $originalSquare['max'] = $originalSquare['max'] ?? 0;

        $filteredSquare = $filteredQuery->clone()
            ->whereNotNull('square_value')
            ->selectRaw('MAX(square_value) as max, MIN(square_value) as min')
            ->first()
            ->toArray();

        if (empty($filteredSquare['min']) || empty($filteredSquare['max'])) {
            $filteredSquare['min'] = $originalSquare['min'];
            $filteredSquare['max'] = $originalSquare['max'];
        }

        $square = [
            'min' => round($originalSquare['min'], 0, PHP_ROUND_HALF_UP),
            'max' => round($originalSquare['max'], 0, PHP_ROUND_HALF_UP),
            'minInput' => $request->input('min_square', round($filteredSquare['min'], 0, PHP_ROUND_HALF_UP)),
            'maxInput' => $request->input('max_square', round($filteredSquare['max'], 0, PHP_ROUND_HALF_UP)),
        ];
        
        $chargedStation = 0;
        if ($request->has('charged_station')) {
            $chargedStation = filter_var($request->input('charged_station'), FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
        }

        return [
            'prices' => $prices,
            'square' => $square,
            'charged_station' => $chargedStation,
            'count' => $filteredQuery->count()
        ];
    }
}
