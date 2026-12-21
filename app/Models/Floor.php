<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;
use App\Models\Apartment;
use App\Models\HousType;

class Floor extends SeoTagSable
{
    use ImageableTrait;

    protected $fillable = [
        'id',
        'title',
        'slug',
		'hous_type_id',
        'full_square_name',
        'full_square_value',
        'svg_content',
        'floor_number',
        'entrance_number',
		'azimut',
    ];


    public function imagesConfig()
    {
        return [
            'main' => [
                'plan' => [
                	'width' => 320,
					'quality' => 90,
				],
				'p_index' => [
                	'width' => 562,
                    'quality' => 90,
				],
//                'index' => [

//                    'width' => 1305,
//                    'quality' => 90,
//                    'height' => 480,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
//                ],
            ],
			
            'compass' => [
				'compass' => [
					'width' => 98,
					'height' => 98,
					'quality' => 100,
                ],
            ]
        ];
    }

	public function getHrefAttribute(){
		if(!$this->slug) return '#';
		$houseType = $this->houseType;
		if(!$houseType) return '#';

		return route('index.house.type.floor.show', ['type_slug' => $houseType->slug, 'floor_slug' => $this->slug]);
	}

	public function getApartmentsCtAttribute(){
		if(!$this->apartmentsAll) return 0;
		return $this->apartmentsAll()->count();
	}

	public function getApartmentsMinPriceMAttribute(){
		if($this->hous_type_id == 26) return 0; //Таунхаус 3.12.1 от 1110$ за кв.м

		if(!$this->apartmentsAll) return 0;
		return $this->apartmentsAll()
            ->where('price_m','>',0)
            ->where('is_disabled', 0)
            ->withVisiblePrice()
            ->where('status', '!=', 4)
            ->min('apartments.price_m');
	}

	public function getApartmentsSellingMinPriceMAttribute(){
		if($this->hous_type_id == 26) return 0; //Таунхаус 3.12.1 от 1110$ за кв.м

		if(!$this->apartmentsSelling) return 0;
		return $this->apartmentsSelling()->withVisiblePrice()->where('price_m','>',0)->min('apartments.price_m');
	}

	public function getImageAttribute(){
		return $this->images()->where('type', 'main')->first();
	}

	public function compassImage()
	{
		return $this->image()->where('type', 'compass');
	}

	public function compassImages()
	{
		return $this->images()->where('type', 'compass');
	}

	public function apartmentsAll()
	{
		return $this->hasMany(Apartment::class);
	}

	public function apartments()
	{
		return $this->hasMany(Apartment::class)->where('is_disabled', 0);
	}

	public function apartmentsSelling()
	{
		return $this->hasMany(Apartment::class)->where('is_disabled', 0)->where('status', '!=', '2')->where('status', '!=', '4');
	}

	public function getApartmentsTooltipStr(){
		$apartments = $this->apartmentsSelling;
		if($apartments->isEmpty()) return '';

		$counts = $apartments->where('rooms', '>', 0)->groupBy('rooms')->map(function ($group) {
			return $group->count();
		})->toArray();
		if(!$counts) return '';
		ksort($counts);

		$arr = [];
        foreach ($counts as $key => $ct) {
            $word = match (true) {
                $ct % 10 == 1 && $ct % 100 != 11 => 'квартира',
                ($ct % 10 >= 2 && $ct % 10 <= 4) && !($ct % 100 >= 12 && $ct % 100 <= 14) => 'квартиры',
                default => 'квартир',
            };
            $arr[] = "$key" . "k/$ct $word";
        }
		return implode(', ', $arr);
	}


//	public function apartmentsNotSelled()
//	{
//		return $this->hasMany(Apartment::class)->where('is_disabled', 0)->where('status', '!=', 2);
//	}

//	public function housTypeRel()
//	{
//		return $this->belongsTo(HousType::class, 'hous_type_id', 'hous_type_realty_type');
//	}

	public function houseType()
	{
		return $this->belongsTo(HousType::class, 'hous_type_id',);
	}


}
