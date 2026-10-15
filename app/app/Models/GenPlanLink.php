<?php

namespace App\Models;

use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributesScheme;
use Parental\HasParent;

class GenPlanLink extends Component
{
    use HasParent;

    const TYPE = self::class;

    protected $attributes = [
        'type' => self::TYPE,
    ];

	public function getMorphClass(){
		return 'App\Models\GenPlanLink';
	}
	
    public function genPlanSchemeType()
    {
        return $this->morphOne(GenPlanSchemeType::class, 'genplanschemeable');
    }

    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('title', new TextType())
            ->add('href', new TextType());
    }

    public function showlink()
    {
        return $this->custom_attributes->href;
    }

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('type', function ($builder) {
            $builder->where('type', self::TYPE);
        });
    }
}
