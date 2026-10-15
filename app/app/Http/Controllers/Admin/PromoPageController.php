<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Controller as BaseController;
use App\Models\PromoPage;
use App\Models\Apartment;
use App\Models\RealtyType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromoPageController extends BaseController
{
    protected $canAdd = true;
    protected $canEdit = true;
    protected $canDelete = true;
    protected $paginateIndex = true;
    protected $defaultOrderColumn = 'id';
    protected $defaultOrderDirection = 'desc';
    
    protected function getModel()
    {
        return PromoPage::class;
    }
    
    protected function getFormViewData(Request $request, $model)
    {
        $data = parent::getFormViewData($request, $model);
        
        $townhouseTypeId = RealtyType::where('slug', 'urbanhouses')->value('id');
        
        $getApartments = function($query) {
            return $query->where('is_disabled', 0)
                ->with(['floor.houseType'])
                ->orderBy('id')
                ->get()
                ->map(function ($item) {
                    $floor = $item->floor;
                    $houseType = $floor ? $floor->houseType : null;
                    
                    $parts = [];
                    $parts[] = "Id. {$item->id}";
                    if ($houseType && $houseType->title) {
                        $parts[] = $houseType->title;
                    }
                    if ($floor) {
                        $parts[] = $floor->title;
                    }

                    $parts[] = $item->title;
                    
                    return [
                        'id' => $item->id,
                        'title' => implode(' - ', $parts),
                    ];
                })
                ->toArray();
        };
        
        // 2-комнатные
        $apartments2Room = $getApartments(
            Apartment::where('rooms', 2)
                ->whereDoesntHave('houseType', function($q) use ($townhouseTypeId) {
                    if ($townhouseTypeId) {
                        $q->whereHas('realityTypes', function($q2) use ($townhouseTypeId) {
                            $q2->where('realty_type_id', $townhouseTypeId);
                        });
                    }
                })
        );
        
        // 3-комнатные
        $apartments3Room = $getApartments(
            Apartment::where('rooms', 3)
                ->whereDoesntHave('houseType', function($q) use ($townhouseTypeId) {
                    if ($townhouseTypeId) {
                        $q->whereHas('realityTypes', function($q2) use ($townhouseTypeId) {
                            $q2->where('realty_type_id', $townhouseTypeId);
                        });
                    }
                })
        );
        
        // 4-комнатные
        $apartments4Room = $getApartments(
            Apartment::where('rooms', 4)
                ->whereDoesntHave('houseType', function($q) use ($townhouseTypeId) {
                    if ($townhouseTypeId) {
                        $q->whereHas('realityTypes', function($q2) use ($townhouseTypeId) {
                            $q2->where('realty_type_id', $townhouseTypeId);
                        });
                    }
                })
        );
        
        $apartmentsTownhouse = [];
        if ($townhouseTypeId) {
            $apartmentsTownhouse = $getApartments(
                Apartment::whereHas('houseType', function($q) use ($townhouseTypeId) {
                    $q->whereHas('realityTypes', function($q2) use ($townhouseTypeId) {
                        $q2->where('realty_type_id', $townhouseTypeId);
                    });
                })
            );
        }
        
        if (empty($apartmentsTownhouse)) {
            $apartmentsTownhouse = $getApartments(
                Apartment::where('studio', 1)
            );
        }
        if (empty($apartmentsTownhouse)) {
            $apartmentsTownhouse = $getApartments(
                Apartment::where('rooms', 0)
            );
        }
        
        return array_merge($data, [
            'apartments2Room' => $apartments2Room,
            'apartments3Room' => $apartments3Room,
            'apartments4Room' => $apartments4Room,
            'apartmentsTownhouse' => $apartmentsTownhouse,
            'selected2Room' => $model->apartment_2_room ?? null,
            'selected3Room' => $model->apartment_3_room ?? null,
            'selected4Room' => $model->apartment_4_room ?? null,
            'selectedTownhouse' => $model->apartment_townhouse ?? null,
        ]);
    }
    
    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'nullable|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('promo_pages')->ignore($model->id ?? null)
            ],
            'apartment_2_room' => 'nullable|exists:apartments,id',
            'apartment_3_room' => 'nullable|exists:apartments,id',
            'apartment_4_room' => 'nullable|exists:apartments,id',
            'apartment_townhouse' => 'nullable|exists:apartments,id',
            'description_2_room' => 'nullable|string',
            'description_3_room' => 'nullable|string',
            'description_4_room' => 'nullable|string',
            'description_townhouse' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }
    
    protected function save(Request $request, $model)
    {
        $data = $request->only([
            'title',
            'slug',
            'apartment_2_room',
            'apartment_3_room',
            'apartment_4_room',
            'apartment_townhouse',
            'description_2_room',
            'description_3_room',
            'description_4_room',
            'description_townhouse',
            'is_active'
        ]);
        
        $data['is_active'] = $request->boolean('is_active');
        
        $model->fill($data);
        $model->save();
        
        $model->syncImages($request->input('images', []));
        
        return $model;
    }
}