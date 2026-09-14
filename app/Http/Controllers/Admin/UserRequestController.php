<?php

namespace App\Http\Controllers\Admin;

use App\Models\UserRequest;

class UserRequestController extends Controller
{
    protected $canAdd = false;
    protected $canEdit = false;

    protected function getModel()
    {
        return UserRequest::class;
    }
}

