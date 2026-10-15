<?php

namespace App\Models;

use App\Models\Image\ImageableTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;

class PhotoGallery extends Model implements CustomAttributableInterface
{
	use CustomAttributableTrait;
    use ImageableTrait;

	protected $casts = [
		'date' => 'datetime'
	];

    protected $fillable = [
        'date',
    ];

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 376,
                    'height' => 260,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'large' => [
                    'width' => 1500,
                    'quality' => 90,
                ],
            ],
        ];
    }

    public function setDateAttribute($value)
    {
        $this->attributes['date'] = Carbon::parse($value)->startOfMonth();
    }
    
    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('content', new TextType());
    }
}
