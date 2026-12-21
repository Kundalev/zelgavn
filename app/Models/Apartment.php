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
use App\FieldTypes\JsonType;
use App\FieldTypes\BooleanType;

use App\Models\Floor;

class Apartment extends SeoTagSable implements CustomAttributableInterface
{
	use CustomAttributableTrait;
    use ImageableTrait;

    protected $fillable = [
        'id',
        'title',
        'slug',
		'floor_id',
		'svg_content',
		'status',
		'rooms',
		'square_value',
		'studio',
		'is_disabled',
		'ecrm_api_id',
		'ecrm_updated_at',
		'window_view_id',
		'charged_station',
    ];

     public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
        	->add('stats', new JsonType())
        	->add('content', new TextType())
			->add('premium_content', new TextType())
        	->add('special_offer', new TextType())
        	->add('pantry', new TextType())
        	->add('is_finished', new BooleanType());
//            ->add('tur_3d', new TextType())
//            ->add('title_tur_3d', new TextType())
//            ->add('plan_text', new TextType())
//            ->add('plan_under_text', new TextType());
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'full' => [],
                'index' => [
                    'width' => 562,
                    'quality' => 90,
//                    'height' => 480,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
                ],
				'sameCard' => [
                    'width' => 320,
                    'height' => 170,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
				'card' => [
					'width' => 136,
					'height' => 136,
					'quality' => 90,
                ],
                'slide' => [
                    'height' => 184,
                    'quality' => 100,
                    'resizing_type' => 'fill',
                ],
                'compass' => [
					'width' => 98,
					'height' => 98,
					'quality' => 100,
                ],
				'preview' => [
                    'width' => 170,
//                    'height' => 520,
                    'quality' => 90,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
                ],
            ],
            'compare' => [
                'full' => [],
                'index' => [
                    'width' => 562,
                    'quality' => 90,
//                    'height' => 480,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
                ],
                'sameCard' => [
                    'width' => 320,
                    'height' => 170,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'card' => [
                    'width' => 136,
                    'height' => 136,
                    'quality' => 90,
                ],
                'slide' => [
                    'height' => 184,
                    'quality' => 100,
                    'resizing_type' => 'fill',
                ],
                'compass' => [
                    'width' => 98,
                    'height' => 98,
                    'quality' => 100,
                ],
                'preview' => [
                    'width' => 170,
//                    'height' => 520,
                    'quality' => 90,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
                ],

            ],
            'slider' => [
                'index' => [],
                'slide' => [
                    'height' => 184,
                    'quality' => 100,
                    'resizing_type' => 'fill'
                ],
            ],
			'compass' => [
				'compass' => [
					'width' => 98,
					'height' => 98,
					'quality' => 100,
                ],
            ],
			'cellar' => [
				'preview' => [
					'width' => 200,
					'height' => 161,
					'quality' => 100,
                ],
            ]
        ];
    }

	public function sliderImages()
	{
		return $this->images()->where('type', 'slider');
	}

	//old
	public function getHref(){
		return $this->href;
	}

	public function getHrefAttribute(){
		$floor = $this->floor;
		if(!$floor) return '#';

		$housType = $this->houseType;
		if(!$housType) return '#';

		return route('index.house.type.apartment.show', ['type_slug' => $housType->slug, 'floor_slug' => $floor->slug, 'apartment_slug' => $this->slug]);
	}

	public function getShowHrefAttribute(){
		if($this->is_disabled) return false;
//		if((!$this->status || $this->status != 2)) return false;
		if(!$this->status) return false;
		if($this->status == 2) return false; //продана
		if(!$this->href || $this->href == '#') return false;

		return true;
	}

    public const HIDDEN_PRICE_STATUSES = [0, 2, 5];

    public static function visiblePriceSql(): string
    {
        return 'apartments.is_disabled = 0 AND apartments.status NOT IN ('
            . implode(',', self::HIDDEN_PRICE_STATUSES) . ')';
    }

    public function scopeWithVisiblePrice($query)
    {
        return $query->whereRaw(self::visiblePriceSql());
    }

    public function scopeWherePriceOrHidden($query, string $operator, $value)
    {
        return $query->where(function ($q) use ($operator, $value) {
            $q->whereIn('apartments.status', self::HIDDEN_PRICE_STATUSES)
                ->orWhereNull('apartments.status')
                ->orWhere(function ($priced) use ($operator, $value) {
                    $priced->withVisiblePrice()->where('apartments.price', $operator, $value);
                });
        });
    }

	public function getShowPriceAttribute(){
        return !$this->is_disabled && $this->status !== null
            && !in_array((int) $this->status, self::HIDDEN_PRICE_STATUSES, true);
	}

	public function getApartmentNumberAttribute(){
		preg_match('/№\s*(\d+)/', $this->title, $matches);
		if(!empty($matches[1])) return $matches[1];

		return 0;
	}


    public function getFloor(){
//     	if(!$this->floor_id) return false;
//
//     	$floor = Floor::find($this->floor_id);
//
     	return $this->floor;
	}

	public function getHousType(){
		if(!$this->floor_id) return false;

		$floor = Floor::find($this->floor_id);
		if(!$floor) return false;
		if(!$floor->hous_type_id) return false;

		$housType = HousType::find($floor->hous_type_id);
		if(!$housType) return false;

     	return $housType;
	}

	public function getPriceUsdAttribute(){
		return $this->price;
	}

	public function getPriceMUsdAttribute(){
		return $this->price_m;
	}

	public function getPriceBynAttribute(){
		return $this->price * CurrencyController::getBynUsd();
	}

	public function getPriceMBynAttribute(){
		return $this->price_m * CurrencyController::getBynUsd();
	}

	public function getPriceRubAttribute(){
		$rub = $this->price * CurrencyController::getUsdRub();
    	return (int) round($rub * 100);
	}

	public function getPriceMRubAttribute(){
		$rub = $this->price_m * CurrencyController::getUsdRub();
		return (int) round($rub * 100);
	}

    public function getShowTitleAttribute(){
    	if($this->infoTitle) return $this->infoTitle;
    	return $this->title;
	}

    public function getInfoTitleAttribute(){
    	$titles = [];
    	if($this->rooms) $titles[] = $this->rooms.'-комнатная';
    	if($this->square_value) $titles[] = '('.$this->square_value.' м.кв.)';

    	return implode(' ', $titles);
	}

    public function getFormattedRoomsAttribute()
    {
        return $this->rooms. '-комнатная';
    }

    public function getFormattedAreaAttribute()
    {
        return $this->square_value. ' м2';
    }

    public function getCompletionTermLabelAttribute()
    {
        if (optional($this->custom_attributes)->is_finished) {
            return 'Строительство завершено';
        }

        $houseType = $this->houseType;

        return $houseType
            ? optional($houseType->custom_attributes)->complete_term_str
            : null;
    }

    public function getHousTypeIdAttribute(){
    	$floor = $this->floor;
    	if(!$floor) return 0;

    	return $floor->hous_type_id;
	}

	public function statuses(){
    	$arr = array(
			0 =>  __('labels.statusNo'),
			1 =>  __('labels.statusSell'),
			2 =>  __('labels.statusReserved'),
			3 =>  __('labels.statusSold'),
			4 =>  __('labels.statusNotForSell'),
			5 =>  __('labels.statusSoonInSell'),
		);

    	return $arr;
	}

	public function getStatusBtnClass($statusValue){
    	if(!$statusValue) return '';

		if($statusValue == 3){
    		return 'disabled ';
		}elseif($statusValue == 2){
    		return 'disabled ';
		}

    	return '';
	}

    public function getStatusColorClass($statusValue){
        if(!$statusValue) return '';

        if($statusValue == 3){
            return 'orange ';
        }elseif($statusValue == 2){
            return 'orange ';
        }

        return 'green';
    }

	public function statusData(){
		$statuses = $this->statuses();

    	$statusValue = $this->status;
    	if(!$statusValue) $statusValue = 2; //продано

    	if(!array_key_exists($statusValue, $statuses)) return false;

    	$status = new \stdClass();
    	$status->title = $statuses[$statusValue];
    	$status->btn_class = $this->getStatusBtnClass($statusValue);
    	$status->color_class = $this->getStatusColorClass($statusValue);

    	return $status;
	}

	public function compareImage()
    {
        return $this->image()->where('type', 'compare');
    }

    public function compareImages()
    {
        return $this->images()->where('type', 'compare');
    }

	public function cellarImage()
    {
        return $this->image()->where('type', 'cellar');
    }

    public function cellarImages()
    {
        return $this->images()->where('type', 'cellar');
    }

	public function compassImage()
	{
		return $this->image()->where('type', 'compass');
	}

	public function compassImages()
	{
		return $this->images()->where('type', 'compass');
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

	public function floor()
	{
		return $this->belongsTo(Floor::class, 'floor_id');
	}

        public function houseType()
	{
		 return $this->hasOneThrough(HousType::class, Floor::class, 'id', 'id', 'floor_id', 'hous_type_id');
	}

	public function apartmentTypes()
	{
		return $this->belongsToMany(ApartmentType::class);
	}

	public function apartmentExtras()
	{
		return $this->belongsToMany(ApartmentExtra::class);
	}

	public function apartmentDecorations()
	{
		return $this->belongsToMany(ApartmentDecoration::class);
	}

	public function finishings()
	{
		return $this->belongsToMany(Finishing::class);
	}

	public function purchaseTerms()
	{
		return $this->belongsToMany(PurchaseTerm::class);
	}

	public function windowView()
	{
    	return $this->belongsTo(WindowView::class);
	}
}
