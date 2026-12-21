<?php

namespace App\Services;

use App\Models\HousType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class GenplanHouseData
{
    public function prepare(Collection $houses): void
    {
        if ($houses->isEmpty()) return;

        $houses->load(['quarters', 'realityTypes', 'customAttributeRelation', 'mapBalloon', 'mainImage']);
        $summary = DB::table('floors')
            ->join('apartments', 'apartments.floor_id', '=', 'floors.id')
            ->whereIn('floors.hous_type_id', $houses->modelKeys())
            ->where('apartments.is_disabled', 0)
            ->whereNotIn('apartments.status', [2, 4])
            ->groupBy('floors.hous_type_id')
            ->selectRaw('floors.hous_type_id, COUNT(*) AS available_count, MIN(CASE WHEN ' . \App\Models\Apartment::visiblePriceSql() . ' AND apartments.price_m > 0 AND apartments.price_m < 9999999 THEN apartments.price_m END) AS min_price_m')
            ->get()->keyBy('hous_type_id');

        foreach ($houses as $house) {
            $row = $summary->get($house->id);
            $house->setAttribute('available_apartments_count', (int) ($row->available_count ?? 0));
            // Preserve the existing Floor accessor's special case and empty-price semantics.
            $house->setAttribute('available_min_price_m', $house->id == 26 ? 0 : (float) ($row->min_price_m ?? 0));
            $house->setAttribute('genplan_data_preloaded', true);
        }
    }
}
