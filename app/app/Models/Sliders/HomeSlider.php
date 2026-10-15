<?php

namespace App\Models\Sliders;

use App\FieldTypes\TextType;
use App\Models\Component;
use App\Models\CustomAttributes\CustomAttributesScheme;
use Parental\HasParent;

class HomeSlider extends Component
{
    use HasParent;

    const TYPE = 'home-sliders';

    protected $attributes = [
        'type' => self::TYPE,
    ];

	public function getMorphClass(){
		return 'App\Models\Sliders\HomeSlider';
	}
    
	public function getImage1920Attribute(){
		return $this->image()->where('type', 'main')->first();
	}
	
	public function getImage1366Attribute(){
		return $this->image()->where('type', 'images1366')->first();
	}
	
	public function getImage900Attribute(){
		return $this->image()->where('type', 'images900')->first();
	}
	
	public function getImage360Attribute(){
		return $this->image()->where('type', 'images360')->first();
	}
	
    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('title', new TextType())
            ->add('button_text', new TextType())
            ->add('button_link', new TextType())
            ->add('description', new TextType());
    }

//	public function image360()
//	{
//		return $this->image()->where('type', 'image360');
//	}
//	
//	public function image900()
//	{
//		return $this->image()->where('type', 'image900');
//	}
//	
//	public function image1366()
//	{
//		return $this->image()->where('type', 'image1366');
//	}

    
    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 1990,
                    'height' => 718,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
//                'w320' => [
//                    'width' => 320,
//                    'height' => 240,
//                    'resizing_type' => 'fill',
//                ],
//                'w480' => [
//                    'width' => 480,
//                    'height' => 360,
//                    'resizing_type' => 'fill',
//                ],
//                'w800' => [
//                    'width' => 800,
//                    'height' => 600,
//                    'resizing_type' => 'fill',
//                ],
//                'w1024' => [
//                    'width' => 1024,
//                    'height' => 768,
//                    'resizing_type' => 'fill',
//                ],
//                'w1440' => [
//                    'width' => 1440,
//                    'height' => 1050,
//                    'resizing_type' => 'fill',
//                ],
//                'w1600' => [
//                    'width' => 1600,
//                    'height' => 1200,
//                    'resizing_type' => 'fill',
//                ],
            ],
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('type', function ($builder) {
            $builder->where('type', self::TYPE);
        });
    }
}
