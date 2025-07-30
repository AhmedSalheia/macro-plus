<?php

namespace MacroPlus\Providers;

use Illuminate\Support\ServiceProvider;
use MacroPlus\Commands\MacroDiscoverCommand;
use MacroPlus\Commands\MacroGenerateHelpersCommand;
use MacroPlus\Commands\MacroListCommand;
use MacroPlus\Commands\MakeMacroCommand;
use MacroPlus\Facade\Macro;
use MacroPlus\MacroManager;

class MacroPlusServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('macroplus.manager', fn ($app) => new MacroManager());

        $this->mergeConfigFrom(__DIR__ . "/../config/macroplus.php", "macroplus");
    }

    public function boot()
    {
        $this->publishes([
            __DIR__ . "/../stubs" => base_path("stubs/MacroPlus")
        ],'stubs');
        $this->publishes([
            __DIR__ . "/../config/macroplus.php" => config_path("macroplus.php"),
        ]);

        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeMacroCommand::class,
                MacroListCommand::class,
                MacroGenerateHelpersCommand::class,
                MacroDiscoverCommand::class
            ]);
        }

        Macro::register(...config('macroplus.auto_register'));
    }
}
