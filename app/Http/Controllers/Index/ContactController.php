<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Services\PageComponents;
use App\Models\Image\Image;

class ContactController extends Controller
{
    public function index(PageComponents $pageComponents)
    {
        $pageComponents->loadKeys([
            PageComponents::SLUG_SETTINGS,
            PageComponents::SLUG_CONTACTS_TEXT,
        ]);

        $setting = $pageComponents->getComponents(PageComponents::SLUG_SETTINGS);
        $textComponent = $pageComponents->getComponents(PageComponents::SLUG_CONTACTS_TEXT);
        $textComponent->image = Image::where('type', 'main')->where('imageable_type', 'App\Models\Page')->where('imageable_id', $textComponent->id)->first();

        return $this->view('index2024.contacts.index', compact('textComponent', 'setting'));
    }
}
