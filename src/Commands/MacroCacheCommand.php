<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use MacroPlus\Support\MacroManifest;

class MacroCacheCommand extends Command
{
    protected $signature = "macro:cache";
    protected $description = "Cache Macros Manifest File";

    public function handle(MacroManifest $manifest) {
        $this->components->info('Caching Macros In Packages');

        if (\File::exists($manifest->manifestPath)) {
            $confirm = $this->components->confirm('Cache File Already Exists, Renew It?', false);
            if (!$confirm) {
                $this->components->warn('Aborting');
                exit();
            }
        }

        $manifest->build();
        $manifest_data = $manifest->manifest();

        (new Collection($manifest_data))
            ->keys()
            ->each(fn ($description) => $this->components->task($description))
            ->whenNotEmpty(fn () => $this->newLine());
    }
}
