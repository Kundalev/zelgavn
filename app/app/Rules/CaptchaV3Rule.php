<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use GuzzleHttp\Client;

class CaptchaV3Rule implements Rule
{
    public function passes($attribute, $value)
    {
//   	[75873]
   		return true;
        $client = new Client();
        
        $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
            'form_params' => [
                'secret' => '6Ld23i4pAAAAAH9tZ8EUoEU3E8ZKIRsrFXa7ZLC7',
                'response' => $value,
            ],
        ]);
         
        $body = json_decode((string) $response->getBody());
        if(!$body) return false;
        if(!$body->score) return false;
        if($body->score < 0.5) return false;
        
        return true;
    }

    public function message()
    {
        return 'Проверка CAPTCHA не пройдена.';
    }
}