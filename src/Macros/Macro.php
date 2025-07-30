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
        static::$macroable::macro(static::$name, static::handle());
        static::$registered = true;
    }

    public static function booting() : void
    {

    }
    public static function booted() : void
    {

    }
}
