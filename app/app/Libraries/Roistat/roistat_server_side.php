<?php
namespace Roistat;
namespace App\Libraries\Roistat;

class Counter {
    const COOKIE_TIMEOUT_DEFAULT   = 1209600; // 14 days in seconds
    const COOKIE_RESAVE_COOKIES    = 'roistat_cookies_to_resave';

    public static function init() {
        $cookiesToResave = [];
        if (array_key_exists(self::COOKIE_RESAVE_COOKIES, $_COOKIE)) {
            $cookiesToResave = explode(',', $_COOKIE[self::COOKIE_RESAVE_COOKIES]);
        }
        foreach ($cookiesToResave as $cookie) {
            if (!array_key_exists($cookie, $_COOKIE)) {
                continue;
            }
            $value = $_COOKIE[$cookie];
            setcookie($cookie, $value, time() + self::COOKIE_TIMEOUT_DEFAULT, '/');
        }
        
        setcookie(self::COOKIE_RESAVE_COOKIES, '', 1, '/');
    }
}

//Counter::init();