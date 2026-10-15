<?php

namespace App\Models;

use App\Models\Image\ImageableTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;

class PhotoReport extends Model implements CustomAttributableInterface
{
	use CustomAttributableTrait;
    use ImageableTrait;

	protected $casts = [
		'date' => 'datetime'
	];
	
    protected $fillable = [
        'date',
    ];
    


    public function imagesConfig()
    {
        return [
            'main' => [
//                'index' => [
//                    'width' => 376,
//                    'height' => 260,
//                    'quality' => 90,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
//                ],
                'large' => [
                    'width' => 1440,
                    'height' => 680,
                    'resizing_type' => 'fill',
                    'quality' => 90,
                ],
            ],
        ];
    }
    
    public function getHrefAttribute(){
    	if(!$this->date) return false;
    	return route('index.construction.progress.show', ['date' => $this->date->format('m-Y')]);
    }

    public function setDateAttribute($value)
    {
        $this->attributes['date'] = Carbon::parse($value)->startOfMonth();
    }
    
    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('content', new TextType());
    }
}
