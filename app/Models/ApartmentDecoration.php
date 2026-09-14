<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use Carbon\Carbon;

class ApartmentDecoration extends SeoTagSable
{
    protected $guarded = ['id'];

    public function apartments()
    {
        return $this->belongsToMany(Apartment::class, 'apartment_apartment_decoration');
    }

    public function parent()
    {
        return $this->belongsTo(ApartmentDecoration::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ApartmentDecoration::class, 'parent_id');
    }

    public function getDisplayNameAttribute()
    {
        return $this->parent ? $this->parent->title : $this->title;
    }
}
