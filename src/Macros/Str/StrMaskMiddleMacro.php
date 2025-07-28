<?php

namespace MacroPlus\Macros\Str;

use Illuminate\Support\Str;
use MacroPlus\Enums\Macroables;
use MacroPlus\Macros\Macro;

/**
 * @inject_class \Illuminate\Support\Str
 * @method maskMiddle(string $value, string $mask = "*", int $showFromStart = 2, int $showFromEnd = 2)
 * */

class StrMaskMiddleMacro extends Macro
{
    public static string $name = "maskMiddle";
    public static string $description = "Mask the middle of a string with the given mask (default: *)";
    public static string $macroable = Macroables::Str->value;

    public static bool $registered = false;

    public static function handle(): \Closure
    {
        return function (string $value, string $mask = "*", int $showFromStart = 2, int $showFromEnd = 2) {
            $domain = '';
            if (Str::contains($value, '@'))
                [$name, $domain] = explode('@', $value);
            else
                $name = $value;

            $masked = Str::mask($name, $mask, $showFromStart, strlen($name) - $showFromStart - $showFromEnd);

            if ($domain !== '')
            {
                $masked .= '@';
                $masked .= collect(explode('.', $domain))->map(function ($name) use ($mask, $showFromStart, $showFromEnd) {
                    return Str::mask($name, $mask, $showFromStart, strlen($name) - $showFromStart - $showFromEnd);
                })->implode('.');
            }

            return $masked;
        };
    }

    public static function booting() : void
    {

    }
    public static function booted() : void
    {

    }
}
