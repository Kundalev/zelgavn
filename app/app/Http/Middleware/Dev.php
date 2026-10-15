<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Dev
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
	public function handle($request, Closure $next){
		if(!empty($_COOKIE['debug'])) {
			if(Auth::check()) //Так у меня идет проверка админа 
			{
				config()->set('app.debug', true);
			}
		}
		return $next($request);
	}
}