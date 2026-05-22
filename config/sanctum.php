<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sanctum Authentication Guard
    |--------------------------------------------------------------------------
    |
    | This value determines which authentication guard Sanctum will use to
    | authenticate requests. Typically, this will be set to "web" for 
    | session-based authentication in a browser environment, or "api"
    | for token-based authentication in an API environment.
    |
    */

    'guard' => 'web',

    /*
    |--------------------------------------------------------------------------
    | Stateful Domains
    |--------------------------------------------------------------------------
    |
    | Here you may specify the domains that should be considered stateful
    | when using the Sanctum cookie-based authentication system. When a 
    | request originates from one of these domains, it will be treated as 
    | a stateful request, which means that a session cookie will be used.
    |
    | For example:
    |
    |     'stateful' => ['your-app.test', 'api.your-app.com'],
    |
    */

    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', 'localhost')),

    /*
    |--------------------------------------------------------------------------
    | Expiration Time for Tokens
    |--------------------------------------------------------------------------
    |
    | This value determines how long the issued API tokens will be valid for.
    | After this period, tokens will need to be refreshed, and new tokens
    | will need to be issued. Set it to null if you don't want tokens to expire.
    |
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Sanctum Middleware
    |--------------------------------------------------------------------------
    |
    | Sanctum provides some middleware that can be used for securing your 
    | application. You can configure the middleware here. Typically, the
    | middleware will be used to ensure that requests to your API are
    | validated and authenticated correctly.
    |
    */

    'middleware' => [
        'verify_csrf_token' => \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    ],

];
