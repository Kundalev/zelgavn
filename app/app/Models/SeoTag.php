<?php

namespace App\Models;

use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class SeoTag extends Model
{
    use ImageableTrait;

    protected $fillable = [
        'id',
        'title',
        'keywords',
        'description',
        'url',
    ];
}
