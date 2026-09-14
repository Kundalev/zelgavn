<?php


namespace App\FieldTypes;

use App\Models\Image\Image;
use App\Models\Image\ImageableTrait;

class MenuImageSvgType extends JsonType
{

    /**
     * @return array|false
     */
    public function getValueClear()
    {
        $value = $this->getValue();

        $text = array_get($value, 'text', []);

        return $text;
    }

    /**
     * @param $value
     * @return JsonType
     */
    public function setValue($value)
    {
        $text = array_get($value, 'text', []);

        if (count($text)<=0) {
            $value = [];
        }

        return parent::setValue($value);
    }
}