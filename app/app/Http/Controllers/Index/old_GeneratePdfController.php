<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage; 

use SaferMobility\LaravelGotenberg\Enums\Format;
use SaferMobility\LaravelGotenberg\Enums\Orientation;
use SaferMobility\LaravelGotenberg\Facades\Gotenberg;

use App\Models\Apartment;
use App\Models\Quarter;
use App\Models\MapPoint;



class GeneratePdfController extends Controller
{
    public function generate(Request $request)
    {
        $date = Carbon::today()->locale('ru')->isoFormat('D MMMM YYYY г.');
        $apartment = Apartment::with('houseType')->where('id', $request->apartment_id)->first();
         
        $floor = $apartment->getFloor();
        $houseType = $apartment->houseType;

        $images = $this->getBase64Images($floor, $apartment, $houseType);
        
        $content = optional($apartment->custom_attributes)->content;
        if(!$content) $content = optional($houseType->custom_attributes)->content;

        $blocks = [];

        if($content){
            $content = preg_replace('/^<p>/i', '', $content);
            $content = preg_replace('/<\/p>$/i', '', $content);
            
            preg_match_all('/(<strong[^>]*>.*?<\/strong>)(.*?)(?=<strong|$)/is', $content . '<strong>', $matches);
            
            
            for ($i = 0; $i < count($matches[0]); $i++) {
                if (!empty($matches[1][$i])) {
                    $blocks[] = [
                        'strong' => $matches[1][$i],
                        'content' => trim($matches[2][$i] ?? '')
                    ];
                }
            }
        }

        $svg = $apartment->svg_content;
        $svg = $this->addStrokeToPath($svg);

        $quarter = $houseType->getQuarter();

        $coordinates = json_decode($quarter->polygon_json, 1);
				
				$quartersData[] = [
					'type' => 'Feature',
					'properties' => [
						'id' => $quarter->id,
						'name' => $quarter->title,
						'caption' => $quarter->type_title
					],
					'geometry' => [
						'type' => 'Polygon',
						'coordinates' => [$coordinates]
					]
				];


        $htmlDecoration = $apartment->apartmentDecorations[0]->content;
        $cleanDecorationHtml = preg_replace('/<img[^>]+>/', '', $htmlDecoration);
        $decorationContent = $this->parseDecorationHtml($cleanDecorationHtml);
 
        preg_match('/<img[^>]+src="([^">]+)"/', $htmlDecoration, $matches);
        $imagePath = $matches[1] ?? null;
        $imageUrl = $imagePath ? asset($imagePath) : null;


        if ($imageUrl) {          
            $response = Http::timeout(30)->get('https://zelgavan.by' . $imagePath);
            if ($response->successful()) {
                $content = $response->body();
                $images['houseDecoration'] = 'data:image/jpg;base64,' . base64_encode($content);
            }
        }


        $quartersDataJson = json_encode($quartersData);
        $mapPointsDataJson = json_encode($houseType->mapPoint['coordinates']);

        $fileName = $apartment->title . ' - ' . $houseType->title . ' - ' . date("dmy") . '.pdf';
        $relativeDiskPath = 'booklets/' . $fileName;
        $fullPath = storage_path('app/public/' . $relativeDiskPath);

        if (Storage::disk('public')->exists($relativeDiskPath)) {
            return Storage::disk('public')->response($relativeDiskPath);
        }

        $tabs = $houseType->custom_attributes->tabs;
        
        $pdf = Gotenberg::view('index2024.booklet.booklet', compact('apartment', 'date', 'floor', 'houseType', 'images', 'blocks', 'svg', 'quartersDataJson', 'mapPointsDataJson', 'decorationContent', 'tabs'))
            ->format(Format::A4)
            ->orientation(Orientation::Landscape)
            ->margins(0, 0, 0, 0)
            ->customize(function ($request) {
                $request->attach('skipNetworkIdleEvent', 'false');
                $request->attach('waitForExpression', 'document.querySelectorAll(".leaflet-tile-loaded").length >= 10');
            })
            ->name($apartment->title . ' - ' . $houseType->title . ' - ' . date("dmy") . '.pdf');

        $pdf->save($fullPath);

        return Storage::disk('public')->response($relativeDiskPath);
    }

