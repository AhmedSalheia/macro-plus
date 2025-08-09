<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use MacroPlus\MacroManager;
use MacroPlus\Macros\Macro;
use MacroPlus\Support\MacroManifest;
use MacroPlus\Support\Scanner;

class MacroListCommand extends Command
{
    protected $signature = "macro:list {--cached}{--fresh}";
    protected $description = "List all discovered macros, cached by default and fresh if cache not found or specified";

    public function handle(MacroManifest $manifest) {
        $this->setVerbosity(1);
        $macros = [];

        if ($this->option('fresh'))
            $discovered_macros = Scanner::scan();

        elseif ($this->option('cached') || \File::exists($manifest->manifestPath))
        {
            if (!\File::exists($manifest->manifestPath))
            {
                $this->components->confirm('No Cache File Exists, Create One?');
                $this->call('macro:cache');
            }
            $discovered_macros = $manifest->macros();

        } else
            $discovered_macros = Scanner::scan();


        foreach ($discovered_macros as $package => $macro_list)
            /** @var Macro $macro */
            $macros[] = array_map(fn ($macro) => [$macro, $package , $macro::$macroable, $macro::$description, $macro::$registered], $macro_list);

        $this->table(['Class Name', 'Package','Target Macroable', 'Description', 'Registered'], array_merge(...$macros));
    }
}
