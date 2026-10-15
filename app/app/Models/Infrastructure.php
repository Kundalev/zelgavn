<?php

namespace App\Models;

use App\FieldTypes\TextType;
use App\Models\AbstractModels\SeoTagSable;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use App\Models\Image\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Infrastructure extends Model implements CustomAttributableInterface
{
    use CustomAttributableTrait;
    use ImageableTrait;

    protected $fillable = [
        'id',
        'title',
        'slug',
        'year',
        'address',
        'work_time',
        'infrastructure_group_id',
        'infrastructure_category_id',
        'status'
    ];

    protected $casts = [
        'work_time' => 'array',
    ];

    public function getStatusText()
    {

        $status = [
            0 => 'Закрыто',
            1 => 'Открыто',
            2 => 'Проектируется',
            3 => 'Строится',
            4 => 'Скоро открытие'
        ];

        return $status[$this->status] ?? 'unknown';
    }

	public function imagesConfig()
    {
        return [
            'main' => [
				'point' => [
                    'width' => 56,
                    'height' => 56,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }
    
	public function mainImages()
	{
		return $this->images()->where('type', 'main');
	}
	
	public function mainImage()
	{
		return $this->morphOne(Image::class, 'imageable')->where('type', 'main');
	}
    
     public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('type', new TextType());
    }
    
    public function genPlanSchemeType()
    {
        return $this->morphOne(GenPlanSchemeType::class, 'genplanschemeable');
    }
    
    public function showlink()
    {
    	return '#';
    }
    
	public function mapPoint()
    {
        return $this->morphOne(MapPoint::class, 'objectable');
    }

    public function infrastructureCategory(): BelongsTo
    {
        return $this->belongsTo(InfrastructureCategory::class, 'infrastructure_category_id');
    }

    public function infrastructureGroup(): BelongsTo
    {
        return $this->belongsTo(InfrastructureGroup::class, 'infrastructure_group_id');
    }

    
    public function getGroupMapHtml()
    {
        $allInfrastructures = $this->getAllInfrastructuresInGroup();
        $count = $allInfrastructures->count();
        
        return <<<HTML
            <div class="b-infrastructure-group" 
                 data-infrastructure-id="{$this->id}" 
                 data-group-count="{$count}">
                <div class="b-infrastructure-group__count">{$count}</div>
                <div class="b-infrastructure-group__icon">🏢</div>
            </div>
        HTML;
    }
}