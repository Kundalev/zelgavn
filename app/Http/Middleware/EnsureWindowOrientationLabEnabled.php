<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EnsureWindowOrientationLabEnabled
{
    public function handle(Request $request, Closure $next)
    {
        if (!config('window_orientation_lab.enabled')) {
            throw new NotFoundHttpException();
        }

        return $next($request);
    }
}
