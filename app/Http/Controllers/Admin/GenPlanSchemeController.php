<?php

namespace App\Http\Controllers\Admin;

use App\Models\GenPlanLink;
use App\Models\GenPlanObject;
use App\Models\GenPlanScheme;
use App\Models\HousType;
use App\Models\Infrastructure;
use App\Models\Link;
use App\Services\SelectService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GenPlanSchemeController extends Controller
{
    protected function getModel()
    {
        return GenPlanScheme::class;
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
            'genPlanSchemes.*.genPlanScheme' => 'int|exists:gen_plan_schemes,id',
            'genPlanSchemes.*.genPlanObject' => 'int|exists:gen_plan_objects,id',
            'genPlanSchemes.*.genPlanHousType' => 'int|exists:hous_types,id',
            'genPlanSchemes.*.genPlanInfrastructure' => 'int|exists:infrastructures,id',
        ];
    }

    protected function getFormViewData(Request $request, $model)
    {
        $selectService = resolve(SelectService::class);

        return array_merge(
            parent::getFormViewData($request, $model),
            [
            	
                'infrastructures' => $selectService->infrastructures(),
                'housTypes' => $selectService->housTypes(),
                'genPlanObjects' => $selectService->genPlanObjects(),
                'genPlanSchemes' => $selectService->genPlanSchemes($model->getExceptedIDS()),
                'genPlanSchemeTypes' => $selectService->genPlanSchemeTypes(),
            ]
        );
    }

    protected function save(Request $request, $model)
    {
        \DB::beginTransaction();

        $model = parent::save($request, $model);

        $model->genPlanRelationSchemeTypes()->delete();

        foreach($request->input('genPlanRelations', []) as $genPlanRelation) {
            if ($id = array_get($genPlanRelation, 'genPlanScheme')) {
                GenPlanScheme::query()->find($id)->genPlanSchemeType()->create([
                    'gen_plan_scheme_id' => $model->id,
                    'coordinates' => array_get($genPlanRelation, 'coordinates'),
                ]);
            } else if($id = array_get($genPlanRelation, 'genPlanObject')) {
                GenPlanObject::query()->find($id)->genPlanSchemeType()->create([
                    'gen_plan_scheme_id' => $model->id,
                    'coordinates' => array_get($genPlanRelation, 'coordinates'),
                ]);
            } else if($genPlanLinkData = array_get($genPlanRelation, 'genPlanLink')) {
                $genPlanLink = GenPlanLink::query()->create();

                $genPlanLink->saveCustomAttributes(array_get($genPlanLinkData, 'custom_attributes', []));

                $genPlanLink->genPlanSchemeType()->create([
                    'gen_plan_scheme_id' => $model->id,
                    'coordinates' => array_get($genPlanRelation, 'coordinates'),
                ]);
            } else if($id = array_get($genPlanRelation, 'genPlanHousType')) {
            	HousType::query()->find($id)->genPlanSchemeType()->create([
                    'gen_plan_scheme_id' => $model->id,
                    'coordinates' => array_get($genPlanRelation, 'coordinates'),
                ]);
            } else if($id = array_get($genPlanRelation, 'genPlanInfrastructure')) {
            	Infrastructure::query()->find($id)->genPlanSchemeType()->create([
                    'gen_plan_scheme_id' => $model->id,
                    'coordinates' => array_get($genPlanRelation, 'coordinates'),
                ]);
            }
        }

        $model->syncImages($request->input('imagemap', []));

        GenPlanLink::query()->doesntHave('genPlanSchemeType')->delete();

        \DB::commit();

        return $model;
    }

    protected function prepareQueryForIndex($query, Request $request)
    {
        return $query->doesntHave('genPlanSchemeType')->with('genPlanRelationSchemeTypes');
    }
}

