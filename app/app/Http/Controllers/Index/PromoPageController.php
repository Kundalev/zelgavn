<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\PromoPage;
use App\Models\Apartment;
use Illuminate\Http\Request;
use App\Models\Credit;

class PromoPageController extends Controller
{
    public function show($slug)
    {
        $page = PromoPage::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();
        
        // Достаем квартиры ПО ИХ ID из конкретных полей
        $apartment2Room = null;
        $apartment3Room = null;
        $apartment4Room = null;
        $apartmentTownhouse = null;
        
        // Описания для каждой квартиры
        $description2Room = null;
        $description3Room = null;
        $description4Room = null;
        $descriptionTownhouse = null;
        
        if ($page->apartment_2_room) {
            $apartment2Room = Apartment::where('id', $page->apartment_2_room)
                ->where('is_disabled', 0)
                ->with(['apartmentDecorations', 'apartmentTypes', 'floor', 'houseType'])
                ->first();
            $description2Room = $page->description_2_room;
        }
        
        if ($page->apartment_3_room) {
            $apartment3Room = Apartment::where('id', $page->apartment_3_room)
                ->where('is_disabled', 0)
                ->with(['apartmentDecorations', 'apartmentTypes', 'floor', 'houseType'])
                ->first();
            $description3Room = $page->description_3_room;
        }
        
        if ($page->apartment_4_room) {
            $apartment4Room = Apartment::where('id', $page->apartment_4_room)
                ->where('is_disabled', 0)
                ->with(['apartmentDecorations', 'apartmentTypes', 'floor', 'houseType'])
                ->first();
            $description4Room = $page->description_4_room;
        }
        
        if ($page->apartment_townhouse) {
            $apartmentTownhouse = Apartment::where('id', $page->apartment_townhouse)
                ->where('is_disabled', 0)
                ->with(['apartmentDecorations', 'apartmentTypes', 'floor', 'houseType'])
                ->first();
            $descriptionTownhouse = $page->description_townhouse;
        }
        
        // Изображения для слайдера
        $sliderImages = $page->sliderImages;

        $credits = Credit::with('bank')->get();
        
        return view('index2024.promo.index', compact(
            'apartment2Room',
            'apartment3Room',
            'apartment4Room',
            'apartmentTownhouse',
            'description2Room',
            'description3Room',
            'description4Room',
            'descriptionTownhouse',
            'sliderImages',
            'page',
            'credits'
        ));
    }
}