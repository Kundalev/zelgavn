<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\PhotoGallery;
use Carbon\Carbon;

class PhotoGalleriesController extends Controller
{
    public function index()
    {
        $photoGalleries = PhotoGallery::query()->latest('date')->get();

        $photoGalleryCurrent = PhotoGallery::query()->latest('date')->first();

        return $this->view('index.photo-gallery.index', compact('photoGalleries', 'photoGalleryCurrent'));
    }

    public function show($date)
    {
        $photoGalleries = PhotoGallery::query()->latest('date')->get();

        $photoGalleryCurrent = PhotoGallery::query()->with('images')->where('date', Carbon::parse('01.' . $date))->firstOrFail();

        return $this->view('index.photo-gallery.index', compact('photoGalleries', 'photoGalleryCurrent'));
    }
}
