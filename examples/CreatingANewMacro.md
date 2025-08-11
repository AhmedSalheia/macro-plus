## Creating a New Macro:

to create a new macro we use `make:macro` as discussed in `ArtisanCommands.md` ...

let's do it!!

run:
```bash
php artisan make:macro StrMaskMiddle --macroable=Str
```

this will create a `StrMaskMiddleMacro` class in your app macros directory ...

now change the properties to the values we want, and add the handle returning a closure:

```php
<?php

namespace App\Macros;

use Illuminate\Support\Str;
use MacroPlus\Enums\Macroables;
use MacroPlus\Macros\Macro;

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

    public static function booting() : void {}
    public static function booted() : void {}
}
```

then let's register it:

```php

Macro::register(
    \App\Macros\StrMaskMiddleMacro::class
)
```
