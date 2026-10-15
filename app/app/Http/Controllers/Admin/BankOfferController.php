<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\BankOffer;
use App\Services\CustomAttributesService;
use App\Services\PageComponents;
use Illuminate\Http\Request;

class BankOfferController extends Controller
{
    protected function getModel()
    {
        return BankOffer::class;
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
        ];
    }

    protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }

    public function datailsOrderPage($id)
    {
        $component = BankOffer::query()->findOrFail($id);

        $sectionPath = $this->getSectionPath();
        $keyItems = 'details';
        $orderRoute = route('admin.bank-offers.datails-order', $component->id);

        return view("admin.page-components.menu-items-order", compact('component', 'sectionPath', 'keyItems', 'orderRoute'));
    }

    public function datailsOrder($id, Request $request, PageComponents $componentService, CustomAttributesService $attributesService)
    {
        $component = BankOffer::query()->findOrFail($id);

        $attributesService->orderMenuItems($request->input('data', []), $component, 'details');

        return array_merge([
            'result' => 'success',
        ]);
    }
}

