<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;

class CustomRedirectMiddleware
{
    public function handle($request, Closure $next)
    {

//        // Проверяем запрошенный URL
//        if ($request->is('/from')) {
//            // Создаем новый RedirectResponse с указанием URL-адреса назначения и HTTP-кода 301
//            return new RedirectResponse('/to', 301);
//        }

        return $next($request);
    }
}