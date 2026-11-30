<?php

namespace App\Http\Middleware;

use Closure;

class RoistatMiddleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);
        if ($request->is('personal-data/withdraw-consent') || !\App\Support\CookieConsent::allows('analytics')) {
            return $response;
        }
	   // Инициализация Roistat Counter
		require_once app_path('Libraries/Roistat/roistat_server_side.php');
		\App\Libraries\Roistat\Counter::init();
		
        return $response;
    }
}