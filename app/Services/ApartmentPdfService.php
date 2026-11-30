<?php


namespace App\Services;

use Carbon\Carbon;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

use SaferMobility\LaravelGotenberg\Enums\Format;
use SaferMobility\LaravelGotenberg\Enums\Orientation;
use SaferMobility\LaravelGotenberg\Facades\Gotenberg;

use App\Models\Apartment;
use App\Models\Quarter;
use App\Models\MapPoint;

use RuntimeException;

class ApartmentPdfService
{

    public function generate(Request $request)
    {
        $date = Carbon::today('Europe/Minsk')->locale('ru')->isoFormat('D MMMM YYYY г.');
        $apartment = Apartment::with('houseType')->where('id', $request->apartment_id)->first();

        if (!$apartment) {
            throw new RuntimeException("Apartment ID {$request->apartment_id} not found.");
        }

        $floor = $apartment->getFloor();
        $houseType = $apartment->houseType;

        if (!$houseType) {
            throw new RuntimeException("Apartment ID {$apartment->id} has no house type.");
        }

        $images = $this->getBase64Images($floor, $apartment, $houseType);

        $fileName = $apartment->title . ' - ' . $houseType->title . '.pdf';
        $fullPath = storage_path('app/public/booklets/' . $fileName);

        $staticFileName = $apartment->title . ' - ' . $houseType->title . ' - '
            . Carbon::today('Europe/Minsk')->format('dmy') . '_static.pdf';
        $staticRelativePath = 'booklets/' . $staticFileName;
        $staticFullPath = storage_path('app/public/' . $staticRelativePath);

        if (!Storage::disk('public')->exists($staticRelativePath)) {
            $this->static_generate($apartment->id);
        }

        if (!Storage::disk('public')->exists($staticRelativePath)) {
            throw new RuntimeException(
                "Static PDF was not generated for apartment ID {$apartment->id}: {$staticRelativePath}"
            );
        }

        $pdf = Gotenberg::view('index2024.booklet.booklet', compact('apartment', 'date', 'floor', 'houseType', 'images'))
            ->format(Format::A4)
            ->orientation(Orientation::Landscape)
            ->margins(0, 0, 0, 0)
            ->customize(function ($request) {
                $request->attach('skipNetworkIdleEvent', 'false');
            })
            ->name($fileName)
            ->save($fullPath);

        return $this->merge(
            $fullPath,
            $staticFullPath,
            $apartment->title . ' - ' . $houseType->title . ' - '
                . Carbon::now('Europe/Minsk')->format('dmy_Hi') . '.pdf'
        );
    }

    public function static_generate($apartment_id)
    {
        $logContext = ['apartment_id' => $apartment_id];

        $date = Carbon::today('Europe/Minsk')->locale('ru')->isoFormat('D MMMM YYYY г.');
        $apartment = Apartment::with('houseType')->where('id', $apartment_id)->first();

        if (!$apartment) {
            throw new RuntimeException("Apartment {$apartment_id} not found");
        }

        $floor = $apartment->getFloor();
        $houseType = $apartment->houseType;

        if (!$houseType) {
            throw new RuntimeException("Apartment {$apartment_id} has no houseType");
        }

        $logContext['title'] = $apartment->title;
        $logContext['house_type'] = $houseType->title;

        \Log::info('[static_generate] START', $logContext);

        //purchaseTerms
        $purchaseTermsShort = optional($apartment->purchaseTerms)
            ->pluck('custom_attributes.preview_content', 'slug')
            ->toArray() ?? [];

        \Log::debug('[static_generate] purchaseTerms ok', [
            'count' => count($purchaseTermsShort),
        ]);

        //images
        $images = $this->getBase64Images($floor, $apartment, $houseType);

        $images = array_merge([
            'compass' => '',
            'apartmentCompareImage' => '',
            'apartmentImage' => '',
            'floorImage' => '',
            'houseMainImage' => '',
            'houseMainImage2' => '',
            'houseDecoration' => '',
        ], $images);

        \Log::debug('[static_generate] images ok', [
            'keys' => array_keys($images),
        ]);

        //content / blocks
        $content = optional($apartment->custom_attributes)->content;
        if (!$content) {
            $content = optional($houseType->custom_attributes)->content;
        }

        $blocks = [];
        if ($content) {
            $content = preg_replace('/^<p>/i', '', $content);
            $content = preg_replace('/<\/p>$/i', '', $content);

            preg_match_all('/(<strong[^>]*>.*?<\/strong>)(.*?)(?=<strong|$)/is', $content . '<strong>', $matches);

            for ($i = 0; $i < count($matches[0]); $i++) {
                if (!empty($matches[1][$i])) {
                    $blocks[] = [
                        'strong' => $matches[1][$i],
                        'content' => trim($matches[2][$i] ?? ''),
                    ];
                }
            }
        }

        \Log::debug('[static_generate] blocks ok', ['count' => count($blocks)]);

        //svg
        $svg = $apartment->svg_content ?? '';
        $svg = $svg ? $this->addStrokeToPath($svg) : '';

        //quarter
        $quarter = $houseType->getQuarter();

        $quartersData = [];
        if ($quarter) {
            $coordinates = json_decode($quarter->polygon_json, 1) ?? [];
            $quartersData[] = [
                'type' => 'Feature',
                'properties' => [
                    'id' => $quarter->id,
                    'name' => $quarter->title ?? '',
                    'caption' => $quarter->type_title ?? '',
                ],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [$coordinates],
                ],
            ];
            \Log::debug('[static_generate] quarter ok', ['quarter_id' => $quarter->id]);
        } else {
            \Log::warning('[static_generate] no quarter', $logContext);
        }

