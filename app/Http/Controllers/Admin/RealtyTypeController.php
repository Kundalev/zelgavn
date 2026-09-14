<?php

namespace App\Http\Controllers\Admin;

use App\Models\HousType;
use App\Models\RealtyType;
use App\Models\PurchaseTerm;
use App\Models\LifeScenario;
use Illuminate\Http\Request;

class RealtyTypeController extends Controller
{
    protected $canAdd = true;
    protected $canDelete = false;
    protected $canOrder = true;

    protected function getModel()
    {
        return RealtyType::class;
    }

    protected function getFormViewData(Request $request, $model)
    {
        $housTypes = HousType::query()->pluck('title', 'id')->toArray();
        $purchaseTerms = PurchaseTerm::query()->pluck('title', 'id')->toArray();
        
        $lifeScenarios = collect();
        if ($model && $model->id) {
            $lifeScenarios = LifeScenario::where('realty_type_id', $model->id)
                ->orderBy('sort_order')
                ->get();
        }

        return array_merge(
            parent::getFormViewData($request, $model),
            [
                'housTypes' => $housTypes,
                'purchaseTerms' => $purchaseTerms,
                'lifeScenarios' => $lifeScenarios,
            ]
        );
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

        $model->housTypes()->sync($request->input('housTypes'));
        $model->syncImages($request->input('images', []));
        
        if ($request->file('file')) {
            $model->setFileAttribute($request->file('file'));
        }

        $model->purchaseTerms()->sync($request->input('purchaseTerms'));
        
        if ($request->has('life_scenarios')) {
            $this->saveLifeScenarios($request, $model->id);
        }
                    
        return $model;
    }
    
    protected function saveLifeScenarios(Request $request, $realtyTypeId)
    {
        $scenarios = $request->input('life_scenarios', []);
        $currentIds = LifeScenario::where('realty_type_id', $realtyTypeId)->pluck('id')->toArray();
        $newIds = [];
        
        foreach ($scenarios as $index => $scenarioData) {
            if (isset($scenarioData['id']) && $scenarioData['id']) {
                $scenario = LifeScenario::find($scenarioData['id']);
                if ($scenario) {
                    $scenario->update([
                        'title' => $scenarioData['title'],
                        'description' => $scenarioData['description'] ?? null,
                        'sort_order' => $index,
                        'is_active' => isset($scenarioData['is_active']) ? (bool)$scenarioData['is_active'] : true,
                    ]);
                    $newIds[] = $scenario->id;
                }
            } else {
                $scenario = LifeScenario::create([
                    'realty_type_id' => $realtyTypeId,
                    'title' => $scenarioData['title'],
                    'description' => $scenarioData['description'] ?? null,
                    'sort_order' => $index,
                    'is_active' => isset($scenarioData['is_active']) ? (bool)$scenarioData['is_active'] : true,
                ]);
                $newIds[] = $scenario->id;
            }
            
            if ($request->has('life_scenarios_images') && isset($request->input('life_scenarios_images')[$index])) {
                $scenario->syncImages($request->input('life_scenarios_images')[$index]);
            }
            
            if ($request->has('life_scenarios_icon') && isset($request->input('life_scenarios_icon')[$index])) {
                $scenario->syncImages($request->input('life_scenarios_icon')[$index]);
            }
        }
        
        $toDelete = array_diff($currentIds, $newIds);
        if (!empty($toDelete)) {
            LifeScenario::whereIn('id', $toDelete)->delete();
        }
    }


    public function addScenario(Request $request, $id)
    {
        $model = RealtyType::findOrFail($id);
        
        $scenario = new LifeScenario([
            'title' => 'Новый сценарий',
            'description' => '',
            'is_active' => true,
            'sort_order' => LifeScenario::where('realty_type_id', $model->id)->count(),
        ]);
        
        $model->lifeScenarios()->save($scenario);
        
        $tabSlug = str_slug('Сценарии жизни');
        
        return redirect()->route('admin.realty-types.edit', ['realtyType' => $model->id, 'tab' => $tabSlug])
            ->with('success', 'Сценарий добавлен');
    }

    public function deleteScenario(Request $request, $id, $scenarioId)
    {
        $scenario = LifeScenario::where('realty_type_id', $id)->findOrFail($scenarioId);
        $scenario->delete();
        
        $tabSlug = str_slug('Сценарии жизни');
        
        return redirect()->route('admin.realty-types.edit', ['realtyType' => $id, 'tab' => $tabSlug])
            ->with('success', 'Сценарий удален');
    }
}