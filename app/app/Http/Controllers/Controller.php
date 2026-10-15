<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function view($view = null, $data = [], $mergeData = [], $onlyUrl = false)
    {
        $seoService = resolve(SeoService::class);

        $data['seo_view'] = $seoService->setOnlyUrl($onlyUrl)->seoView($data);

        return view($view, $data, $mergeData);
    }
}
