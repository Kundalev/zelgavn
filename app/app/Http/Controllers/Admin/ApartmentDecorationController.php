<?php

namespace App\Http\Controllers\Admin;

use App\Models\ApartmentDecoration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApartmentDecorationController extends Controller
{
    protected function getModel()
    {
        return ApartmentDecoration::class;
    }

}

