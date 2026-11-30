<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\Floor;
use App\Models\Apartment;
use App\Models\PurchaseTerm;
use App\Models\Credit;
use App\Models\PremiumAdvantages;
use App\Services\WindowOrientation\WindowOrientationPublicViewService;
use App\Services\Windows\WindowService;


class ApartmentController extends Controller
{
    public function __construct(
        private readonly WindowOrientationPublicViewService $windowOrientationPublicView,
        private readonly WindowService $windows,
    ) {
    }

    public function show($type_slug, $floor_slug, $apartment_slug)
    {
        $houseType = HousType::where([['slug', $type_slug], ['is_disabled', 0]])
            ->orWhere(fn ($q) => $q->where('slug', $type_slug)->where('id', 20))
            ->firstOrFail();

        if($houseType->realityTypes->first()->is_premium){
            return $this->premium_show($type_slug, $floor_slug, $apartment_slug);
        }

        $floor = Floor::where([['slug', $floor_slug], ['hous_type_id', $houseType->id]])
            ->firstOrFail();
        $apartment = Apartment::where([['is_disabled', 0], ['slug', $apartment_slug], ['floor_id', $floor->id]])
            ->with('apartmentDecorations')
            ->firstOrFail();

        $sameApartments = Apartment::where([['is_disabled', 0], ['id', '!=', $apartment->id], ['rooms', $apartment->rooms]])
            ->whereHas('houseType', function ($query) use ($houseType) {
                $query->where('hous_type_id', $houseType->id);
            })
            ->where('status', '!=', 2)
            ->limit(3)
            ->get();

        $purchaseTerms = collect();
        $realtyType = $houseType->getRealityType();
        if ($realtyType && $realtyType->inherit_terms_to_apartments) {
            $purchaseTerms = $realtyType->purchaseTerms()->active()->get();
        } else {
            $purchaseTerms = $apartment->purchaseTerms()->active()->get();
        }

        $seoDescription = 'Квартира с отделкой ' . ($apartment->apartmentDecorations->first()->title ?? 'не указана');

        $credits = Credit::with('bank')->orderBy('order', 'asc')->get();

        $windowOrientationView = $this->windowOrientationPublicView->forApartment($houseType, $floor, $apartment);
        // W-13: the windows on the floor plan with their sides of the world
        $windowsView = $this->windows->apartmentView($apartment);

        $viewData = compact('houseType', 'floor', 'apartment', 'purchaseTerms', 'sameApartments', 'seoDescription', 'credits', 'windowOrientationView', 'windowsView');
        if ($apartment->getSeoTitle()) {
            $viewData = ['apartment' => $apartment] + $viewData;
        }
        return $this->view('index2024.apartments.show', $viewData);
    }

        public function premium_show($type_slug, $floor_slug, $apartment_slug)
    {
        $houseType = HousType::where([['slug', $type_slug], ['is_disabled', 0]])
            ->orWhere(fn ($q) => $q->where('slug', $type_slug)->where('id', 20))
            ->firstOrFail();

        $floor = Floor::where([['slug', $floor_slug], ['hous_type_id', $houseType->id]])
            ->firstOrFail();
        $apartment = Apartment::where([['is_disabled', 0], ['slug', $apartment_slug], ['floor_id', $floor->id]])
            ->with('apartmentDecorations')
            ->firstOrFail();

        $sameApartments = Apartment::where([['is_disabled', 0], ['id', '!=', $apartment->id], ['rooms', $apartment->rooms]])
            ->whereHas('houseType', function ($query) use ($houseType) {
                $query->where('hous_type_id', $houseType->id);
            })
            ->where('status', '!=', 2)
            ->limit(3)
            ->get();

        $purchaseTerms = collect();
        $realtyType = $houseType->getRealityType();
        if ($realtyType && $realtyType->inherit_terms_to_apartments) {
            $purchaseTerms = $realtyType->purchaseTerms()->active()->get();
        } else {
            $purchaseTerms = $apartment->purchaseTerms()->active()->get();
        }

        $seoDescription = 'Квартира с отделкой ' . ($apartment->apartmentDecorations->first()->title ?? 'не указана');

        $credits = Credit::with('bank')->get();

        $premium_advantages = PremiumAdvantages::all();
        // W-13: the windows on the floor plan with their sides of the world
        $windowsView = $this->windows->apartmentView($apartment);

        $viewData = compact('houseType', 'floor', 'apartment', 'purchaseTerms', 'sameApartments', 'seoDescription', 'credits', 'premium_advantages', 'windowsView');
        if ($apartment->getSeoTitle()) {
            $viewData = ['apartment' => $apartment] + $viewData;
        }
        return $this->view('index2024.apartments.premium_show', $viewData);
    }

        public function getApartmentsByIdsOrdered()
    {
        $apartmentIds = [2095, 2377, 2390, 2462];
        
        $apartmentsData = collect();
        
        foreach ($apartmentIds as $apartmentId) {
            $apartment = Apartment::where([['is_disabled', 0], ['id', $apartmentId]])
                ->with('apartmentDecorations')
                ->first();
            
            if (!$apartment) {
                continue;
            }
            
            $floor = $apartment->floor;
            $houseType = $apartment->houseType;
            
            $sameApartments = Apartment::where([['is_disabled', 0], ['id', '!=', $apartment->id], ['rooms', $apartment->rooms]])
                ->whereHas('houseType', function ($query) use ($houseType) {
                    $query->where('hous_type_id', $houseType->id);
                })
                ->where('status', '!=', 2)
                ->limit(3)
                ->get();
            
            $purchaseTerms = collect();
            $realtyType = $houseType->getRealityType();
            if ($realtyType && $realtyType->inherit_terms_to_apartments) {
                $purchaseTerms = $realtyType->purchaseTerms()->active()->get();
            } else {
                $purchaseTerms = $apartment->purchaseTerms()->active()->get();
            }
            
            $seoDescription = 'Квартира с отделкой ' . ($apartment->apartmentDecorations->first()->title ?? 'не указана');
            
            $apartmentsData->push([
                'apartment' => $apartment,
                'floor' => $floor,
                'houseType' => $houseType,
                'sameApartments' => $sameApartments,
                'purchaseTerms' => $purchaseTerms,
                'seoDescription' => $seoDescription
            ]);
        }
        
        return $this->view('index2024.pages.promo', compact('apartmentsData'));
    }
}