        //decoration
        $htmlDecoration = optional($apartment->apartmentDecorations->first())->content ?? '';
        if (!$htmlDecoration) {
            \Log::warning('[static_generate] no decoration content', $logContext);
        }

        $cleanDecorationHtml = preg_replace('/<img[^>]+>/', '', $htmlDecoration);
        $decorationContent = $this->parseDecorationHtml($cleanDecorationHtml);

        if (!isset($decorationContent['content'])) {
            $decorationContent['content'] = '';
        }
        if (!isset($decorationContent['blocks']) || !is_array($decorationContent['blocks'])) {
            $decorationContent['blocks'] = [];
        }

        preg_match('/<img[^>]+src="([^">]+)"/', $htmlDecoration, $matches);
        $imagePath = $matches[1] ?? null;

        if ($imagePath) {
            $absoluteUrl = str_starts_with($imagePath, 'http')
                ? $imagePath
                : 'https://zelgavan.by' . $imagePath;

            try {
                $response = Http::timeout(30)->get($absoluteUrl);
                if ($response->successful()) {
                    $images['houseDecoration'] = 'data:image/jpg;base64,' . base64_encode($response->body());
                    \Log::debug('[static_generate] houseDecoration ok');
                } else {
                    \Log::warning('[static_generate] houseDecoration HTTP failed', [
                        'url' => $absoluteUrl,
                        'status' => $response->status(),
                    ]);
                }
            } catch (\Throwable $e) {
                \Log::warning('[static_generate] houseDecoration fetch exception', [
                    'url' => $absoluteUrl,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        //map data
        $quartersDataJson = json_encode($quartersData) ?: '[]';
        $mapPointsDataJson = json_encode(optional($houseType->mapPoint)['coordinates'] ?? []) ?: '[]';

        //path
        $fileName = $apartment->title . ' - ' . $houseType->title . ' - '
            . Carbon::today('Europe/Minsk')->format('dmy') . '_static.pdf';
        $relativeDiskPath = 'booklets/' . $fileName;
        $fullPath = storage_path('app/public/' . $relativeDiskPath);

        if (Storage::disk('public')->exists($relativeDiskPath)) {
            \Log::info('[static_generate] already exists, skip', $logContext);
            return Storage::disk('public')->response($relativeDiskPath);
        }

        //tabs
        $tabs = optional($houseType->custom_attributes)->tabs ?? [];
        if ($tabs instanceof \Illuminate\Support\Collection) {
            $tabs = $tabs->values()->toArray();
        } elseif (!is_array($tabs)) {
            $tabs = [];
        }

        $tabs = array_map(function ($tab) {
            return [
                'title' => $tab['title'] ?? '',
                'content' => $tab['content'] ?? '',
            ];
        }, $tabs);

        \Log::debug('[static_generate] tabs ok', ['count' => count($tabs)]);

        //render
        \Log::info('[static_generate] rendering via Gotenberg', $logContext);

        Gotenberg::view('index2024.booklet.static_booklet', compact(
            'apartment',
            'date',
            'floor',
            'houseType',
            'images',
            'blocks',
            'svg',
            'quartersDataJson',
            'mapPointsDataJson',
            'decorationContent',
            'tabs',
            'purchaseTermsShort'
        ))
            ->format(Format::A4)
            ->orientation(Orientation::Landscape)
            ->margins(0, 0, 0, 0)
            ->customize(function ($request) {
                $request->attach('skipNetworkIdleEvent', 'false');
                $request->attach('waitDelay', '1s');
            })
            ->name($fileName)
            ->save($fullPath);

        if (!file_exists($fullPath)) {
            throw new RuntimeException("Gotenberg finished but file not created: {$fullPath}");
        }

        \Log::info('[static_generate] DONE', [
            'apartment_id' => $apartment_id,
            'path' => $fullPath,
            'size' => filesize($fullPath),
        ]);

        return $fullPath;
    }
    /*
    public function test(Request $request){
        $apartment = Apartment::with('houseType')->where('id', $request->apartment_id)->first();

        $purchaseTermsShort = $apartment->purchaseTerms;
        dd([$apartment->houseType], $apartment);
    }*/

    public function test(Request $request)
    {
        $date = Carbon::today()->locale('ru')->isoFormat('D MMMM YYYY г.');
        $apartment = Apartment::with('houseType')
            ->where('id', $request->apartment_id)
            ->whereHas('houseType', function($query) {
                $query->where('is_disabled', false); // или true
            })
            ->first();

        if (!$apartment) {
            return abort(404);
        }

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

        return view('index2024.booklet.static_booklet', compact('apartment', 'date', 'floor', 'houseType', 'images', 'blocks', 'svg', 'quartersDataJson', 'mapPointsDataJson', 'decorationContent', 'tabs'));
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

        $compassUrl = $apartment?->compassImage?->getUrl('compass')
            ?? $floor?->compassImage?->getUrl('compass');

        if ($compassUrl) {
            $response = Http::timeout(30)->get($compassUrl);

            if ($response->successful()) {
                $content = $response->body();
                $trimmed = ltrim($content, "\xEF\xBB\xBF \t\r\n");

                if (str_starts_with($content, "\x89PNG\r\n\x1a\n")) {
                    $mime = 'image/png';
                } elseif (stripos($trimmed, '<svg') !== false || stripos($trimmed, '<?xml') === 0) {
                    $mime = 'image/svg+xml';
                } else {
                    $mime = trim(explode(';', $response->header('Content-Type') ?: 'image/png')[0]);
                }

                $images['compass'] = "data:{$mime};base64," . base64_encode($content);
            }
        }

        if ($apartment && $apartment->compareImage) {
            $imgproxyUrl = $apartment->compareImage->getUrl();

                $response = Http::timeout(30)->get($imgproxyUrl);

                if ($response->successful()) {
                    $content = $response->body();
                    $images['apartmentCompareImage'] = 'data:image/png;base64,' . base64_encode($content);
                }
        }

        if ($apartment && $apartment->image) {
            $imgproxyUrl = $apartment->image->getUrl();

                $response = Http::timeout(30)->get($imgproxyUrl);

                if ($response->successful()) {
                    $content = $response->body();
                    $images['apartmentImage'] = 'data:image/png;base64,' . base64_encode($content);
                }
        }

        if ($floor && $floor->image) {
            $imgproxyUrl = $floor->image->getUrl();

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


    private function parseDecorationHtml($html)
    {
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

    public function merge($firstPdfPath, $staticPdfPath, $fileName)
    {
        if (!file_exists($firstPdfPath)) {
            throw new RuntimeException("First PDF not found: {$firstPdfPath}");
        }

        if (!file_exists($staticPdfPath)) {
            throw new RuntimeException("Static PDF not found: {$staticPdfPath}");
        }

        $response = Http::attach(
            'files', file_get_contents($firstPdfPath), 'first.pdf'
        )->attach(
            'files', file_get_contents($staticPdfPath), 'static.pdf'
        )->post(env('GOTENBERG_HOST') . '/forms/pdfengines/merge');

        if (!$response->successful()) {
            \Log::error('[merge] Gotenberg merge failed', [
                'status' => $response->status(),
                'body' => substr($response->body(), 0, 2000),
                'first' => $firstPdfPath,
                'static' => $staticPdfPath,
            ]);

            throw new RuntimeException(
                "Gotenberg merge failed: HTTP {$response->status()}"
            );
        }

        return response($response->body(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }
}
