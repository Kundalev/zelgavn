<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use Carbon\Carbon;

class WindowView extends SeoTagSable
{
    protected $guarded = ['id'];

    public function apartments()
    {
        return $this->hasMany(Apartment::class);
    }

    public function getDisplayNameAttribute()
    {
        return $this->title;
    }
}
