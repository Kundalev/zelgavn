<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRequest extends Model
{
    protected $fillable = [
        'id',
        'name',
        'phone',
        'email',
        'message',
        'form_name',
        'referer',
        'json_data',
    ];
}
