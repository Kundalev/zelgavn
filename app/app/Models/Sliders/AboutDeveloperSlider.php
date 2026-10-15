<?php

namespace App\Models\Sliders;

use App\FieldTypes\TextType;
use App\Models\Component;
use App\Models\CustomAttributes\CustomAttributesScheme;
use Parental\HasParent;

class AboutDeveloperSlider extends Component
{
    use HasParent;

    const TYPE = 'about-developer-slider';

    protected $attributes = [
        'type' => self::TYPE,
    ];

	public function getMorphClass(){
		return 'App\Models\Sliders\AboutDeveloperSlider';
	}
	
    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('title', new TextType())
            ->add('address', new TextType())
            ->add('status', new TextType())
            ->add('site_url', new TextType());
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 520,
                    'height' => 640,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
                'wide' => [
                    'width' => 1152,
                    'height' => 640,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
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
