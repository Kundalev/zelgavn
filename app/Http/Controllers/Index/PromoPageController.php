<?php
namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\PromoPage;
use App\Models\Credit;
use App\Services\PromoSelectionService;

class PromoPageController extends Controller
{
    public function show($slug)
    {
        $page=PromoPage::where('slug',$slug)->where('is_active',1)->firstOrFail();
        $service=new PromoSelectionService();
        $selectionItems=$service->resolve($page);
        $selectionGroups=$service->groups($selectionItems);
        $allApartments=array_values(array_map(fn($i)=>$i['entity'],
            array_filter($selectionItems,fn($i)=>$i['type']==='apartment')));
        $sliderImages=$page->sliderImages;
        $credits=$allApartments?Credit::with('bank')->get():collect();
        return view('index2024.promo.index',compact(
            'page','selectionItems','selectionGroups','allApartments','sliderImages','credits'
        ));
    }
}