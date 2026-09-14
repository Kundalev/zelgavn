<?php

namespace App\Models;

use App\FieldTypes\MenuItemType;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use Illuminate\Database\Eloquent\Model;

class Credit extends Model implements CustomAttributableInterface
{
    use ImageableTrait;
    use CustomAttributableTrait;

    protected $fillable = [
        'id',
		'title',
		'bank_id',
		'min_duration',
		'max_duration',
		'min_deposit',
		'max_deposit',
		'deposit',
		'duration',
		'p1_duration',
		'p1_percent',
		'p2_duration',
		'p2_percent',
		'description',
		'delay',
		'is_annuity',
		'is_differentiated',
		'order',
    ];

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 145,
                    'height' => 27,
                ],
            ],
        ];
    }
    
	public function banks(){
		$arr = [];
		$arr[0] = '---';
		
		$banks = Bank::select('id','title')->get();
		if($banks->isNotEmpty()){
			foreach ($banks as $key => $bank) {
				$arr[$bank->id] = $bank->title;
			}
		}
		
    	return $arr;
	}
	
	public function bank()
	{
		return $this->belongsTo(Bank::class);
	}
}
