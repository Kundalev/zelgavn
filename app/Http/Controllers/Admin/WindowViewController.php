<?php

namespace App\Http\Controllers\Admin;

use App\Models\WindowView;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WindowViewController extends Controller
{
    protected function getModel()
    {
        return WindowView::class;
    }

}

