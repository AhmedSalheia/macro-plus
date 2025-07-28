<?php

namespace MacroPlus\Macros\Route;

use MacroPlus\Macros\Macro;
use Illuminate\Routing\Route;
use MacroPlus\Middlewares\GuestOnlyMiddleware;

/**
 * @inject_class \Illuminate\Routing\Route
 * @method guestOnly()
 * */
class RouteGuestOnlyMacro extends Macro
{
    public static string $name = 'guestOnly';
    public static string $description = 'Restricts access to unauthenticated users only';
    public static string $macroable = Route::class;

    public static bool $registered = false;

    public static function handle(): \Closure
    {
        return function () {
            /** @var Route $this */

            return $this->middleware(GuestOnlyMiddleware::class);
        };
    }
}
