<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use Carbon\Carbon;

class ApartmentExtra extends SeoTagSable
{
	use CustomAttributableTrait;
	use ImageableTrait;


    protected $guarded = ['id'];
    
//	public function getHrefAttribute()
//	{	
//		if(!$this->slug) return false;
//		return route('index.apartment-types.show', $this->slug);
//	}

	public function scopeActive($query){
		$query->where('is_disabled', false);
	}
    
	public function mainImages()
    {
        return $this->images()->where('type', 'main');
    }

    public function mainImage()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'main');
    }
    
	public function imagesConfig()
    {
        return [
            'main' => [
				'card' => [
                    'width' => 564,
                    'height' => 640,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }
    
//	public function apartments(){
//    	return $this->belongsToMany(Apartment::class, 'apartment_apartment_decoration');
//    }
}
