<?php

namespace App\Models\Sliders;

use App\FieldTypes\TextType;
use App\FieldTypes\HtmlType;
use App\Models\Component;
use App\Models\CustomAttributes\CustomAttributesScheme;
use Parental\HasParent;

class HarborExcursionGallerySlider extends Component
{
    use HasParent;

    const TYPE = 'harbor-excursion-gallery-slider';

    protected $attributes = [
        'type' => self::TYPE,
    ];

    public function getMorphClass()
    {
        return 'App\Models\Sliders\HarborExcursionGallerySlider';
    }
    
    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('title', new TextType())
            ->add('description', new TextType());
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 486,
                    'height' => 248,
                    'quality' => 100,
                    'resizing_type' => 'fill',
                ],
            ],
            'icon' => [
                'index' => [
                    'width' => 48,
                    'height' => 48,
                    'quality' => 100,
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