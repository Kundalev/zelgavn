<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CustomAttributesService;
use Illuminate\Http\Request;
use App\Services\PageComponents;
use App\Models\AbstractModels\SeoTagSable;

class PageComponentController extends Controller
{
    public function edit($slug, PageComponents $componentService)
    {
        $component = $componentService->getComponents($slug);

        if (! $component) {
            abort(404);
        }

        $sectionPath = 'sections.page-components.' . $slug;

        return view("admin.page-components.$slug.form", compact('component', 'sectionPath'));
    }

    public function store($slug, Request $request, PageComponents $componentService)
    {
        $component = $componentService->getComponents($slug);

        if (! $component) {
            abort(404);
        }

        if ($request->input('images')) {
            $component->syncImages($request->input('images'));
        }

        $component->saveCustomAttributes($request->input('custom_attributes', []));
        
		if ($component instanceof SeoTagSable && $request->input('seoTag')) {
            $component->saveSeoTag($request->input('seoTag', []));
        }

        return array_merge([
            'result' => 'success',
        ]);
    }

    public function orderMenuItemsPage($slug, PageComponents $componentService)
    {
        $component = $componentService->getComponents($slug);

        if (! $component) {
            abort(404);
        }

        $sectionPath = 'sections.page-components.' . $slug;
        $keyItems = 'menu_items';
        $orderRoute = route('admin.page-components.order-menu-items', $component->slug);

        return view("admin.page-components.menu-items-order", compact('component', 'sectionPath', 'keyItems', 'orderRoute'));
    }

    public function orderMenuItems($slug, Request $request, PageComponents $componentService, CustomAttributesService $attributesService)
    {
        $component = $componentService->getComponents($slug);

        if (! $component) {
            abort(404);
        }

        $attributesService->orderMenuItems($request->input('data', []), $component);

        return array_merge([
            'result' => 'success',
        ]);
    }
}
