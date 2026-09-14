<?php

namespace App\Http\Requests;


class UserRequest extends Request
{
    public function rules()
    {
        return [
            'name' => 'required',
            'phone' => 'string',
            'email' => 'email',
        ];
    }

}

