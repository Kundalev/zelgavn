<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;

class Quarter extends SeoTagSable implements CustomAttributableInterface
{
	use CustomAttributableTrait;

    protected $guarded = [
        'id',
    ];
    
	public function getShortTitleAttribute(){
		if (preg_match('/"(.*?)"/', $this->title, $matches)) return $matches[1];
		
		return $this->title;
	}
//	
//	public function getPrefixAttribute(){
//		$pos = mb_strpos($this->title, '"');
//		if($pos !== FALSE) return trim(mb_substr($this->title, 0, $pos));
//		
//		return 'Квартал';
//	}
	
	public function scopeActive($query){
		$query->where('is_disabled', false);
	}
	
	public function houseTypes()
	{
		return $this->belongsToMany(HousType::class);
	}
}