    public function test(Request $request)
    {
        $date = Carbon::today()->locale('ru')->isoFormat('D MMMM YYYY г.');
        $apartment = Apartment::with('houseType')->where('id', $request->apartment_id)->first();
         
        $floor = $apartment->getFloor();
        $houseType = $apartment->houseType;

        $images = $this->getBase64Images($floor, $apartment, $houseType);
        
        $content = optional($apartment->custom_attributes)->content;
        if(!$content) $content = optional($houseType->custom_attributes)->content;

        $blocks = [];

        if($content){
            $content = preg_replace('/^<p>/i', '', $content);
            $content = preg_replace('/<\/p>$/i', '', $content);
            
            preg_match_all('/(<strong[^>]*>.*?<\/strong>)(.*?)(?=<strong|$)/is', $content . '<strong>', $matches);
            
            
            for ($i = 0; $i < count($matches[0]); $i++) {
                if (!empty($matches[1][$i])) {
                    $blocks[] = [
                        'strong' => $matches[1][$i],
                        'content' => trim($matches[2][$i] ?? '')
                    ];
                }
            }
        }

        $svg = $apartment->svg_content;
        $svg = $this->addStrokeToPath($svg);

        $quarter = $houseType->getQuarter();

        $coordinates = json_decode($quarter->polygon_json, 1);
				
				$quartersData[] = [
					'type' => 'Feature',
					'properties' => [
						'id' => $quarter->id,
						'name' => $quarter->title,
						'caption' => $quarter->type_title
					],
					'geometry' => [
						'type' => 'Polygon',
						'coordinates' => [$coordinates]
					]
				];


        $htmlDecoration = $apartment->apartmentDecorations[0]->content;
        $cleanDecorationHtml = preg_replace('/<img[^>]+>/', '', $htmlDecoration);
        $decorationContent = $this->parseDecorationHtml($cleanDecorationHtml);
 
        preg_match('/<img[^>]+src="([^">]+)"/', $htmlDecoration, $matches);
        $imagePath = $matches[1] ?? null;
        $imageUrl = $imagePath ? asset($imagePath) : null;


        if ($imageUrl) {          
            $response = Http::timeout(30)->get('https://zelgavan.by' . $imagePath);
            if ($response->successful()) {
                $content = $response->body();
                $images['houseDecoration'] = 'data:image/jpg;base64,' . base64_encode($content);
            }
        }


        $quartersDataJson = json_encode($quartersData);
        $mapPointsDataJson = json_encode($houseType->mapPoint['coordinates']);

        $fileName = $apartment->title . ' - ' . $houseType->title . ' - ' . date("dmy") . '.pdf';
        $relativeDiskPath = 'booklets/' . $fileName;
        $fullPath = storage_path('app/public/' . $relativeDiskPath);


        $tabs = $houseType->custom_attributes->tabs;
        
        return view('index2024.booklet.booklet', compact('apartment', 'date', 'floor', 'houseType', 'images', 'blocks', 'svg', 'quartersDataJson', 'mapPointsDataJson', 'decorationContent', 'tabs'));
    }


    function addStrokeToPath($svgPath, $strokeColor = '#4A6244', $strokeWidth = 5, $opacity = 0.4) {
        $updatedSvg = preg_replace(
            '/fill-opacity="[0-9.]+"/',
            'fill-opacity="' . $opacity . '" stroke="' . $strokeColor . '" stroke-width="' . $strokeWidth . '"',
            $svgPath
        );
        
        return $updatedSvg;
    }

