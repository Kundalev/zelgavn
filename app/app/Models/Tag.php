<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;

class Tag extends SeoTagSable
{
    use ImageableTrait;

//    protected $table = 'advantages';
    
    protected $guarded = [
        'id',
    ];

}
