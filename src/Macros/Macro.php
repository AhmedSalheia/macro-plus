<?php

namespace MacroPlus\Macros;

use Illuminate\Support\Facades\Event;
use MacroPlus\Events\MacroRegistered;
use MacroPlus\Events\MacroRegistering;
use MacroPlus\Events\MacroSkipped;

abstract class Macro
{
    protected static string $name;
    protected static string $desciption;
    protected static string $macroable;

    public static bool $registered = false;

    abstract public static function handle(): \Closure;

    public static function register(): void
    {
        if (!static::$registered) {
            Event::dispatch(MacroRegistering::class);

            static::$macroable::macro(static::$name, static::handle());
            static::$registered = true;

            Event::dispatch(MacroRegistered::class);
        } else
            \Event::dispatch(new MacroSkipped(self::class));
    }

}
