<?php

namespace App\Models;

use App\FieldTypes\MenuItemType;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use App\Models\Image\Image;
use Illuminate\Database\Eloquent\Model;


class Bank extends Model implements CustomAttributableInterface
{
    use ImageableTrait;
    use CustomAttributableTrait;

    protected $fillable = [
        'id',
        'title',
    ];

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
    
    public function getMainImage()
    {
        return $this->images()->where('type', 'main')->first();
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 37,
                    'height' => 35,
                ],
            ],
        ];
    }
}
