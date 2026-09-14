<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\FieldTypes\TextType;
use App\FieldTypes\JsonType;
use Carbon\Carbon;

class ApartmentType extends SeoTagSable implements CustomAttributableInterface
{
	use CustomAttributableTrait;
	use ImageableTrait;

	protected $fillable = [
		'id',
		'content',
		'slug',
		'is_disabled',
        'is_show_block',
		'short_content',
		'title',
		'short_title',
		'apartment_type_id',
	];

	public function getCustomAttributesScheme()
	{
		return (new CustomAttributesScheme())
			->add('advantages_title', new TextType())
			->add('advantages', new JsonType())
			->add('house_title', new TextType())
			->add('house_link', new TextType());
    }

	public function getHrefAttribute()
	{	
		if(!$this->slug) return false;
		return route('index.apartment-types.show', $this->slug);
	}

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
    
    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
    
	public function galleryImage()
    {
        return $this->image()->where('type', 'gallery');
    }

    public function galleryImages()
    {
        return $this->images()->where('type', 'gallery');
    }
    
    public function previewImage()
    {
        return $this->image()->where('type', 'preview');
    }

    public function previewImages()
    {
        return $this->images()->where('type', 'preview');
    }

    public function iconImage()
    {
        return $this->image()->where('type', 'icons');
    }

    public function iconImages()
    {
        return $this->images()->where('type', 'icons');
    }
    
    //для последнего блока на странице
	public function houseImage()
    {
        return $this->image()->where('type', 'house');
    }

    public function houseImages()
    {
        return $this->images()->where('type', 'house');
    }
    
    public function imagesConfig()
    {
        return [
            'preview' => [
				'preview' => [
                    'width' => 520,
                    'height' => 640,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
			'gallery' => [
				'size480_480' => [
                    'width' => 480,
                    'height' => 480,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'size480_360' => [
                    'width' => 480,
                    'height' => 360,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }

	public function apartments(){
		return $this->belongsToMany(Apartment::class, 'apartment_apartment_type');
	}
	
	public function purchaseTerms()
	{
		return $this->belongsToMany(PurchaseTerm::class);
	}
    
}
