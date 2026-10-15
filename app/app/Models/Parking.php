<?php

namespace App\Models;

use App\FieldTypes\JsonType;
use App\FieldTypes\MenuItemType;
use App\FieldTypes\TextType;
use App\Models\AbstractModels\SeoTagSable;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use App\Models\Feature;
use App\Models\RealtyType;

class Parking extends SeoTagSable implements CustomAttributableInterface
{
	use CustomAttributableTrait;
	use ImageableTrait;
	
	protected $fillable = [
		'id',
		'title',
		'slug',
		'is_disabled',
		'ecrm_api_id',
    ];
    
	public function getHrefAttribute(){
		if(!$this->slug) return '#';
		return route('index.parkings.show', ['slug' => $this->slug]);
	}
	
    public function getCarplacesForSellCtAttribute(){
    	if(!$this->parkingLevels) return 0;
    	
		$levels = $this->parkingLevels()->withCount('carplacesSelling')->get();
		$ct = 0;
		foreach ($levels as $level) {
			$ct+= $level->carplaces_selling_count;
		}
		
		return $ct;
	}
	
    public function sliderImages()
	{
		return $this->images()->where('type', 'main');
	}

    public function plans3d()
    {
        return $this->images()->where('type', 'plan3d');
    }

    public function houseFacades()
    {
        return $this->belongsToMany(GenPlanScheme::class)->withPivot('coordinates');
    }

    public function mainImage()
    {
        return $this->image()->where('type', 'main');
    }

    public function svgImage()
    {
        return $this->image()->where('type', 'svg');
    }
    public function hintImage()
    {
        return $this->image()->where('type', 'hint');
    }

    public function sliderTopImages()
    {
        return $this->images()->where('type', 'slider_top');
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'height' => 420,
                    'quality' => 90,
                ],
                'preview' => [
                    'width' => 376,
                    'height' => 519,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'preview_menu' => [
                    'width' => 390,
                    'height' => 280,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'genplan-list' => [
                    'width' => 372,
                    'height' => 237,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'big' => [
                    'height' => 900,
                    'quality' => 90,
                ],
            ],
			'plan3d' => [
                'index' => [
                    'width' => 600,
                    'quality' => 90,
                ],
                'big' => [
                    'width' => 1910,
                    'quality' => 90,
                ],
            ],
            'svg' => [
                'index' => [

                ],
            ],
            'hint' => [
                'index' => [

                ],
            ],
            'slider_top' => [
                'index' => [
                    'width' => 870,
                    'height' => 420,
                    'quality' => 90,
                ],
            ],
        ];
    }
    
     public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
//            ->add('specifications', new MenuItemType())
            ->add('contents', new JsonType())
            ->add('svg_content', new TextType())
//            ->add('life_title', new TextType())
//            ->add('life_content', new TextType())
//            ->add('plan3d_title', new TextType())
//            ->add('tur_3d', new TextType())
//            ->add('square_value', new TextType())
//            ->add('title_tur_3d', new TextType())
            ->add('building_type', new TextType())
//            ->add('features', new TextType())
            ->add('promo', new TextType());
    }
    
	public function parkingLevels()
    {
        return $this->hasMany(ParkingLevel::class);
    }
}

