<?php

namespace MacroPlus\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use MacroPlus\Support\MacroManifest;

class MacroClearCommand extends Command
{
    protected $signature = "macro:clear";
    protected $description = "Clear Cached Macros Manifest File";

    public function handle(MacroManifest $manifest) {
        $this->components->info('Clearing Cached Macros');

        try {
            if (!unlink($manifest->manifestPath))
                $this->components->error("Can't Clear Cached Macros Manifest");
        } catch (Exception $e) {
            //pass
        }

        $this->components->success('Cleared Cached Macros');
    }
}
