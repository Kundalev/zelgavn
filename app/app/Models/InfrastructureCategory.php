<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;

class InfrastructureCategory extends SeoTagSable
{
    use ImageableTrait;

    protected $table = 'infrastructure_categories';
    
    protected $fillable = ['id', 'title', 'hex', 'order'];

	public function imagesConfig()
    {
        return [
            'main' => [
				'point' => [
                    'width' => 22,
                    'height' => 22,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }
    
	public function mainImages()
	{
		return $this->images()->where('type', 'main');
	}
	
	public function mainImage()
	{
		return $this->morphOne(Image::class, 'imageable')->where('type', 'main');
	}


	public function infrastructureItems(){
		return $this->hasMany(InfrastructureItem::class, 'category_id');
	}

    public function infrastructure(){
        return $this->hasMany(Infrastructure::class, 'infrastructure_category_id');
    }
}
