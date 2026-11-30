<?php
namespace App\Http\Controllers\Admin;

use App\Models\PromoPage;
use App\Rules\SelectablePromoObject;
use App\Services\PromoSelectionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromoPageController extends Controller
{
    protected $canAdd=true;
    protected $canEdit=true;
    protected $canDelete=true;
    protected $paginateIndex=true;
    protected $defaultOrderColumn='id';
    protected $defaultOrderDirection='desc';

    protected function getModel(){return PromoPage::class;}

    public function searchObjects(Request $request)
    {
        $request->validate(['q'=>'nullable|string|max:160']);
        return response()->json((new PromoSelectionService())->search((string)$request->input('q','')));
    }

    protected function getFormViewData(Request $request,$model)
    {
        $service=new PromoSelectionService();
        return array_merge(parent::getFormViewData($request,$model),[
            'selectionSlots'=>$model->selection_slots,
            'selectedLabels'=>$service->selectedLabels($model),
            'selectionOptions'=>$service->options(),
        ]);
    }

    protected function getStoreValidationRules(Request $request,$model)
    {
        return [
            'title'=>'nullable|string|max:255',
            'hero_title'=>'required|string|max:1000',
            'hero_subtitle'=>'required|string|max:3000',
            'slug'=>['required','string','max:255',Rule::unique('promo_pages')->ignore($model->id??null)],
            'selections'=>'required|array|size:4',
            'selections.*'=>['bail','nullable','string','max:40','distinct',new SelectablePromoObject()],
            'slot_descriptions'=>'nullable|array|max:4',
            'slot_descriptions.*'=>'nullable|string',
            'is_active'=>'boolean',
        ];
    }

    protected function save(Request $request,$model)
    {
        $data=$request->only(['title','slug','hero_title','hero_subtitle']);
        $data['is_active']=$request->boolean('is_active');
        $data['selection_items']=(new PromoSelectionService())->pack(
            (array)$request->input('selections',[]),(array)$request->input('slot_descriptions',[])
        );
        $model->fill($data)->save();
        $model->syncImages($request->input('images',[]));
        return $model;
    }
}