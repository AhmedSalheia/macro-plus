<?php

namespace MacroPlus\Macros\Route;

use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use MacroPlus\Macros\Macro;
use MacroPlus\Middlewares\RouteEnvMiddleware;

class RouteEnvMacro extends Macro
{
    protected static string $name = "env";
    protected static string $desciption = "Assign Specific Env For A Route";
    protected static string $macroable = Route::class;

    public static bool $registered = false;

    public static function handle(): \Closure
    {
        return function ($env, ...$envs) : Route
        {
            /** @var Route $this */
            $this->action['envs'] = [$env, ...$envs];
            $this->middleware(routeEnvMiddleware::class);

            return $this;
        };
    }
}
