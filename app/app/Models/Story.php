<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;

class Story extends SeoTagSable
{
    use ImageableTrait;

    protected $table = 'stories';
    
    protected $fillable = [
        'id',
        'content',
        'slug',
		'is_disabled',
//        'short_content',
        'title',
        'subtitle',
        'house_type_id'
    ];
	
	public function getHrefAttribute()
	{
		if(!$this->slug) return false;
		return route('index.stories.show', $this->slug);
	}

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', 'main');
    }

    public function previews()
    {
        return $this->images()->where('type', 'preview');
    }

    public function preview()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', 'preview');
    }
    
	public function sliderImages()
    {
        return $this->images()->where('type', 'slider');
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'hero' => [
                    'width' => 1440,
                    'quality' => 100,
                    'height' => 584,
                    'resizing_type' => 'fill-down',
                    'gravity' => 'sm',
                ],
                'preview' => [
                    'width' => 270,
                    'quality' => 100,
                    'height' => 270,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'card' => [
                    'width' => 380,
                    'quality' => 100,
                    'height' => 520,
                    'resizing_type' => 'crop',
                ],
            ],
            'slider' => [
                'slider_369_223' => [
                    'width' => 369,
                    'height' => 223,
                    'quality' => 100,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'slider_369_330' => [
                    'width' => 369,
                    'height' => 330,
                    'quality' => 100,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }
    
	public function getRealtyType(){
		$houseType = $this->houseType;
		if(!$houseType) return false;
		return $houseType->getRealityType();
	}
    
    public function houseType()
    {
        return $this->belongsTo(HousType::class);
    }

}
