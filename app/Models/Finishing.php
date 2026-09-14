<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use App\FieldTypes\JsonType;
use App\FieldTypes\TextType;
use Carbon\Carbon;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Files\OneFile;

class Finishing extends SeoTagSable implements CustomAttributableInterface
{
	use CustomAttributableTrait;
    use ImageableTrait;
	use OneFile;

    protected $table = 'finishings';
    
    protected $guarded = [
        'id',
    ];
    
    protected function casts(): array
    {
        return [
            'points' => 'array',
        ];
    }
	
	public function getCustomAttributesScheme()
	{
		return (new CustomAttributesScheme())
			->add('short_content', new TextType())
			->add('content', new TextType())
			
			->add('description', new TextType())
			->add('content_label', new TextType())
			->add('content_title', new TextType())
			->add('content_first', new TextType())
			->add('triggers_title', new TextType())
			->add('finishings_title', new TextType())
			->add('finishing_blocks', new JsonType())
			->add('links_3d', new JsonType())
			->add('stats', new JsonType());
	}

	public function scopeActive($query){
		$query->where('is_disabled', false);
	}
	
	public function getHrefAttribute(){
		if(!$this->slug) return '#';
	
		return route('index.finishings.show', ['slug' => $this->slug]);
	}
	
	public function getFormSourceTitleAttribute(){
		if($this->id == 5) return 'Nordic';
		if($this->id == 6) return 'White Box';
		return '';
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
    
	public function finishings()
    {
        return $this->images()->where('type', 'finishing');
    }

    public function finishing()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', 'finishing');
    }
    
	public function sliderImages()
    {
        return $this->images()->where('type', 'slider');
    }
    
	public function galleryImage()
    {
        return $this->image()->where('type', 'gallery');
    }

    public function galleryImages()
    {
        return $this->images()->where('type', 'gallery');
    }
    
	public function apartments(){
		return $this->belongsToMany(Apartment::class);
	}
    
	public function imagesConfig()
	{
		return [
			'slider' => [
				'index' => [
					'width' => 1440,
					'height' => 584,
					'quality' => 90,
					'resizing_type' => 'fill-down',
					'gravity' => 'sm',
				],
			],
			'finishing' => [
				'finishing' => [
					'width' => 1152,
//					'height' => 584,
					'quality' => 90,
					'resizing_type' => 'fill-down',
					'gravity' => 'sm',
				],
			],
			'preview' => [
				'card' => [
					'width' => 520,
					'height' => 760,
					'quality' => 90,
					'resizing_type' => 'fill',
					'gravity' => 'sm',
				],
				'card_wide' => [
					'width' => 564,
					'height' => 640,
					'quality' => 90,
					'resizing_type' => 'fill',
					'gravity' => 'sm',
				],
			],
			'gallery' => [
				'size1200_1200' => [
					'width' => 1200,
					'height' => 1200,
					'quality' => 90,
					'resizing_type' => 'fill',
					'gravity' => 'sm',
				],
				'size1200_900' => [
					'width' => 1200,
					'height' => 900,
					'quality' => 90,
					'resizing_type' => 'fill',
					'gravity' => 'sm',
				],
			],
		];
	}
}
