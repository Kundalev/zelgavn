<?php

namespace App\FieldTypes;

class MenuItemType extends JsonType
{
    public function getValueClear()
    {
        $value = $this->getValue();

        $text = array_get($value, 'text', []);
        $link = array_get($value, 'link', []);

        return array_combine($text, $link);
    }

    public function setValue($value)
    {
        $text = array_get($value, 'text', []);
        $link = array_get($value, 'link', []);

        if (count($text) != count($link)) {
            $value = [];
        }

        return parent::setValue($value);
    }
}
