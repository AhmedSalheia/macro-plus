<?php

namespace MacroPlus\Middlewares;

use Closure;
use Illuminate\Http\Request;

class RouteEnvMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!empty($request->route()->action['envs']) && in_array(app()->environment(), $request->route()->action['envs']))
            return $next($request);

        abort(403,"env error");
    }
}
