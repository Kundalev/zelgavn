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
        'marketing_consent',
    ];
    protected $casts = ['marketing_consent' => 'array'];

    public function getMarketingConsentSummaryAttribute(): string
    {
        return \App\Support\MarketingConsent::summary($this->marketing_consent);
    }
}
