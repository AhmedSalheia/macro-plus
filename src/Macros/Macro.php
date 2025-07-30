<?php

namespace MacroPlus\Macros;

use Illuminate\Support\Facades\Event;
use MacroPlus\Events\MacroRegistered;
use MacroPlus\Events\MacroRegistering;
use MacroPlus\Events\MacroSkipped;

abstract class Macro
{
    public static string $name;
    public static string $description;
    public static string $macroable;

    public static bool $registered = false;

    abstract public static function handle(): \Closure;

    public static function register(): void
    {
        if (!static::$registered) {
            Event::dispatch(new MacroRegistering(static::class, static::$macroable, static::$name));

            static::$macroable::macro(static::$name, static::handle());
            static::$registered = true;

            Event::dispatch(new MacroRegistered(static::class, static::$macroable, static::$name));
        } else
            Event::dispatch(new MacroSkipped(static::class));
    }

    public static function booting() : void
    {

    }
    public static function booted() : void
    {

    }
}
