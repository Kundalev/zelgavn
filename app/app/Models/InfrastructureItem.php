<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;

class InfrastructureItem extends SeoTagSable
{
    use ImageableTrait;

    protected $table = 'infrastructure_items';
    
    protected $guarded = [
        'id',
    ];
    
	public function sliderImages()
	{
		return $this->images()->where('type', 'slider');
	}

	public function category(){
		return $this->belongsTo(InfrastructureCategory::class, 'category_id');
	}
	
	public function imagesConfig()
	{
		return [
			'slider' => [
				'slider' => [
					'width' => 368,
					'height' => 404,
					'quality' => 100,
					'resizing_type' => 'fill',
				],
			]
		];
	}
}
