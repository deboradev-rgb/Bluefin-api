<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     */
    protected $middleware = [
        \App\Http\Middleware\TrustProxies::class,
        \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \App\Http\Middleware\SecurityHeaders::class,
        \App\Http\Middleware\LogUserActivity::class,
    ];

    /**
     * The application's route middleware groups.
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            \App\Http\Middleware\ForceJsonResponse::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class . ':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\Cors::class,
            \App\Http\Middleware\Localization::class,
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ],
    ];

    /**
     * The application's middleware aliases (used in routes).
     */
    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'precognitive' => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'signed' => \App\Http\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        
        // Personnalisés Bluefin-Immo
        'cors' => \App\Http\Middleware\Cors::class,
        'localization' => \App\Http\Middleware\Localization::class,
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
        'host' => \App\Http\Middleware\HostMiddleware::class,
        'traveler' => \App\Http\Middleware\TravelerMiddleware::class,
        'verified.host' => \App\Http\Middleware\VerifiedHost::class,
        'force.json' => \App\Http\Middleware\ForceJsonResponse::class,
        'security.headers' => \App\Http\Middleware\SecurityHeaders::class,
        'log.activity' => \App\Http\Middleware\LogUserActivity::class,
        'throttle.bookings' => \App\Http\Middleware\ThrottleBookings::class,
        'check.user.status' => \App\Http\Middleware\CheckUserStatus::class,
        'rate.limit.search' => \Illuminate\Routing\Middleware\ThrottleRequests::class . ':60,1',
        'maintenance.mode' => \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
    ];

    /**
     * The application's route middleware (legacy, but kept for compatibility).
     * Note: Laravel now uses `middlewareAliases`. This array is redundant but kept.
     * We'll remove duplicates and keep only one definition per key.
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \App\Http\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        
        // Bluefin-Immo
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
        'host' => \App\Http\Middleware\HostMiddleware::class,
        'verified.host' => \App\Http\Middleware\VerifiedHost::class,
        'check.user.status' => \App\Http\Middleware\CheckUserStatus::class,
        'throttle.bookings' => \App\Http\Middleware\ThrottleBookings::class,
        'cors' => \App\Http\Middleware\Cors::class,
        'force.json' => \App\Http\Middleware\ForceJsonResponse::class,
        'security.headers' => \App\Http\Middleware\SecurityHeaders::class,
        'localization' => \App\Http\Middleware\Localization::class,
        'log.activity' => \App\Http\Middleware\LogUserActivity::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'precognitive' => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'maintenance.mode' => \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
    ];

    /**
     * The priority-sorted list of middleware.
     */
    protected $middlewarePriority = [
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\Authenticate::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
        \Illuminate\Auth\Middleware\Authorize::class,
        \App\Http\Middleware\Localization::class,
        \App\Http\Middleware\Cors::class,
        \App\Http\Middleware\ForceJsonResponse::class,
        \App\Http\Middleware\SecurityHeaders::class,
    ];
}