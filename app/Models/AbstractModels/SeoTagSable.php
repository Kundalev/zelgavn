<?php

namespace App\Models\AbstractModels;

use App\Models\SeoTag;
use Illuminate\Database\Eloquent\Model;

abstract class SeoTagSable extends Model
{
    public function seoTag()
    {
        return $this->morphOne(SeoTag::class, 'seotagsable');
    }

    public function saveSeoTag($data)
    {
        \DB::beginTransaction();

        $this->seoTag()->delete();

        $this->seoTag()->create($data);

        \DB::commit();

        return $this;
    }

    public function getSeoTitle()
    {
        return optional($this->seoTag)->title;
    }

    public function getSeoKeywords()
    {
        return optional($this->seoTag)->keywords;
    }

    public function getSeoDescription()
    {
        return optional($this->seoTag)->description;
    }
}
