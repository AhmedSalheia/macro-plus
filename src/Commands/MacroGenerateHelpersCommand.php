<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use MacroPlus\Facade\Macro;

class MacroGenerateHelpersCommand extends Command
{
    protected $signature = "macro:generate-helpers";
    protected $description = "Generate IDE Helpers For Registered MacroPlus Macros";

    public function handle() {
        $this->line("Generating Macro Plus Helpers");

        Macro::generate();

        $this->info("Done Generating Helpers For Registered Macros. Enjoy!!");
    }
}
