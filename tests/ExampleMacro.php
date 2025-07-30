<?php

namespace MacroPlus\Tests;

use MacroPlus\Macros\Macro;

class ExampleMacro extends Macro
{
    public static string $name = "example";
    public static string $description = "";
    public static string $macroable = "";

    public static bool $registered = false;

    public static function handle(): \Closure
    {
        return function (...$args) {
            return "This Is Example";
        };
    }

    public static function booting() : void
    {

    }
    public static function booted() : void
    {

    }
}
