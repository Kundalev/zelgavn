<?php

namespace App\Services;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\SeoTag;

class SeoService
{
    private $onlyUrl = false;

    public function setOnlyUrl($onlyUrl)
    {
        $this->onlyUrl = $onlyUrl;

        return $this;
    }

    public function seoView($data)
    {
        if (!$this->onlyUrl && $seoTagSable = $this->seoTagSableSearch($data)) {
            if (! $seoTagSable->getSeoTitle()) {
                return false;
            }

            return $this->renderSeoView($seoTagSable->getSeoTitle(), $seoTagSable->getSeoKeywords(), $seoTagSable->getSeoDescription());
        }

        if ($seoTag = $this->seoTagSearch()) {
            return $this->renderSeoView($seoTag->title, $seoTag->keywords, $seoTag->description);
        }

        return false;
    }

    public function renderSeoView($title, $keywords, $description)
    {
        return view('index.components.seo', compact('title', 'description', 'keywords'))->render();
    }

    public function seoTagSearch()
    {
        $path = request()->getPathInfo();

        $seoTag = SeoTag::query()->where('url', "$path")->first();

        return $seoTag;
    }

    public function seoTagSableSearch($data)
    {
        foreach ($data as $variable) {
            if ($variable instanceof SeoTagSable) {
                return $variable;
            }
        }
    }
}
