<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Image\ImageableTrait;

class PremiumAdvantages extends Model
{
    use ImageableTrait;
    
    public $timestamps = false;
    
    protected $fillable = [
        'title',
        'description'
    ];
    
    public function getAdminTitleAttribute()
    {
        return $this->title ?? 'Страница #' . $this->id;
    }
    
    public function imagesConfig()
    {
        return [
            'main' => [
                'preview' => [
                    'width' => 564,
                    'height' => 749,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
            ],
        ];
    }
}