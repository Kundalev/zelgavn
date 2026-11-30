<?php

namespace App\Models;

use App\FieldTypes\JsonType;
use App\FieldTypes\MenuItemType;
use App\FieldTypes\TextType;
use App\FieldTypes\BooleanType;
use App\Models\AbstractModels\SeoTagSable;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use App\Models\Image\Image;
use App\Models\Feature;
use App\Models\RealtyType;
use App\Models\Files\OneFile;

class HousType extends SeoTagSable implements CustomAttributableInterface
{
    use CustomAttributableTrait {
        saveCustomAttributes as protected saveCustomAttributesRaw;
    }
    use ImageableTrait;
    use OneFile;

    protected $fillable = [
        'id',
        'title',
        'slug',
        'square_value',
        'parking_id',
        'is_disabled',
        'hide_for_users',
        'ecrm_api_id',
        'order',
    ];

    protected $casts = [
        'hide_for_users' => 'boolean',
    ];

    public function scopeActive($query)
    {
        $query->where('is_disabled', false);
    }

    public function getHouseNumberAttribute()
    {
        $matches = [];
        preg_match('/ \s*([\d]+(?:\.\d+)?)/', $this->title, $matches);
        return empty($matches[1]) ? '' : $matches[1];
    }

    public function getHouseTypeTitleAttribute()
    {
        return trim(str_replace($this->houseNumber, '', $this->title));
    }

    public function realityTypes()
    {
        return $this->belongsToMany(RealtyType::class, 'hous_type_realty_type', 'hous_type_id', 'realty_type_id');
    }

    public function getRealityType()
    {
        return $this->realityTypes()->first();
    }

    public function getRealityTypeId()
    {
        $realityType = $this->getRealityType();
        if ($realityType) return $realityType->id;
        return 0;
    }

    public function getRealityTypeTitle()
    {
        $realityType = $this->getRealityType();
        if ($realityType) return $realityType->title;
        return false;
    }

    public function getHrefAttribute()
    {
        if (!$this->slug) return '#';
        return route('index.house.type.show', ['slug' => $this->slug]);
    }

    public function getQuarterTitleAttribute()
    {
        $quarter = $this->getQuarter();
        if (!$quarter) return false;
        return $quarter->shortTitle;
    }

    public function schemas()
    {
        return $this->morphMany(HousSchema::class, 'componentable');
    }

    public function sliderImages()
    {
        return $this->images()->where('type', 'main');
    }

    public function plans3d()
    {
        return $this->images()->where('type', 'plan3d');
    }

    public function houseFacades()
    {
        return $this->belongsToMany(GenPlanScheme::class)->withPivot('coordinates');
    }

    public function mainImage()
    {
        return $this->image()->where('type', 'main');
    }

    public function svgImage()
    {
        return $this->image()->where('type', 'svg');
    }

    public function hintImage()
    {
        return $this->image()->where('type', 'hint');
    }

    public function sliderTopImages()
    {
        return $this->images()->where('type', 'slider_top');
    }

    public function lifeImage()
    {
        return $this->image()->where('type', 'life');
    }

    public function lifeImages()
    {
        return $this->images()->where('type', 'life');
    }

    public function screenGenplanImage()
    {
        return $this->image()->where('type', 'screen_genplan');
    }

    public function screenGenplanImages()
    {
        return $this->images()->where('type', 'screen_genplan');
    }

