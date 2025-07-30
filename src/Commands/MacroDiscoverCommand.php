<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;

class MacroDiscoverCommand extends Command
{
    protected $signature = "macro:discover";
    protected $description = "Discover Packages and Generate IDE Helpers For MacroPlus";

    public function handle() {
        // TODO: add the discover logic (parse composer.json for [extra][macro-plus][paths]
    }
}
