<?php

namespace App\Http\Requests\Admin\WindowOrientation;

use App\Http\Requests\Request;

class StorePublicVisibilityRequest extends Request
{
    public function rules(): array
    {
        return [
            'public_enabled' => ['required', 'boolean'],
        ];
    }
}
