<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;

class Quarter extends SeoTagSable implements CustomAttributableInterface
{
    use CustomAttributableTrait;
    use ImageableTrait;

    protected $guarded = ['id'];
    
    public function getShortTitleAttribute(){
        if (preg_match('/"(.*?)"/', $this->title, $matches)) return $matches[1];
        return $this->title;
    }
    
    public function scopeActive($query){
        $query->where('is_disabled', false);
    }
    
    public function houseTypes()
    {
        return $this->belongsToMany(HousType::class);
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'desc');
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function imagesConfig()
    {
        return [
            'desc' => [
                'index' => [
                    'width' => 1200,
                    'height' => 800,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'preview' => [
                    'width' => 400,
                    'height' => 300,
                    'quality' => 85,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'admin' => [
                    'width' => 200,
                    'height' => 150,
                    'quality' => 80,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }
}