<?php

namespace App\Models;

use App\Models\Image\ImageableTrait;
use App\FieldTypes\TranslatableType;
use Illuminate\Database\Eloquent\Model;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributableInterface;

class Component extends Model implements CustomAttributableInterface
{
    use CustomAttributableTrait;
    use ImageableTrait;

    protected $fillable = [
        'type',
        'order',
        'is_disabled',
    ];

    public function getCustomAttributesScheme()
    {
        $this->customAttributesScheme = (new CustomAttributesScheme())
            ->add('title', new TranslatableType())
            ->add('content', new TranslatableType());
    }

    public function componentable()
    {
        return $this->morphTo();
    }

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('orderByOrder', function ($builder) {
            $builder->oldest('order');
        });
    }
}
