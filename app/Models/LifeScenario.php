<?php

namespace App\Models;

use App\Models\Image\ImageableTrait;
use App\Models\Files\OneFile;
use Illuminate\Database\Eloquent\Model;

class LifeScenario extends Model
{
    use ImageableTrait;
    use OneFile;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'realty_type_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function realtyType()
    {
        return $this->belongsTo(RealtyType::class);
    }

    public function mainImage()
    {
        return $this->image()->where('type', 'main');
    }

    public function mainImages()
    {
        return $this->images()->where('type', 'main');
    }

    public function iconImage()
    {
        return $this->image()->where('type', 'icon');
    }

    public function iconImages()
    {
        return $this->images()->where('type', 'icon');
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'preview' => [
                    'width' => 200,
                    'height' => 150,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
            'icon' => [
                'index' => [
                    'width' => 64,
                    'height' => 64,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }
}