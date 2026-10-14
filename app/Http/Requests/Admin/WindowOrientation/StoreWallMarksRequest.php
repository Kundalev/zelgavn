<?php

namespace App\Http\Requests\Admin\WindowOrientation;

use App\Http\Requests\Request;

class StoreWallMarksRequest extends Request
{
    public function rules(): array
    {
        return [
            'geometry_hash' => ['required', 'regex:/^[a-f0-9]{64}$/i'],
            'marks' => ['present', 'array', 'max:5000'],
            'marks.*.apartment_id' => ['required', 'integer', 'min:1'],
            'marks.*.segment_key' => ['required', 'regex:/^[a-f0-9]{64}$/i'],
        ];
    }
}
