<?php

namespace App\Http\Controllers\Admin;

use App\Models\Finishing;
use App\Models\ApartmentDecoration;
use App\Models\Image\Image;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinishingController extends Controller
{
    protected function getModel()
    {
        return Finishing::class;
    }

//    protected function getStoreValidationRules(Request $request, $model)
//    {
//        return [
//            'title' => 'required',
//            'content' => 'required',
//            'slug' => Rule::unique('stories')->ignoreModel($model),
//        ];
//    }
//
//	protected function getFormViewData(Request $request, $model)
//    {
//		$houseTypes = HousType::orderBy('title', 'ASC')->get();
//
//		$list = [0 => '---'] + $houseTypes->keyBy('id')->pluck('title', 'id')->toArray();
//
//        return array_merge(
//            parent::getFormViewData($request, $model),
//            [
//                'houseTypesList' => $list,
//            ]
//        );
//    }
//
//

	protected function getFormViewData(Request $request, $model)
    {
        $data = parent::getFormViewData($request, $model);

        $data['apartmentDecorations'] = ApartmentDecoration::orderBy('title')->whereNull('parent_id')->get();

        return $data;
    }

    protected function save(Request $request, $model)
    {
		request()->validate([
			'points.*.left' => ['required', 'numeric'],
			'points.*.top' => ['required', 'numeric'],
			'points.*.text' => ['required','string'],
		],[],
			[
				'points.*.left' => 'Не указана точка для строки №:first-index',
				'points.*.top' => 'Не указана точка для строки №:first-index',
				'points.*.text' => 'Не указан текст для строки №:first-index',
			]
		);

		$finishingImages = [];
		$finishingImages['finishingBlock']['present'] = 1;
		$finishingImages['finishingBlock']['main_index'] = 0;
		$finishingImages['finishingBlock']['values'] = [];

		if($request->input('fb')){
			foreach ($request->input('fb') as $blockIndex => $rows) {
				foreach ($rows as $rowIndex => $row) {
					if(!empty($row['finishingBlock']['values'])){
						$rowValues = $row['finishingBlock']['values'];
						foreach ($rowValues as $key1 => $it1) {
							$rowValues[$key1]['mark'] = $blockIndex.'_'.$rowIndex;
						}
						$finishingImages['finishingBlock']['values'] = array_merge($finishingImages['finishingBlock']['values'], $rowValues);
					}
				}
			}
		}
		$model->syncImages($request->input('fb') ? $finishingImages : []);

		$customAttributes = $request->input('custom_attributes', []);
		if (!$request->has('finishing_blocks_present') && $model->exists) {
			$customAttributes['finishing_blocks'] = $model->custom_attributes->finishing_blocks->toArray();
		}

		if($request->input('custom_attributes.finishing_blocks')){
			foreach ($request->input('custom_attributes.finishing_blocks') as $blockIndex => $block) {
				if($block['rows']){
					foreach ($block['rows'] as $rowIndex => $row) {
						$image = Image::where('type', 'finishingBlock')->where('imageable_id', $model->id)->where('mark', $blockIndex.'_'.$rowIndex)->first();
						$customAttributes['finishing_blocks'][$blockIndex]['rows'][$rowIndex]['image_id'] = $image ? $image->id : null;
					}
				}
			}
		}

		$request->merge(['custom_attributes' => $customAttributes]);

		$model = parent::save($request, $model);

        if ($request->input('delete_video') == 1) {
            if ($model->file) {
                $model->file->delete();
            }
        }

        if ($request->hasFile('file')) {
            if ($model->file) {
                $model->file->delete();
            }
            $model->setFileAttribute($request->file('file'));
        }

		$model->syncImages($request->input('images', []));

		return $model;
    }
}
