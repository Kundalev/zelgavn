<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Image\ImageableTrait;

class PromoPage extends Model
{
    use ImageableTrait;
    
    public $timestamps = false;
    
    protected $fillable = [
        'title',
        'slug',
        'hero_title',
        'hero_subtitle',
        'selection_items',
        'apartment_2_room',
        'apartment_3_room',
        'apartment_4_room',
        'apartment_townhouse',
        'description_2_room',
        'description_3_room',
        'description_4_room',
        'description_townhouse',
        'is_active',
    ];
    
    protected $casts = [
        'selection_items' => 'array',
        'apartment_2_room' => 'integer',
        'apartment_3_room' => 'integer',
        'apartment_4_room' => 'integer',
        'apartment_townhouse' => 'integer',
        'is_active' => 'boolean',
    ];
    
    public function getSelectionSlotsAttribute(): array
    {
        $slots=$this->selection_items;
        if(!is_array($slots)){
            $slots=[];
            foreach([['apartment_2_room','description_2_room'],['apartment_townhouse',null],['apartment_3_room','description_3_room'],['apartment_4_room','description_4_room']]as[$field,$description]){
                $slots[]=['key'=>$this->$field?'apartment:'.$this->$field:'','description'=>$description?($this->$description?:null):null];
            }
        }
        $result=[];
        for($i=0;$i<4;$i++){
            $slot=is_array($slots[$i]??null)?$slots[$i]:[];
            $result[]=['key'=>is_string($slot['key']??null)?$slot['key']:'',
                'description'=>is_string($slot['description']??null)&&trim($slot['description'])!==''?$slot['description']:null];
        }
        return $result;
    }

    public function getHeroTitleAttribute($value): string
    {
        $value = trim(str_replace(["\r\n", "\r"], "\n", (string) $value));
        return $value !== '' ? $value : ($this->title ?? 'Готовые квартиры')."\nв Зеленой гавани";
    }

    public function getHeroSubtitleAttribute($value): string
    {
        $value = trim(str_replace(["\r\n", "\r"], "\n", (string) $value));
        return $value !== '' ? $value : 'Подобрали для вас несколько вариантов квартир с разными планировками и сценариями жизни:';
    }

    public function getAdminTitleAttribute()
    {
        return $this->title ?? 'Страница #' . $this->id;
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
                ],
                'preview' => [
                    'width' => 376,
                    'height' => 300,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
                'square' => [
                    'width' => 480,
                    'height' => 480,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
                'rectangle' => [
                    'width' => 480,
                    'height' => 360,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                ],
            ],
        ];
    }
    
    public function sliderImages()
    {
        return $this->images()->where('type', 'slider');
    }
}