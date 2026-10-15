<?php

namespace App\Http\Controllers\Admin;

use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\HousType;

class RedirectController extends Controller
{
    protected function getModel()
    {
        return Redirect::class;
    }

//  
}

