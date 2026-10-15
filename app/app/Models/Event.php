<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;
use Carbon\Carbon;

use App\Models\Article;
use App\Models\HousType;

use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributableInterface;

class Event extends Model
{
    use ImageableTrait;

    protected $hidden = ['house', 'article'];

    protected $fillable = [
        'id',
        'title',
        'slug',
        'description',
        'article_id',
        'hous_type_id',
        'custom_link',
        'date',
        'time',
        'is_disabled',
        'is_show_button'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function setDateAttribute($value)
    {
        $this->attributes['date'] = Carbon::parse($value);
    }


    public function scopeActive($query)
    {
        $query->where('is_disabled', false);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function getArticleLinkAttribute()
    {
        if ($this->article) {
            return route('index.news.show', $this->article->slug);
        }
    }

    public function house()
    {
        return $this->belongsTo(HousType::class, 'hous_type_id');
    }

    public function getHouseLinkAttribute()
    {
        if ($this->house) {
            return route('index.house.type.show', $this->house->slug);
        }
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
                    'width' => 454,
                    'height' => 352,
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
}
