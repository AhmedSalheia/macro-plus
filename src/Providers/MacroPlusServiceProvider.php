<?php

namespace MacroPlus\Providers;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\ServiceProvider;
use MacroPlus\Commands\MacroCacheCommand;
use MacroPlus\Commands\MacroClearCommand;
use MacroPlus\Commands\MacroDiscoverCommand;
use MacroPlus\Commands\MacroGenerateHelpersCommand;
use MacroPlus\Commands\MacroListCommand;
use MacroPlus\Commands\MakeMacroCommand;
use MacroPlus\Facade\Macro;
use MacroPlus\MacroManager;
use MacroPlus\Support\MacroManifest;

class MacroPlusServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('macroplus.manager', fn ($app) => new MacroManager());
        $this->app->singleton(MacroManifest::class, fn () => new MacroManifest(
            new Filesystem(), $this->app->basePath(), base_path('bootstrap/cache/macro-plus.php')
        ));

        $this->mergeConfigFrom(__DIR__ . "/../config/macroplus.php", "macroplus");
    }

    public function boot()
    {
        $this->publishes([
            __DIR__ . "/../stubs" => base_path("stubs/MacroPlus")
        ],'macro-plus.stubs');
        $this->publishes([
            __DIR__ . "/../config/macroplus.php" => config_path("macroplus.php"),
        ]);

        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeMacroCommand::class,
                MacroListCommand::class,
                MacroGenerateHelpersCommand::class,
                MacroDiscoverCommand::class,
                MacroCacheCommand::class,
                MacroClearCommand::class
            ]);
        }

        Macro::register(...config('macroplus.auto_register'));
    }
}
