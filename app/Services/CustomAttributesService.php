<?php

namespace App\Services;

use App\FieldTypes\JsonType;
use App\FieldTypes\MenuItemType;
use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Page;
use Illuminate\Http\Request;

class CustomAttributesService
{
    public function orderMenuItems($data, $model, $keyItems = 'menu_items')
    {
        $sortable = [];

        foreach ($data as $item) {
            $sortable[] = array_get($item, 'id');
        }

        $sorted = array_replace(array_flip($sortable), $model->custom_attributes->$keyItems);

        $menuItems = [];

        foreach ($sorted as $key => $value) {
            $menuItems['text'][] = $key;
            $menuItems['link'][] = $value;
        }

        $customAttributes = $model->custom_attributes->toArray();
        $customAttributes[$keyItems] = $menuItems;

        $model->saveCustomAttributes($customAttributes);
    }
}
