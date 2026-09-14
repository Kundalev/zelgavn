<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\BankOffer;
use App\Models\PurchaseTerm;
use Illuminate\Http\Request;

class PurchaseTermController extends Controller
{
    protected $canOrder = true;

    protected $defaultOrderColumn = 'order';
    protected $defaultOrderDirection = 'asc';

    protected function getModel()
    {
        return PurchaseTerm::class;
    }

    protected function getFormViewData(Request $request, $model)
    {
        return array_merge(
            parent::getFormViewData($request, $model),
            [
                'bankOffers' => BankOffer::query()->pluck('title', 'id')->toArray(),
                'icons' => [
                    '1' => 'Часы',
                    '2' => 'Б',
                    '3' => 'Карты',
                    '4' => 'Домик',
                ],
            ]
        );
    }


    protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);

        $model->bankOffers()->sync($request->input('bankOffers'));
        $model->syncImages($request->input('images', []));

        return $model;
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
            'slug' => 'required',
            'content' => 'required',
        ];
    }
}

