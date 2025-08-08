<?php

namespace MacroPlus\Support;

use File;

class Scanner
{
    protected static array $packages_paths = [];
    protected static array $paths = [];

    public function __construct()
    {
    }

    public function scan()
    {
        $macros = [];

        // scan the app macros.
        if (File::exists(base_path('bootstrap/cache/macro-plus.php')))
            $macros = collect(app(MacroManifest::class)->manifest)->mapWithKeys(function ($package) {
                return $package['macros'];
            })->keys()->filter()->all();

        dd($macros);
    }
}
