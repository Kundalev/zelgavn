<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;
use App\Models\Apartment;
use App\Models\HousType;

class ParkingLevel extends SeoTagSable
{
	use ImageableTrait;

	protected $fillable = [
		'id',
		'title',
		'slug',
		'parking_id',
		'svg_content',
		'level_number',
	];
	
	public function imagesConfig()
	{
		return [
			'main' => [
				'plan' => [
					'width' => 150,
					'quality' => 90,
				],
				'index' => [
				],
			],
		];
	}
    
	public function getCarplacesCtAttribute(){
		if(!$this->carplacesAll) return 0;
		return $this->carplacesAll()->count();
	}
    
	
	public function carplacesAll()
	{
		return $this->hasMany(Carplace::class);
	}
	
	public function carplaces()
	{
		return $this->hasMany(Carplace::class)->where('is_disabled', 0);
	}
	
	public function parkingLevel(){
		return $this->belongsTo(Parking::class);
	}
	
	public function carplacesSelling()
	{
		return $this->hasMany(Carplace::class)->where('is_disabled', 0)->where('status', 1);
	}
//	public function housTypeRel()
//	{
//		return $this->belongsTo(HousType::class, 'hous_type_id', 'hous_type_realty_type');
//	}
}
