<?php

namespace App\Http\Middleware;

use Illuminate\Http\Exceptions\ThrottleRequestsException;
use App\Exceptions\FakeJsonException;

class CustomThrottle extends \Illuminate\Routing\Middleware\ThrottleRequests{

	public function handle($request,  $next, $maxAttempts = 60, $decayMinutes = 1, $prefix = ''){
		dd(11);
	}
//	public function handle($request, Closure $next, $maxAttempts = 60, $decayMinutes = 1)
//    {
//        $key = $this->resolveRequestSignature($request);
//
//        $maxAttempts = $this->resolveMaxAttempts($request, $maxAttempts);
//
//        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
//            throw $this->buildException($key, $maxAttempts);
//            
//        }
//
//        $this->limiter->hit($key, $decayMinutes * 60);
//
//        $response = $next($request);
//
//        return $this->addHeaders(
//            $response, $maxAttempts,
//            $this->calculateRemainingAttempts($key, $maxAttempts)
//        );
//    }
    
	protected function buildException($key, $maxAttempts)
    {
    	return new FakeJsonException();
    }
}