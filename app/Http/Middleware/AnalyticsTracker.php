<?php

namespace App\Http\Middleware;

use Closure;

class AnalyticsTracker
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
	public function handle($request, Closure $next, $guard = null)
	{
        if (!\App\Support\CookieConsent::allows('analytics')) {
            return $next($request);
        }
		$marks = ['utm_source', 'utm_medium', 'utm_campaign','utm_content', 'utm_term','utm_keyword'];
		foreach ($marks as $key => $mark) {
			if(request()->input($mark)) session([$mark => request()->input($mark)]);
		}

		return $next($request);
	}
}
