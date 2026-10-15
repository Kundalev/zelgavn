<?php

namespace App\Models;

use App\FieldTypes\TextType;
use App\Models\AbstractModels\SeoTagSable;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use App\Models\Image\Image;

class PurchaseTerm extends SeoTagSable implements CustomAttributableInterface
{
    use CustomAttributableTrait;
    use ImageableTrait;

    const SLUG_INSTALLMENT = 'installment';
    const SLUG_LEASEBACK = 'leaseback';
    const SLUG_CREDIT = 'credit';
    const SLUG_TRADE_IN = 'trade_in';

    protected $fillable = [
        'id',
        'content',
        'short_content',
        'title',
        'order',
        'slug',
		'is_disabled',
    ];

	public function getHrefAttribute()
	{	
		if(!$this->slug) return false;
		return route('index.purchase.terms.show', $this->slug);
	}

	public function scopeActive($query){
		$query->where('is_disabled', false);
	}
	
    public function bankOffers()
    {
        return $this->belongsToMany(BankOffer::class);
    }

    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('icon', new TextType())
			->add('preview_content', new TextType())
            ->add('condition', new TextType());
    }

	public function image()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', 'main');
    }
    
	public function previews()
    {
        return $this->images()->where('type', 'preview');
    }

    public function preview()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', 'preview');
    }
    
    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 1305,
                    'quality' => 90,
                    'height' => 480,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
        ];
    }
}
