<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use MacroPlus\Support\MacroManifest;
use MacroPlus\Support\Scanner;

class MacroDiscoverCommand extends Command
{
    protected $signature = "macro:discover";
    protected $description = "Discover Packages For MacroPlus";

    public function handle(MacroManifest $manifest) {
        $this->components->info('Discovering Macros In Packages');
        $manifest_data = $manifest->manifest;

        if (is_null($manifest_data)) {
            $manifest_data = Scanner::getManifestArray();
        }

        (new Collection($manifest_data))
            ->keys()
            ->each(fn ($description) => $this->components->task($description))
            ->whenNotEmpty(fn () => $this->newLine());
    }
}
