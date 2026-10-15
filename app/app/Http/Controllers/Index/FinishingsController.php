<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Finishing;
use App\Models\Apartment;
use App\Models\RealtyType;
use App\Models\PurchaseTerm;
use App\Models\Image\Image;
use Illuminate\Http\Request;
use App\Services\PageComponents;

class FinishingsController extends Controller
{
	protected $perPage = 6;

	public function index(PageComponents $pageComponents)
	{
		$pageComponents->loadKeys([PageComponents::SLUG_FINISHINGS_TEXT, PageComponents::SLUG_FINISHINGS_APARTMENT_TYPES]);
		$finishingsText = $pageComponents->getComponents(PageComponents::SLUG_FINISHINGS_TEXT);
		$finishings = Finishing::active()->get();
	
		$purchaseTerms = PurchaseTerm::active()->get();
		
		return $this->view('index2024.finishings.index', compact('finishings', 'finishingsText','purchaseTerms'));
	}

public function show($slug)
{
    $article = Finishing::query()->where('slug', $slug)->firstOrFail();

    $apartments = Apartment::where('is_disabled', 0)
		->whereNotIn('status', [0, 2])
        ->with('apartmentDecorations')
        ->whereHas('apartmentDecorations', function ($q) use ($article) {
            $q->where('apartment_decorations.id', $article->apartment_decoration_id)
                ->orWhere('apartment_decorations.parent_id', $article->apartment_decoration_id);
        })
        ->get();

    
    $filtersData = ApartmentTypeController::getFiltersData($apartments);
    
    $finishingBlocks = optional($article->custom_attributes)->finishing_blocks;
    if($finishingBlocks && $finishingBlocks->isNotEmpty()) {
        $finishingBlocks = $finishingBlocks->toArray();
    }
    
    if($finishingBlocks){
        foreach ($finishingBlocks as $blockIndex => $block){
            if($block['rows']){
                foreach($block['rows'] as $rowIndex => $row){
                    $image = false;
                    if($row['image_id']){
                        $image = Image::where('id', $row['image_id'])->first();
                    }
                    $finishingBlocks[$blockIndex]['rows'][$rowIndex]['image'] = $image;
                }
            }
        }
    }
    
    $filtersData['decorations'] = collect();
    
    return $this->view('index2024.finishings.show', compact('article', 'apartments', 'filtersData', 'finishingBlocks'));
}
}
