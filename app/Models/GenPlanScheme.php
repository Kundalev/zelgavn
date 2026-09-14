<?php

namespace App\Models;

use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\Image\ImageableTrait;
use Illuminate\Database\Eloquent\Model;

class GenPlanScheme extends Model implements CustomAttributableInterface
{
    use ImageableTrait;
    use CustomAttributableTrait;

    const TYPE_OVERALL_PLAN = 'type_overall_plan';
    const TYPE_HOUSE = 'type_house';
    const TYPE_FLOOR = 'type_floor';

    const TYPES = [
        self::TYPE_OVERALL_PLAN => 'Общий план',
        self::TYPE_HOUSE => 'Дом',
        self::TYPE_FLOOR => 'Этаж',
    ];

    protected $fillable = [
        'id',
        'type',
        'title',
        'slug',
    ];

    public function genPlanRelationSchemeTypes()
    {
        return $this->hasMany(GenPlanSchemeType::class)->latest();
    }

    public function genPlanRelationSchemeTypesObjects()
    {
        return $this->genPlanRelationSchemeTypes()->where('genplanschemeable_type', GenPlanObject::class);
    }

    public function genPlanRelationSchemeTypesSchemes()
    {
        return $this->genPlanRelationSchemeTypes()->where('genplanschemeable_type', GenPlanScheme::class);
    }

    public function genPlanSchemeType()
    {
        return $this->morphOne(GenPlanSchemeType::class, 'genplanschemeable');
    }

    public function getSchemeChildsAttribute()
    {
        return $this->genPlanRelationSchemeTypes()
            ->where('genplanschemeable_type', self::class)
            ->with(['genplanschemeable'])
            ->get();
    }

    public function coordinatesCircles()
    {
        $coordinatesCircles = [];

        foreach($this->genPlanRelationSchemeTypes as $genPlanSchemeType) {
            $coordinatesCircles[] = $genPlanSchemeType->coordinatesCircle();
        }

        return $coordinatesCircles;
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
                'index' => [
                    'width' => 1440,
                    'height' => 740,
                ],
            ],
        ];
    }

    public function getExceptedIDS()
    {
        if (! $this->id) {
            return [];
        }

        $parents[] = $this;

        if (! $this->genPlanSchemeType) {
            return [$this->id];
        }

        return collect($this->recursiveParent($parents, $this))->pluck('id');
    }

    private function recursiveParent($parents, $model)
    {
        if ($parent = optional($model->genPlanSchemeType)->genPlanScheme) {
            $parents[] = $parent;

            $parents = $this->recursiveParent($parents, $model->genPlanSchemeType->genPlanScheme);
        }

        return $parents;
    }

    public function objectsIDS()
    {
        $ids = $this->genPlanRelationSchemeTypesObjects()->pluck('genplanschemeable_id')->toArray();

        return $this->recursiveChildIDS($ids, $this);
    }

    private function recursiveChildIDS($ids, $model)
    {
        foreach ($model->genPlanRelationSchemeTypesSchemes as $schemeType) {
            $ids = array_merge($ids, $schemeType->genplanschemeable->genPlanRelationSchemeTypesObjects()->pluck('genplanschemeable_id')->toArray());
            $ids = array_merge($ids, $this->recursiveChildIDS($ids, $schemeType->genplanschemeable));
        }

        return array_unique($ids);
    }

    public function breadcrumbs()
    {
        return collect($this->recursiveParent([$this], $this))->reverse();
    }

    public function showlink()
    {
        return route('index.gen-plan.facade', ['slug' => optional($this)->slug]);
    }
}
