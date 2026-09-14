<?php

namespace App\Models;

use App\FieldTypes\JsonType;
use App\FieldTypes\MenuItemType;
use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use App\Models\AbstractModels\SeoTagSable;

class GenPlanObject extends SeoTagSable implements CustomAttributableInterface
{
    use CustomAttributableTrait;
    use ImageableTrait;

    protected $fillable = [
        'id',
        'title',
        'price',
        'slug',
        'square_value',
        'gen_plan_category_id',
    ];

    public function schemas()
    {
        return $this->morphMany(HousSchema::class, 'componentable');
    }

    public function genPlanCategory()
    {
        return $this->belongsTo(GenPlanCategory::class);
    }

    public function genPlanSchemeType()
    {
        return $this->morphOne(GenPlanSchemeType::class, 'genplanschemeable');
    }

    public function scopeFilter($q, $data = [])
    {
        $genPlanCategories = array_get($data, 'gen_plan_categories');
        $squareFrom = array_get($data, 'square_from');
        $squareTo = array_get($data, 'square_to');

        return $q
            ->when($genPlanCategories, function ($query) use ($genPlanCategories) {
                $query->whereIn('gen_plan_category_id', $genPlanCategories);
            })
            ->when($squareFrom, function ($query) use ($squareFrom) {
                $query->where('square_value', '>=',$squareFrom);
            })
            ->when($squareTo, function ($query) use ($squareTo) {
                $query->where('square_value', '<',$squareTo);
            });
    }

    public function imagesConfig()
    {

        return [
            'main' => [
                'house-info' => [
                    'width' => 240,
                    'height' => 240,
                    'resizing_type' => 'fill',
                ],
                'object' => [
                    'width' => 756,
                    'height' => 408,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'preview' => [
                    'width' => 376,
                    'height' => 519,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'gen-plan-list' => [
                    'width' => 372,
                    'height' => 237,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'big' => [
                    'height' => 900,
                    'quality' => 90,
                ],
            ],
        ];
    }

    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('specifications', new MenuItemType())
            ->add('contents', new JsonType())
            ->add('life_title', new TextType())
            ->add('life_content', new TextType());
    }

    public function getDateUseMonth()
    {
        $day = $this->created_at->day;
        $year = $this->created_at->year;

        return "$day "  . __('dates.month.long_past.' . $this->created_at->month) . " $year";
    }

    public function breadcrumbs()
    {
        $schemas = $this->genPlanSchemeType->genPlanScheme->breadcrumbs();

        return $schemas->push($this);
    }

    public function showlink()
    {
        return route('index.gen-plan.object', ['slug' => optional($this)->slug]);
    }
}