    private function getBase64Images($floor, $apartment, $houseType)
    {
        $images = [];

        if ($floor && $floor->compassImage) {
            $imgproxyUrl = $floor->compassImage->getUrl('compass');
            
                $response = Http::timeout(30)->get($imgproxyUrl);
                
                if ($response->successful()) {
                    $content = $response->body();
                    $images['compass'] = 'data:image/png;base64,' . base64_encode($content);
                }
        }
        if ($apartment && $apartment->compareImage) {
            $imgproxyUrl = $apartment->compareImage->getUrl('index');
            
                $response = Http::timeout(30)->get($imgproxyUrl);
                
                if ($response->successful()) {
                    $content = $response->body();
                    $images['apartmentCompareImage'] = 'data:image/png;base64,' . base64_encode($content);
                }
        }

        if ($apartment && $apartment->image) {
            $imgproxyUrl = $apartment->image->getUrl('index');
            
                $response = Http::timeout(30)->get($imgproxyUrl);
                
                if ($response->successful()) {
                    $content = $response->body();
                    $images['apartmentImage'] = 'data:image/png;base64,' . base64_encode($content);
                }
        }

        if ($floor && $floor->image) {
            $imgproxyUrl = $floor->image->getUrl('index');
            
                $response = Http::timeout(30)->get($imgproxyUrl);
                
                if ($response->successful()) {
                    $content = $response->body();
                    $images['floorImage'] = 'data:image/png;base64,' . base64_encode($content);
                }
        }

        if ($houseType && $houseType->sliderTopImages[0]) {
            $imgproxyUrl = $houseType->sliderTopImages[0]->getUrl('slider_top');
            
                $response = Http::timeout(30)->get($imgproxyUrl);
                
                if ($response->successful()) {
                    $content = $response->body();
                    $images['houseMainImage'] = 'data:image/png;base64,' . base64_encode($content);
                }
        }

        if ($houseType && $houseType->sliderTopImages[1]) {
            $imgproxyUrl = $houseType->sliderTopImages[1]->getUrl('slider_top');
            
                $response = Http::timeout(30)->get($imgproxyUrl);
                
                if ($response->successful()) {
                    $content = $response->body();
                    $images['houseMainImage2'] = 'data:image/png;base64,' . base64_encode($content);
                }
        } else {
            $images['houseMainImage2'] = null;
        }

        return $images;

    }


private function parseDecorationHtml($html) {
    $decoration = [
        'content' => '',
        'blocks' => []
    ];
    
    $pattern = '/<p><strong>(.*?)<\/strong><\/p>(<ul>.*?<\/ul>)/s';
    
    preg_match_all($pattern, $html, $matches, PREG_OFFSET_CAPTURE);
    
    if (!empty($matches[0])) {
        $firstBlockStart = $matches[0][0][1];
        $decoration['content'] = trim(substr($html, 0, $firstBlockStart));
        
        foreach ($matches[0] as $key => $match) {
            $blockHtml = $match[0];
            
            preg_match('/<strong>(.*?)<\/strong>/', $blockHtml, $titleMatch);
            $title = $titleMatch[1] ?? '';
            
            preg_match('/<ul>(.*?)<\/ul>/s', $blockHtml, $listMatch);
            $listHtml = $listMatch[1] ?? '';
            
            preg_match_all('/<li>(.*?)<\/li>/s', $listHtml, $liMatches);
            $items = array_map(function($item) {
                $item = html_entity_decode($item, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $item = trim(preg_replace('/\s+/', ' ', $item));
                return $item;
            }, $liMatches[1]);
            
            $itemsText = implode(', ', $items);
            
            $decoration['blocks'][] = [
                'title' => $title,
                'items' => $items,
                'items_text' => $itemsText,
                'html' => '<p><strong>' . $title . '</strong></p><p>' . $itemsText . '</p>'
            ];
        }
    } else {
        $decoration['content'] = $html;
    }
    
    return $decoration;
}
}
