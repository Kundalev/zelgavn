<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\InfrastructureController;
use App\Http\Requests\GenplanFilterRequest;
use App\Models\GenPlanCategory;
use App\Models\GenPlanObject;
use App\Models\GenPlanScheme;
use App\Models\HousType;
use App\Models\RealtyType;

class GenPlanController extends Controller
{
    public function list(GenplanFilterRequest $request)
    {
        $genPlanObjects = GenPlanObject::query()->filter($request->input('filter'))->get();
        $genPlanCategories = GenPlanCategory::all();

        if ($request->ajax()) {
            return $this->view('index.gen-plan.components.list-houses', compact('genPlanObjects', 'genPlanCategories'));
        }

        return $this->view('index.gen-plan.list', compact('genPlanObjects', 'genPlanCategories'));
    }

    public function object($slug)
    {
        $genPlanObject = GenPlanObject::query()->where('slug', $slug)->firstOrFail();

        return $this->view('index.gen-plan.object', compact('genPlanObject'));
    }

    public function facade($slug)
    {
		$schema = GenPlanScheme::query()->where('slug', $slug)->firstOrFail();
	
		$isHasObjects = GenPlanObject::query()->whereHas('genPlanSchemeType', function ($q) use ($schema) {
			$q->where('gen_plan_scheme_id', $schema->id);
		})->exists();
	
		if ($schema->type == GenPlanScheme::TYPE_FLOOR) {
			$view = 'index.gen-plan.facade.facade-floor';
		} else {
			$view = 'index.gen-plan.facade.facade';
		}
    
        $HousTypeIds = HousType::query()->whereHas('genPlanSchemeType', function ($q) use ($schema) {
			$q->where('gen_plan_scheme_id', $schema->id);
		})->get()->pluck('id')->toArray();
			
		$realtyTypes = RealtyType::whereHas('housTypesAll',function($q) use ($HousTypeIds){
			$q->whereIn('hous_type_id', $HousTypeIds);
		})->get();
		
		$usedInfrastructureTypes = [];
		foreach ($schema->genPlanRelationSchemeTypes as $schemeType) {
			if($schemeType->genplanschemeable_type == 'App\Models\Infrastructure'){
				$type = optional($schemeType->genplanschemeable->custom_attributes)->type;
				if($type && !in_array($type, $usedInfrastructureTypes)) $usedInfrastructureTypes[] = $type;
			}
		}
		$infrastructureTypes = InfrastructureController::TYPES;
		foreach ($infrastructureTypes as $key => $it) {
			if(!in_array($key, $usedInfrastructureTypes)) unset($infrastructureTypes[$key]);
		}
		
        return $this->view($view, compact('schema', 'isHasObjects', 'realtyTypes','infrastructureTypes'));
    }

    public function tile($slug)
    {
        $schema = GenPlanScheme::query()->where('slug', $slug)->firstOrFail();

        $genPlanObjects = GenPlanObject::query()->whereIn('id', $schema->objectsIDS())->get();

        return $this->view('index.gen-plan.tile', compact('schema', 'genPlanObjects'));
    }
}
