<?php

namespace App\Services;

use App\Models\GenPlanCategory;
use App\Models\GenPlanObject;
use App\Models\GenPlanScheme;
use App\Models\HousType;
use App\Models\Infrastructure;
use App\Models\User\Role;

class SelectService
{
    public static function roles()
    {
        return Role::query()
            ->pluck('name', 'id')
            ->transform(function ($name) {
                return trans('sections.users.users.roles.'. $name);
            })
            ->toArray();
    }

    public function infrastructures()
    {
        $projects = Infrastructure::query()->pluck('title', 'id')->toArray();

        return $this->toSelection($projects);
    }
    
    public function housTypes()
    {
        $projects = HousType::query()->pluck('title', 'id')->toArray();

        return $this->toSelection($projects);
    }

    public function genPlanObjects()
    {
        $projects = GenPlanObject::query()->pluck('title', 'id')->toArray();

        return $this->toSelection($projects);
    }

    public function genPlanSchemes($exceptedIDS)
    {
        $genPlanSchemes = GenPlanScheme::query()->whereNotIn('id', $exceptedIDS)->pluck('title', 'id')->toArray();

        return $this->toSelection($genPlanSchemes);
    }

    public function genPlanSchemeTypes()
    {
        return $this->toSelection(GenPlanScheme::TYPES);
    }

    public function genPlanCategories()
    {
        $genPlanSchemes = GenPlanCategory::query()->pluck('title', 'id')->toArray();

        return $this->toSelection($genPlanSchemes);
    }

    protected function toSelection($data)
    {
        return collect($data)->prepend('-Не выбран-', '');
    }
}
