<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Image\ImageableTrait;

class PromoPage extends Model
{
    use ImageableTrait;
    
    public $timestamps = false;
    
    protected $fillable = [
        'title',
        'slug',
        'apartment_2_room',
        'apartment_3_room',
        'apartment_4_room',
        'apartment_townhouse',
        'description_2_room',
        'description_3_room',
        'description_4_room',
        'description_townhouse',
        'is_active',
    ];
    
    protected $casts = [
        'apartment_2_room' => 'integer',
        'apartment_3_room' => 'integer',
        'apartment_4_room' => 'integer',
        'apartment_townhouse' => 'integer',
        'is_active' => 'boolean',
    ];
    
    public function getAdminTitleAttribute()
    {
        return $this->title ?? 'Страница #' . $this->id;
    }
    
    public function imagesConfig()
    {
        return [
            'slider' => [
                'index' => [
                    'width' => 1440,
                    'height' => 584,
                    'quality' => 90,
                    'resizing_type' => 'fill-down',
                ],
                'preview' => [
                    'width' => 376,
                    'height' => 300,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
                'square' => [
                    'width' => 480,
                    'height' => 480,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
                'rectangle' => [
                    'width' => 480,
                    'height' => 360,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
            ],
        ];
    }
    
    public function sliderImages()
    {
        return $this->images()->where('type', 'slider');
    }
}