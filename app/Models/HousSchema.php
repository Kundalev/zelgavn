<?php

namespace App\Models;

use App\FieldTypes\MenuItemType;
use App\FieldTypes\MenuImageSvgType;
use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributesScheme;
use Parental\HasParent;

class HousSchema extends Component
{
    use HasParent;

    const TYPE = 'hous-schema';

    protected $attributes = [
        'type' => self::TYPE,
    ];

    public function sliderImages()
    {
        return $this->images()->where('type', 'svg');
    }
    public function mainSvgImage()
    {
        return $this->images()->where('type', 'main');
    }

    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('svg_content_apartment', new MenuImageSvgType())
            ->add('square_items', new MenuItemType())
            ->add('full_square_name', new TextType())
            ->add('full_square_value', new TextType())
            ->add('title', new TextType())
            ->add('svg_content', new TextType());
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 754,
                    'quality' => 90,
                ],
                'object-schema' => [
                    'width' => 754,
                    'height' => 370,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'big' => [
                    'height' => 900,
                    'quality' => 90,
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
