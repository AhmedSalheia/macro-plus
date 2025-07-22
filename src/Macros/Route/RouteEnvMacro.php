<?php

namespace MacroPlus\Macros\Route;

use Illuminate\Routing\Route;
use Illuminate\Routing\RouteCollection;
use MacroPlus\Macros\Macro;

/**
 * @inject @class \Illuminate\Routing\Route
 * @inject @method env(...$envs)
 * @inject @method env(...$envs, $callback)
 * */
class RouteEnvMacro extends Macro
{
    public static string $name = "env";
    public static string $description = "Assign Specific Env For A Route, Prevent The Route From Appearing In Other Envs";
    public static string $macroable = Route::class;

    public static bool $registered = false;

    public static function handle(): \Closure
    {
        return function (...$envs)
        {
            $callback = (is_callable(end($envs)) ? array_pop($envs) : fn() => $this);

            if (!in_array(app()->environment(), $envs))
            {
                $this->action['env'] = $envs;
                return $callback;
            }

            return $callback();
        };
    }

    public static function booted(): void
    {
        app()->booted(function () {
            $routes = collect(\Route::getRoutes()->getRoutes());
            $routesCollection = new RouteCollection();

            $routes->forget(
                $routes->filter(function ($route) {
                    return !empty($route->action['env']) && !in_array(app()->environment(), $route->action['env']);
                })->keys()
            )->each(function ($route) use (&$routesCollection) {
                $routesCollection->add($route);
            });

            \Route::setRoutes($routesCollection);
        });
    }
}
