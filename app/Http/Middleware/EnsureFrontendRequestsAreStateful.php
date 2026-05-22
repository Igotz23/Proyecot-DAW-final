<?php
namespace Laravel\Sanctum\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureFrontendRequestsAreStateful
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Ensure that the request is considered stateful based on the SPA's domain and Sanctum settings
        if ($request->hasHeader('X-XSRF-TOKEN')) {
            $request->session()->put('XSRF-TOKEN', $request->header('X-XSRF-TOKEN'));
        }

        return $next($request);
    }
}
