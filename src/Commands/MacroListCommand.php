<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use MacroPlus\MacroManager;
use MacroPlus\Macros\Macro;

class MacroListCommand extends Command
{
    protected $signature = "macro:list {group=all}";
    protected $description = "List all macros, if group was provided it will list only macros of that type";

    public function handle() {
        MacroManager::scan();
        $group = $this->argument('group') === "all" ? '' : ucfirst($this->argument('group'));
        $macroPaths = [
            config("macroplus.macros_path", app_path('Macros/')) => config("macroplus.macros_namespace", "App\\Macros")
        ];
        $macros = [];

        foreach ($macroPaths as $path => $namespace)
        {
            if (\File::exists($path)) {
                $files = \File::allFiles($path);
                foreach ($files as $file) {

                    $class_name = $file->getFilenameWithoutExtension();
                    if ($class_name === 'Macro') // skip the abstract macro
                        continue;

                    $type = explode('\\', $file->getRelativePath())[0];
                    /** @var Macro $class */
                    $class = $namespace . '\\' . $file->getRelativePath() . '\\' . $class_name;

                    if ($group !== '' && $group !== 'Registered' && $group !== $type)
                        continue;
                    elseif ($group === 'Registered' && !$class::$registered)
                        continue;

                    $macros[] = [
                        $class_name,
                        $type,
                        $class::$name,
                        $class::$description,
                        $class::$registered ? "Yes" : "No"
                    ];
                }
            }
        }

        $this->table(['Class Name', 'Type', "Injected Method", 'Description', 'Registered'], $macros);
    }
}
