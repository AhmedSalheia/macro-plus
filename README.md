# MacroPlus
A Laravel package to register, discover, organize, and manage Macros in projects.

## Features
- Macros are written as objects/classes instead of closures.
- Auto-discover macros across app and packages.
- easy registering macros at any point of the project.
- Caching for faster performance using `macro:cache` command.
- support for discovering, listing, and caching commands.
- auto-generate ide helpers for injected macros  which provides better development experience.
---
## Installation:
```bash
composer require ahmedsalheia/macro-plus
```
---
## Config:
```bash
php artisan vendir:publish --tag=macro-plus-config
```

then in `config/macro-plus.php`:
```php
<?php

return [
    "auto_generate_helpers" => true,

    "app" => [
        'path' => app_path('Macros/'),
        'namespace' => "App\\Macros"
    ],

    "auto_register" => [
        ...
    ],

    "exclude" => [
        ...
    ]
];
```
- `auto_generate_helpers`: (`bool`) generate ide helpers automatically on the first macro registering if it's not already generated and the environment is not `production`.
- `app.path`: (`string`) app macros directory path, default to `app/Macros`.
- `app.namespace`: (`string`) app macros namespace, default to `APP\Macros`.
- `auto_register`: (`array<string>`) an array of macro class names to auto register during app boot.
- `exclude`: (`array<string>`) an array of macro class names to exclude from discovery and caching.
---
## `MacroPlus\MacroManager`:
This is the macro manager, used for registering, unregistering and managing the package dependencies. It has a Facade to use with laravel `MacroPlus\Facade\Macro`.
- `::register(...$macro_classes)`: to register provided macros.
- `::generate()`: invokes the generator to generate ide helpers.
---
## Usage:
```php
use MacroPlus\Facade\Macro;

// register macros
Macro::register(
    \MacroPlus\Macros\Route\RouteEnvMacro::class,
    \MacroPlus\Macros\Str\StrMaskMiddleMacro::class
);

// then using them
Route::get('/', fn () => view('welcome'))->env('local', 'testing');
Route::get('/try/str', fn () => Str::maskMiddle("Ahmed Salheia", "-", 1, 1))
```
---
## Events:
the macro registering process could trigger three events:
- `MacroRegistering`: triggers when the `MacroManager` starts registering the macro.
- `MacroRegistered`: triggers when the `MacroManager` finishes the registering process successfully.
- `MacroSkipped`: triggers when the macro is already registered and something is trying to register it again.
---
## Macro Class Stub:
```php
<?php

namespace MacroPlus\Macros\Route;

use MacroPlus\Macros\Macro;

class RouteEnvMacro extends Macro
{
    public static string $name = "env";
    public static string $description = "Assign Specific Env For A Route, Prevent The Route From Being Registered In Other Envs";
    public static string $macroable = \Illuminate\Routing\Route::class;

    public static bool $registered = false;

    public static function handle(): \Closure
    {
        return function (string ...$envs)
        {
            ...
        };
    }

    public static function booting(): void
    {
        ...
    }
    public static function booted(): void
    {
        ...
    }
}

```
- `name`: (`string`) The name of the macro, also the function name that will be used on the macroable class.
- `description`: (`string`) a brief description of the usage of the macro.
- `macroable`: (`string|class_name`) the class name of the laravel object that implements `Macroable` (accepts macros), it's the class we're extending with the function.
- `handle`: (returns `Clouser`) The closure that will be used for the handling.
- `booting`: (`void`) a lifecycle function that is triggered when booting before macro registering starts.
- `booted`: (`void`) a lifecycle function that is triggered after macro registering ends.
---
## How To Mark Packages For Macro Auto Discovery:
if you're a package developer that's looking to add MacroPlus to your project and want the Package to discover it you should add
```json
{
  ...
  "extra": {
    "laravel": {
      ...
    },
    "macro-plus": {
      "path": [
        // Your Macro Paths Here
      ],
      "exclude": [
        // Excluded Macro Classes Here
      ]
    }
  },
  ...
}
```
---
## Artisan Commands:
- `macro:discover`: auto discover macros in packages and the app.
- `macro:generate-helpers`: generate ide helpers for registered macros.
- `macro::list`: list all discovered macros, from `--cached` or `--fresh`.
- `macro:cache`: caches the macros in a manifest file in `bootstrap/cache` file.
- `macro:clesr`: clears cache file.
- `make:macro`: create a new macro on the app macro path.
---
## Testing:
- using `pestphp` for testing, inside a laravel project run:
```bash
./vendor/bin/pest
```
or
```bash
php artisan test
```
---
## Future Vision:
- [ ] Turn The Macro Class to a full object mode making the handle method of the class act like the macro closure.
- [ ] Web Interface to discover, list, global register/unregister, cache and clear macros.
- [ ] Extend The Package with a `Macro Store` that devs can upload their Macros to and others can download, comment, rate and write feedback.
- [ ] Macro Versioning.
- [ ] Make Macro Registration Cache and Make the App check the cache logic (for example RouteEnvMacro should be registered and be respected by route:cache).

---
## Contributing:

PRs are always welcome! Please submit issues for bugs/ideas.

---
## License:
MIT License

Copyright (c) 2024 Ahmed Salheia

---
## ☕ Support The Developer:
If you found MacroPlus helpful, consider buying me a coffee to support ongoing development:

[Support Me On Ko-fi.](https://ko-fi.com)

Your Support means a lot and helps keep the projects growing!