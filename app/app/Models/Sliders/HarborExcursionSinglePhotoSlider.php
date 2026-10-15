<?php

namespace App\Models\Sliders;

use App\FieldTypes\TextType;
use App\Models\Component;
use App\Models\CustomAttributes\CustomAttributesScheme;
use Parental\HasParent;

class HarborExcursionSinglePhotoSlider extends Component
{
    use HasParent;

    const TYPE = 'harbor-excursion-single-photo-slider';

    protected $attributes = [
        'type' => self::TYPE,
    ];

    public function getMorphClass()
    {
        return 'App\Models\Sliders\HarborExcursionSinglePhotoSlider';
    }
    
    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('title', new TextType());
    }

    public function imagesConfig()
    {
        return [
            'photo' => [
                'index' => [
                    'width' => 800,
                    'height' => 600,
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