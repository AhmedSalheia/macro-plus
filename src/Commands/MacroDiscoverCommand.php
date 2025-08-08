<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use MacroPlus\Support\MacroManifest;

class MacroDiscoverCommand extends Command
{
    protected $signature = "macro:discover";
    protected $description = "Discover Packages and Generate IDE Helpers For MacroPlus";

    public function handle(MacroManifest $manifest) {
        $this->components->info('Discovering Macros In Packages');
        $manifest_data = $manifest->manifest;

        if (is_null($manifest_data)) {
            $manifest_data = $manifest->getManifestArray();
        }

        (new Collection($manifest_data))
            ->keys()
            ->each(fn ($description) => $this->components->task($description))
            ->whenNotEmpty(fn () => $this->newLine());
    }
}
