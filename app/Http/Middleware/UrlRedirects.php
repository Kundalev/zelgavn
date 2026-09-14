<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Closure;

class UrlRedirects
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @param  string|null $guard
     *
     * @return mixed
     */
     
	public function handle($request, Closure $next, $guard = null)
	{
		$url = $request->getRequestUri();
		
		if(strpos($url, '/index.php') === 0){
			$url = str_replace(['/index.php/','/index.php'], '/', $url);
			header("HTTP/1.1 301 Moved Permanently");
			header('Location:'.$url);
			exit();
		}
		
		$withoutWWW = str_replace('www.zelgavan.by', 'zelgavan.by', url()->full());
		if($withoutWWW && $withoutWWW != url()->full())  return redirect($withoutWWW ,301);
		
		$withoutSlashesEndSlashes = rtrim($url, '/');
		if($withoutSlashesEndSlashes && $withoutSlashesEndSlashes != $url) return redirect($withoutSlashesEndSlashes ,301);
		
		$redirect = Redirect::where('from_url', $url)->first();
		if($redirect) return redirect($redirect->to_url ,301);
		
		return $next($request);
	}
}