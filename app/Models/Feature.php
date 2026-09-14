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

use App\Models\Page;


class Feature extends SeoTagSable implements CustomAttributableInterface
{
	use CustomAttributableTrait;
    use ImageableTrait;

    protected $fillable = [
        'id',
        'title',
        'page_id',
        'href',
		'important',
    ];
    
     public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('short_content', new TextType())
            ->add('content', new TextType());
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
				'card' => [
                    'width' => 600,
                    'height' => 600,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
//				'slide' => [
//                    'width' => 220,
//                    'height' => 340,
//                    'quality' => 90,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
//                ],
            ],
        ];
    }
    
    public function getPageSlugAttribute(){
     	if(!$this->page_id) return false;
     	
     	$page = Page::find($this->page_id);
     	
     	if(!$page) return false;
     	if($page->is_disabled) return false;
     	
     	return $page->slug;
	}
  
}
