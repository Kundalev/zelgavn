<?php

namespace App\Models;

use App\Models\AbstractModels\SeoTagSable;
use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;

use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\Tag;

class Article extends SeoTagSable implements CustomAttributableInterface
{
    use ImageableTrait;
    use CustomAttributableTrait;

    protected $fillable = [
        'id',
        'content',
        'slug',
		'is_disabled',
        'short_content',
        'title',
        'main_title',
        'date',
        'show_on_main',
        'tag_id',
    ];

	protected $casts = [
		'date' => 'datetime'
	];

    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
        	->add('content_composite', new TextType());
    }
            
	public function setDateAttribute($value)
	{
		$this->attributes['date'] = Carbon::parse($value);
	}
	
	public function getHrefAttribute()
	{	
		if(!$this->slug) return false;
		return route('index.news.show', $this->slug);
	}

	public function scopeActive($query){
		$query->where('is_disabled', false);
	}
    
    
    public function image()
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('type', '!=', 'preview');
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
            'preview' => [
                'index' => [
                    'width' => 368,
                    'height' => 368,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'short' => [
                    'width' => 368,
                    'height' => 276,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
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

    public function getDateUseMonth()
    {
        $day = $this->date->day;
        $year = $this->date->year;

        return "$day "  . __('dates.month.long_past.' . $this->date->month) . " $year";
    }
    
	public function getAutocompleteData($q){
		$items =  $this->where('title', 'LIKE', '%'.$q.'%')->orWhere('slug', 'LIKE', '%' . $q . '%')->limit(10)->get();
		
		return $items->map(function ($item) {
			return [
				'key' => $item->id,
				'label' => $item->title,
				'slug' => $item->slug,
				'href' => route('admin.articles.edit', $item->id),
			];
		});
	}
	
	public function tag(){
		return $this->belongsTo(Tag::class);
	}
}
