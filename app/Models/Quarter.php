<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use Illuminate\Support\Facades\DB;

class Quarter extends SeoTagSable implements CustomAttributableInterface
{
    use CustomAttributableTrait;
    use ImageableTrait;

    protected $guarded = ['id'];
    
    public function getShortTitleAttribute(){
        if (preg_match('/"(.*?)"/', $this->title, $matches)) return $matches[1];
        return $this->title;
    }
    
    public function scopeActive($query){
        $query->where('is_disabled', false);
    }
    
    public function houseTypes()
    {
        return $this->belongsToMany(HousType::class);
    }

    private const PARKING_REALTY_TYPE_ID = 16;
    private const INDIVIDUAL_PROJECT_PRICE_LABEL = 'Индивидуальный проект';

    public static function mapSummaries($quarterIds)
    {
        $quarterIds = collect($quarterIds)->unique()->values();

        $summaries = $quarterIds->mapWithKeys(function ($id) {
            return [$id => [
                'min_price' => null,
                'price_label' => null,
                'houses_count' => 0,
                'parkings_count' => 0,
            ]];
        })->all();

        if (empty($summaries)) return collect();

        $apartments = static::mapSummariesBaseQuery($quarterIds)
            ->whereNotIn('hous_types.id', static::mapSummariesParkingHouseIds())
            ->whereNotIn('apartments.status', [2, 4])
            ->where('apartments.price', '>', 0)
            ->groupBy('hous_type_quarter.quarter_id')
            ->select([
                'hous_type_quarter.quarter_id as quarter_id',
                DB::raw('MIN(CASE WHEN ' . Apartment::visiblePriceSql() . ' THEN apartments.price END) as min_price'),
                DB::raw('COUNT(DISTINCT hous_types.id) as houses_count'),
            ])
            ->get();

        foreach ($apartments as $row) {
            if (!isset($summaries[$row->quarter_id])) continue;
            $summaries[$row->quarter_id]['min_price'] = $row->min_price !== null ? (float) $row->min_price : null;
            $summaries[$row->quarter_id]['houses_count'] = (int) $row->houses_count;
        }

        $parkings = static::mapSummariesBaseQuery($quarterIds)
            ->join('hous_type_realty_type', 'hous_type_realty_type.hous_type_id', '=', 'hous_types.id')
            ->where('hous_type_realty_type.realty_type_id', self::PARKING_REALTY_TYPE_ID)
            ->whereNotIn('apartments.status', [2, 4])
            ->groupBy('hous_type_quarter.quarter_id')
            ->select([
                'hous_type_quarter.quarter_id as quarter_id',
                DB::raw('COUNT(DISTINCT hous_types.id) as parkings_count'),
            ])
            ->get();

        foreach ($parkings as $row) {
            if (!isset($summaries[$row->quarter_id])) continue;
            $summaries[$row->quarter_id]['parkings_count'] = (int) $row->parkings_count;
        }

        $noApartmentsHouses = static::mapSummariesNoApartmentsQuery($quarterIds)->get();

        foreach ($noApartmentsHouses as $row) {
            if (!isset($summaries[$row->quarter_id])) continue;
            $count = (int) $row->houses_count;
            $summaries[$row->quarter_id]['houses_count'] += $count;

            if ($summaries[$row->quarter_id]['min_price'] === null && $count > 0) {
                $summaries[$row->quarter_id]['price_label'] = self::INDIVIDUAL_PROJECT_PRICE_LABEL;
            }
        }

        return collect($summaries);
    }

    private static function mapSummariesBaseQuery($quarterIds)
    {
        return Apartment::query()
            ->from('apartments')
            ->join('floors', 'floors.id', '=', 'apartments.floor_id')
            ->join('hous_types', 'hous_types.id', '=', 'floors.hous_type_id')
            ->join('hous_type_quarter', 'hous_type_quarter.hous_type_id', '=', 'hous_types.id')
            ->whereIn('hous_type_quarter.quarter_id', $quarterIds)
            ->where('apartments.is_disabled', 0)
            ->where('hous_types.is_disabled', false);
    }

    private static function mapSummariesNoApartmentsQuery($quarterIds)
    {
        return DB::table('hous_types')
            ->join('hous_type_quarter', 'hous_type_quarter.hous_type_id', '=', 'hous_types.id')
            ->join('map_points', function ($join) {
                $join->on('map_points.objectable_id', '=', 'hous_types.id')
                    ->where('map_points.objectable_type', HousType::class);
            })
            ->join('hous_type_realty_type', 'hous_type_realty_type.hous_type_id', '=', 'hous_types.id')
            ->whereIn('hous_type_quarter.quarter_id', $quarterIds)
            ->whereIn('hous_type_realty_type.realty_type_id', static::mapSummariesNoApartmentsRealtyTypeIds())
            ->where('hous_types.is_disabled', false)
            ->where('hous_types.hide_for_users', false)
            ->groupBy('hous_type_quarter.quarter_id')
            ->select([
                'hous_type_quarter.quarter_id as quarter_id',
                DB::raw('COUNT(DISTINCT map_points.id) as houses_count'),
            ]);
    }

    private static function mapSummariesNoApartmentsRealtyTypeIds()
    {
        return DB::table('realty_types')
            ->where('no_apartments', 1)
            ->where('id', '!=', self::PARKING_REALTY_TYPE_ID)
            ->select('id');
    }

    private static function mapSummariesParkingHouseIds()
    {
        return DB::table('hous_type_realty_type')
            ->where('realty_type_id', self::PARKING_REALTY_TYPE_ID)
            ->select('hous_type_id');
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'desc');
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function mapImage()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'map');
    }

    public function imagesConfig()
    {
        return [
            'desc' => [
                'index' => [
                    'width' => 1200,
                    'height' => 800,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'preview' => [
                    'width' => 400,
                    'height' => 300,
                    'quality' => 85,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'admin' => [
                    'width' => 200,
                    'height' => 150,
                    'quality' => 80,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
            'map' => [
                'preview' => [
                    'width' => 140,
                    'height' => 205,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }
}