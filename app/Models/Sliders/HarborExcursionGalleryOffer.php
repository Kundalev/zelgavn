<?php

namespace App\Models\Sliders;

use App\FieldTypes\TextType;
use App\Models\Component;
use App\Models\CustomAttributes\CustomAttributesScheme;
use Parental\HasParent;

class HarborExcursionGalleryOffer extends Component
{
    use HasParent;

    const TYPE = 'harbor-excursion-gallery-offer';

    protected $attributes = [
        'type' => self::TYPE,
    ];

    public function getMorphClass()
    {
        return 'App\Models\Sliders\HarborExcursionGalleryOffer';
    }
    
    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('description', new TextType());
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 48,
                    'height' => 48,
                    'quality' => 100,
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