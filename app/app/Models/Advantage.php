<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;

class Advantage extends SeoTagSable
{
    use ImageableTrait;

    protected $table = 'advantages';
    
    protected $fillable = [
        'id',
        'content',
        'slug',
		'is_disabled',
        'short_content',
        'title',
//        'subtitle',
    ];

	public function getHrefAttribute(){
		if(!$this->slug) return false;
		return route('index.advantages.show', $this->slug);
	}
	
	public function scopeActive($query){
		$query->where('is_disabled', false);
	}

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', 'main');
    }

    public function imagesSmall()
    {
        return $this->images()->where('type', 'small');
    }

    public function imageSmall()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', 'small');
    }
    
	public function cardImage()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', 'card');
    }

    public function cardImages()
    {
        return $this->images()->where('type', 'card');
    }
    

    public function imagesConfig()
    {
        return [
            'main' => [
                'small' => [
                    'width' => 64,
					'height' => 64,
					'quality' => 100,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
//                'card' => [
//                    'width' => 472,
//					'height' => 600,
//					'quality' => 100,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
//                ],
//                'card' => [
//                    'width' => 472,
//					'height' => 600,
//					'quality' => 100,
//                    'resizing_type' => 'crop',
//                ],
            ],
            'card' => [
            	'card' => [
                    'width' => 472,
					'height' => 600,
					'quality' => 100,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
			]
 
        ];
    }

}
