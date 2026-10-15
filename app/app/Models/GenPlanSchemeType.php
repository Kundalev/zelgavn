<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GenPlanSchemeType extends Model
{
    protected $fillable = [
        'id',
        'coordinates',
        'gen_plan_scheme_id',
    ];

    
//	public function getTable(){
////		if(!empty($_COOKIE['dev'])){
////			return 'gen_plan_scheme_types_old';
////		}
////		
////		return 'gen_plan_scheme_types';
//		if(\Auth::check()){
//			return 'gen_plan_scheme_types';
//		}
//		
//		return 'gen_plan_scheme_types_old';
//	}
    
    public function genPlanScheme()
    {
        return $this->belongsTo(GenPlanScheme::class);
    }

    public function genplanschemeable()
    {
        return $this->morphTo();
    }

    public function coordinatesCircle()
    {
        $coordinates = $this->coordinates;

        if (! $coordinates) {
            return [];
        }

        $coordinates = explode(",", $coordinates);

        $coordinatesLine = 'x';
        $coordinatesCounter = 0;
        $coordinatesCircle = [];
        
		//if 1 point
//		if(count($coordinates) == 2){
//			$coordinates[] = $coordinates[0]+10;
//			$coordinates[] = $coordinates[1]+10;
//			$coordinates[] = $coordinates[0];
//			$coordinates[] = $coordinates[1]+10;
//			$coordinates[] = $coordinates[0]+10;
//			$coordinates[] = $coordinates[1];
//		}
		
        foreach ($coordinates as $coordinate) {
            if ($coordinatesLine == 'x') {
                $coordinatesCircle[$coordinatesCounter]['x'] = $coordinate;

                $coordinatesLine = 'y';
            } elseif ($coordinatesLine == 'y') {
                $coordinatesCircle[$coordinatesCounter]['y'] = $coordinate;

                $coordinatesLine = 'x';

                $coordinatesCounter++;
            }
        }

        return $coordinatesCircle;
    }

    public function typeName()
    {
        switch ($this->genplanschemeable_type) {
            case GenPlanObject::class:
                return __('labels.object');
            case GenPlanScheme::class:
                return __('labels.scheme');
            case GenPlanLink::class:
                return __('labels.link');
			case HousType::class:
                return __('labels.house_type');
            case Infrastructure::class:
                return 'Инфр.';
            default:
                return '';
        }
    }

    public function showlink()
    {
	
        return $this->genplanschemeable->showlink();
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 1440,
                    'height' => 740,
                ],
            ],
        ];
    }
}
