<?php

namespace App\Http\Requests\Admin\WindowOrientation;

use App\Http\Requests\Request;

class StoreCompassesRequest extends Request
{
    public function rules(): array
    {
        return [
            'north_angle_deg' => ['required', 'numeric', 'min:0', 'lt:360'],
        ];
    }
}
