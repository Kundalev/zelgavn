<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class PhoneRule implements Rule
{
    public function passes($attribute, $value)
    {
        $patterns = [
            '/^\+375\s\(\d{2}\)\s\d{3}-\d{2}-\d{2}$/',
            '/^\+7\s\(\d{3}\)\s\d{3}-\d{2}-\d{2}$/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }
        return false;
    }

    public function message()
    {
        return 'Поле Телефон имеет не верный формат';
    }
}
