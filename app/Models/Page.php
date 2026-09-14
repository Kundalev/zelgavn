<?php

namespace App\Models;

use App\FieldTypes\TextType;
use App\Models\Image\ImageableTrait;
use App\Models\Traits\MetaTrait;
use App\FieldTypes\TranslatableType;
use App\Models\Traits\RouteSluggable;
use App\Services\PageComponents;
use Illuminate\Database\Eloquent\Model;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\AbstractModels\SeoTagSable;

//class Page extends Model implements CustomAttributableInterface
class Page extends SeoTagSable implements CustomAttributableInterface
{
    use RouteSluggable;
    use CustomAttributableTrait;
    use MetaTrait;
    use ImageableTrait;

    protected $fillable = [
        'slug',
        'order',
        'is_disabled',
        'meta_title',
        'meta_description',
    ];

    protected $imagesConfig = [];

    protected $customAttributesScheme;

    public function __construct(array $attributes = [])
    {
        $this->customAttributesScheme = (new CustomAttributesScheme())
            ->add('title', new TextType())
            ->add('content', new TextType())
            ->add('content_two', new TextType())
            ->add('content_composite', new TextType());

        $this->imagesConfig = [
            'main' => [
                'index' => [
//                    'height' => 420,
                    'quality' => 90,
                ],
                'image_left' => [
                    'width' => 270,
                    'quality' => 100,
                    'height' => 270,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'slider' => [
                    'width' => 520,
                    'quality' => 100,
                    'height' => 556,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
            'slider' => [ // /infrastructure
                'slider' => [
                    'width' => 520,
                    'quality' => 100,
                    'height' => 556,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];

        parent::__construct($attributes);
    }

	public function getTitleAttribute(){
		return $this->custom_attributes->title;
	}
	
	public function getHrefAttribute()
	{	
		if(!$this->slug) return false;
		return route('index.pages.show', $this->slug);
	}
	
	public function mainImage()
    {
        return $this->image()->where('type', 'main');
    }
    
	public function sliderImages()
    {
        return $this->images()->where('type', 'slider');
    }
    
	public function routeImages()
	{
		return $this->images()->where('type', 'route');
	}
	
	public function getRouteImage(){
		return $this->routeImages()->first();
	}
    
    public function getCustomAttributesScheme()
    {
        return $this->customAttributesScheme;
    }

    public function setCustomAttributesScheme(CustomAttributesScheme $scheme)
    {
        $this->customAttributesScheme = $scheme;

        return $this;
    }

    public function getGeneratedMetaTitleAttribute()
    {
        return $this->meta_title ? $this->meta_title : $this->custom_attributes->title->__toString();
    }

    public function scopeNotComponents($q)
    {
        return $q->whereNotIn('slug', PageComponents::COMPONENT_SLUGS);
    }

    public function imagesConfig()
    {
        return $this->imagesConfig;
    }

    public function setImagesConfig($config)
    {
        $this->imagesConfig = $config;

        return $this;
    }
}
