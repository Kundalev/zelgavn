<?php

namespace App\Http\Controllers\Admin;

use App\Models\Infrastructure;
use App\Models\InfrastructureCategory;
use Illuminate\Http\Request;

class InfrastructureController extends Controller
{
	/*const TYPES = [
		'shop' => 'Магазин',
		'cafe' => 'Кафе, Ресторан, Пекарни',
		'gym' => 'Спорт',
		'health' => 'Красота и здоровье',
		'edu' => 'Образование',
		'kid' => 'Детский сад',
		'game' => 'Детские центры и клубы',
		'list' => 'Услуги',
		'administration' => 'Администрация',
	];*/
	
    protected function getModel()
    {
        return Infrastructure::class;
    }

    protected function getFormViewData(Request $request, $model)
    {
        $data = parent::getFormViewData($request, $model);
        $data['categories'] = InfrastructureCategory::pluck('title', 'id')->toArray();

        $data['days'] = [
            'monday' => 'Понедельник',
            'tuesday' => 'Вторник',
            'wednesday' => 'Среда',
            'thursday' => 'Четверг',
            'friday' => 'Пятница',
            'saturday' => 'Суббота',
            'sunday' => 'Воскресенье'
        ];

        return $data;
    }
    
    /*protected function getFormViewData(Request $request, $model)
    {
        return array_merge(
            parent::getFormViewData($request, $model),
            [
                'types' => self::TYPES
            ]
        );
    }*/
    
    
    
    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
            'slug' => 'required',
        ];
    }
    
    protected function save(Request $request, $model)
    {
        if ($request->has('work_time')) {
            $workTime = $request->input('work_time');
            
            foreach ($workTime as $day => &$data) {
                if ($day === 'no_work_time') continue;
                
                $data['closed'] = isset($data['closed']) && $data['closed'] === "1";
                $data['24h'] = isset($data['24h']) && $data['24h'] === "1";
                
                if ($data['closed']) {
                    unset($data['open']);
                    unset($data['close']);
                    $data['24h'] = false;
                }
                elseif ($data['24h']) {
                    $data['open'] = '00:00';
                    $data['close'] = '23:59';
                    $data['closed'] = false;
                }
                else {
                    $data['closed'] = false;
                    $data['24h'] = false;
                }
            }

            $workTime['no_work_time'] = isset($workTime['no_work_time']) && $workTime['no_work_time'] === "1";
            $request->merge(['work_time' => $workTime]);
        }

        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }
}