    public function mapBalloon()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'map_balloon');
    }

    public function mapBalloons()
    {
        return $this->images()->where('type', 'map_balloon');
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'height' => 420,
                    'quality' => 90,
                ],
                'preview' => [
                    'width' => 376,
                    'height' => 519,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'preview_menu' => [
                    'width' => 390,
                    'height' => 280,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'card' => [
                    'width' => 227,
                    'height' => 184,
                    'quality' => 100,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'genplan-list' => [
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
                'label' => [
                    'width' => 24,
                    'height' => 24,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'point' => [
                    'width' => 56,
                    'height' => 56,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'balloon' => [
                    'width' => 180,
                    'height' => 288,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
            'map_balloon' => [
                'balloon' => [
                    'width' => 180,
                    'height' => 288,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
            'life' => [
                'size480_480' => [
                    'width' => 480,
                    'height' => 480,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'size480_360' => [
                    'width' => 480,
                    'height' => 360,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
            'plan3d' => [
                'index' => [
                    'width' => 600,
                    'quality' => 90,
                ],
                'big' => [
                    'width' => 1910,
                    'quality' => 90,
                ],
            ],
            'svg' => [
                'index' => [],
            ],
            'hint' => [
                'index' => [],
            ],
            'slider_top' => [
                'index' => [
                    'width' => 1440,
                    'height' => 584,
                    'quality' => 90,
                    'resizing_type' => 'fill-down',
                ],
                'label' => [
                    'width' => 24,
                    'height' => 24,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
            'screen_genplan' => [
                'preview' => [
                    'width' => 158,
                    'height' => 120,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'full' => [
                    'width' => 1200,
                    'height' => 800,
                    'quality' => 90,
                ],
            ],
        ];
    }

    /**
     * Keeps the texts «Дата сдачи дома» / «Срок сдачи» and their quarter + year in step on every save
     * (admin form and any other writer), see App\Services\HouseDeliveryDate::sync().
     */
    public function saveCustomAttributes($data)
    {
        $data = \App\Services\HouseDeliveryDate::sync((array) $data, $this->custom_attributes->toArray());
        return $this->saveCustomAttributesRaw($data);
    }

    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('svg_content', new TextType())
            ->add('life_title', new TextType())
            ->add('life_content', new TextType())
            ->add('plan3d_title', new TextType())
            ->add('tur_3d', new TextType())
            ->add('square_value', new TextType())
            ->add('object_number', new TextType())
            ->add('title_tur_3d', new TextType())
            ->add('building_type', new TextType())
            ->add('additionally', new TextType())
            ->add('promo', new TextType())
            ->add('finish_date_str', new TextType())
            ->add('complete_term_str', new TextType())
            // quarter (1-4) + year of the two dates above, kept in step with them by saveCustomAttributes()
            ->add('finish_quarter', new TextType())
            ->add('finish_year', new TextType())
            ->add('complete_quarter', new TextType())
            ->add('complete_year', new TextType())
            ->add('video_btn_title', new TextType())
            ->add('video_btn_link', new TextType())
            ->add('content_first', new TextType())
            ->add('content_label', new TextType())
            ->add('content_title', new TextType())
            ->add('content_without_columns', new BooleanType())
            ->add('content', new TextType())
            ->add('content_last', new TextType())
            ->add('content_short', new TextType())
            ->add('stats', new JsonType())
            ->add('latitude', new TextType())
            ->add('longitude', new TextType())
            ->add('map_zoom', new TextType())
            ->add('parking_content', new TextType())
            ->add('tabs', new JsonType());
    }

    public function isTour()
    {
        foreach ($this->realityTypes as $realityType) {
            if (in_array($this->id, $realityType->custom_attributes->hous_types_tour->toArray())) {
                return true;
            }
        }
        return false;
    }

    public function getDateUseMonth()
    {
        $day = $this->created_at->day;
        $year = $this->created_at->year;
        return "$day " . __('dates.month.long_past.' . $this->created_at->month) . " $year";
    }

    public function floors()
    {
        return $this->hasMany(Floor::class);
    }

    public function apartments()
    {
        return $this->hasManyThrough(
            Apartment::class,
            Floor::class,
            'hous_type_id',
            'floor_id',
            'id',
            'id'
        )->where('is_disabled', 0);
    }

    public function getApartmentsCtAttribute()
    {
        if (!$this->floors) return 0;
        $floors = $this->floors()->withCount('apartmentsSelling')->get();
        $ct = 0;
        foreach ($floors as $floor) {
            $ct += $floor->apartments_selling_count;
        }
        return $ct;
    }

    public function getApartmentsMinPriceMAttribute()
    {
        if (!$this->floors) return 0;
        $floors = $this->floors;
        $_min = $min = 9999999;
        foreach ($floors as $floor) {
            $m = $floor->apartmentsSellingMinPriceM;
            if ($m > 0 && $m < $min) $min = $m;
        }
        if ($min == $_min) return 0;
        return $min;
    }

    public function housTypes()
    {
        return $this->belongsTo(RealtyType::class);
    }

    public function parking()
    {
        return $this->belongsTo(Parking::class);
    }

    public function features()
    {
        return $this->belongsToMany(Feature::class)->where('is_disabled', 0)->orderBy('id');
    }

    public function featuresSliderItems()
    {
        $features = $this->features()->get();
        $left = $right = array();
        $ct = 0;
        foreach ($features as $key => $it) {
            if ($it->important && $ct < 2) {
                $ct++;
                $left[] = $it;
            } else {
                $right[] = $it;
            }
        }
        if (!$left && !$right) return false;
        $obj = new \stdClass();
        $obj->left = $left;
        $obj->right = $right;
        return $obj;
    }

    public function genPlanSchemeType()
    {
        return $this->morphOne(GenPlanSchemeType::class, 'genplanschemeable');
    }

    public function showlink()
    {
        return route('index.house.type.show', ['slug' => $this->slug]);
    }

    public function quarters()
    {
        return $this->belongsToMany(Quarter::class);
    }

    public function getQuarter()
    {
        return $this->quarters()->first();
    }

    public function mapPoint()
    {
        return $this->morphOne(MapPoint::class, 'objectable');
    }

    public function getMapLinkAttribute()
    {
        if (!$this->mapPoint) {
            return '#';
        }
        return "map?lat={$this->mapPoint->coordinates->lat}&lng={$this->mapPoint->coordinates->lng}&zoom=7";
    }

    public function getMapLngAttribute()
    {
        if (!$this->mapPoint) {
            return '#';
        }
        return $this->mapPoint->coordinates->lng;
    }

    public function getMapLatAttribute()
    {
        if (!$this->mapPoint) {
            return '#';
        }
        return $this->mapPoint->coordinates->lat;
    }

    public function getAutocompleteData($q)
    {
        $items = $this->where('title', 'LIKE', '%' . $q . '%')
            ->orWhere('slug', 'LIKE', '%' . $q . '%')
            ->limit(10)
            ->get();

        return $items->map(function ($item) {
            return [
                'key' => $item->id,
                'label' => $item->title,
                'slug' => $item->slug,
                'href' => route('admin.hous-types.edit', $item->id),
            ];
        });
    }
}
