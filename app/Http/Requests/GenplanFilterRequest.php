<?php

namespace App\Http\Requests;


class GenplanFilterRequest extends Request
{
    public function rules()
    {
        return [
            'filter.square_from' => 'numeric|nullable',
            'filter.square_to' => 'numeric|nullable',
            'filter.gen_plan_categories.*' => 'numeric|nullable',
        ];
    }

}

