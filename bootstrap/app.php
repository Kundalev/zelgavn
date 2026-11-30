<?php

use App\Http\Middleware\AnalyticsTracker;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
//use Illuminate\Routing\Middleware\ThrottleRequests;
//use Illuminate\Routing\Middleware\ValidateSignature;
//use App\Http\Middleware\RedirectIfAuthenticated;
//use Illuminate\Auth\Middleware\AuthenticateWithBasicAuth;
//use Illuminate\Routing\Middleware\SubstituteBindings;
//use Illuminate\Http\Middleware\SetCacheHeaders;
//use Illuminate\Auth\Middleware\Authorize;
//use App\Http\Middleware\Admin;
//use App\Http\Middleware\Role;

//use App\Http\Middleware\EncryptCookies;
//use App\Http\Middleware\VerifyCsrfToken;
//use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
//use Illuminate\Session\Middleware\StartSession;
//use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Http\Middleware\Dev;
use App\Http\Middleware\UrlRedirects;
use App\Http\Middleware\RoistatMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/index.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
//        then: function () {
//            Route::namespace('\App\Http\Controllers\Admin')->prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
//        },
    )
    ->withMiddleware(function (Middleware $middleware) {
//    	$middleware->append(EncryptCookies::class);
//    	$middleware->append(AddQueuedCookiesToResponse::class);
//    	$middleware->append(StartSession::class);
//    	$middleware->append(ShareErrorsFromSession::class);
//    	$middleware->append(VerifyCsrfToken::class);
//    	$middleware->append(SubstituteBindings::class);
		$middleware->validateCsrfTokens(except: [
			'exportcrm/*',
			'/user-request',
		]);
    	$middleware->append(Dev::class);
    	$middleware->append(UrlRedirects::class);
    	$middleware->append(RoistatMiddleware::class);
    	$middleware->append(\App\Http\Middleware\PublicStructuredDataMiddleware::class);

//		$middleware->validateCsrfTokens(except: [
//			'*',
//		]);
        //
//		$middleware->alias(['auth.basic' => AuthenticateWithBasicAuth::class]);
//		$middleware->alias(['bindings' => SubstituteBindings::class]);
//		$middleware->alias(['cache.headers' => SetCacheHeaders::class]);
//		$middleware->alias(['can' => Authorize::class]);
//		$middleware->alias(['guest' => RedirectIfAuthenticated::class]);
//		$middleware->alias(['signed' => ValidateSignature::class]);
//		$middleware->alias(['throttle' => ThrottleRequests::class]);
//		$middleware->alias(['custom-throttle' => \App\Http\Middleware\CustomThrottle::class]);
//		$middleware->alias(['role' => Role::class]);
//		$middleware->alias(['admin' => \App\Http\Middleware\Admin::class]);
		$middleware->alias(['analytics.tracker' => AnalyticsTracker::class]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
