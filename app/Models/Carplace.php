<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;
use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Http\Controllers\CurrencyController;

use App\Models\Floor;

class Carplace extends SeoTagSable implements CustomAttributableInterface
{
	use CustomAttributableTrait;
    use ImageableTrait;

    protected $fillable = [
		'id',
		'title',
		'parking_level_id',
		'svg_content',
		'status',
		'is_disabled',
		'ecrm_api_id',
		'ecrm_updated_at',
    ];
    
     public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('tur_3d', new TextType())
            ->add('title_tur_3d', new TextType())
            ->add('plan_text', new TextType())
            ->add('plan_under_text', new TextType());
    }
    
    public function imagesConfig()
    {
        return [
            'main' => [
                'full' => [],
                'index' => [
                    'width' => 562,
                    'quality' => 90,
                ],
				'sameCard' => [
                    'width' => 320,
                    'height' => 170,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
				'preview' => [
                    'width' => 170,
                    'quality' => 90,
                ],
            ],
        ];
    }
    
	
	public function parkingLevel(){
		return $this->belongsTo(ParkingLevel::class);
	}
	
	public function getParking(){
		$level = $this->parkingLevel;
		if(!$level) return false;
		
     	return $level->parking;
	}
    
	public function getPriceUsdAttribute(){
		return $this->price;
	}
	
	public function getPriceBynAttribute(){
		return $this->price * CurrencyController::getBynUsd();
	}
	
//    public function getShowTitleAttribute(){
//    	if($this->infoTitle) return $this->infoTitle;
//    	return $this->title;
//	}
//	
//    public function getInfoTitleAttribute(){
//    	$titles = [];
//    	if($this->rooms) $titles[] = $this->rooms.'-комнатная';
//    	if($this->square_value) $titles[] = $this->square_value.'м²';
//		
//    	return implode(' ', $titles);
//	}
	
    public function getParkingIdAttribute(){
    	$level = ParkingLevel::find($this->parking_level_id);
    	if(!$level) return 0;
    	
    	return $level->parking_id;
	}
	
	public function statuses(){
    	$arr = array(
			0 =>  __('labels.statusNo'),
			1 =>  __('labels.statusSell'),
			2 =>  __('labels.statusReserved'),
			3 =>  __('labels.statusSold'),
			4 =>  __('labels.statusNotForSell'),
		);
    	
    	return $arr;
	}
	
	public function getStatusBtnClass($statusValue){
    	if(!$statusValue) return '';
    	
//    	if($statusValue == 1){
//    		return 'b-custom-btn_green ';
//		}elseif($statusValue == 2){
//    		return 'b-custom-btn_orange';
//		}elseif($statusValue == 3){
//    		return 'b-custom-btn_red';
//		}
		if($statusValue == 1){
    		return 'b-custom-btn_green ';
		}elseif($statusValue == 3){
    		return 'b-custom-btn_orange ';
		}elseif($statusValue == 2){
    		return 'b-custom-btn_red ';
		}
    	
    	return '';
	}
	
	public function statusData(){
		$statuses = $this->statuses();
		
    	$statusValue = $this->status;
    	if(!$statusValue) $statusValue = 2; //продано
    	
    	if(!array_key_exists($statusValue, $statuses)) return false;
    	
    	$status = new \stdClass();
    	$status->title = $statuses[$statusValue];
    	$status->btn_class = $this->getStatusBtnClass($statusValue);
    	
    	return $status;
	}
	
//	public function statusData(){
//    	$statusValue = $this->status;
//    	if(!$statusValue) return false;
//    	$statuses = $this->statuses();
//    	
//    	if(!array_key_exists($statusValue, $statuses)) return false;
//    	
//    	$status = new \stdClass();
//    	$status->title = $statuses[$statusValue];
//    	$status->btn_class = $this->getStatusBtnClass($statusValue);
//    	
//    	return $status;
//	}

	public function compareImage()
    {
        return $this->image()->where('type', 'compare');
    }

    public function compareImages()
    {
        return $this->images()->where('type', 'compare');
    }
    
    public function getImageAttribute(){
     	return $this->images()->where('type', 'main')->first();
	}
	public function getCompareImageAttribute(){
     	return $this->images()->where('type', 'compare')->first();
	}
	
	public function floorRel()
	{
		return $this->belongsTo(Floor::class,'floor_id');
	}
	
//    public function image()
//    {
//        return $this->image()->where('type', 'main');
//    }
//    
//    public function images()
//    {
//        return $this->images()->where('type', 'main');
//    }
}
