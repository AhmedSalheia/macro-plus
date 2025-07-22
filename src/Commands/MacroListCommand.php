<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use MacroPlus\MacroManager;
use MacroPlus\Macros\Macro;

class MacroListCommand extends Command
{
    protected $signature = "list:macros {group=all}";
    protected $description = "List all macros, if group was provided it will list only macros of that type";

    public function handle() {
        $group = $this->argument('group') === "all" ? '' : $this->argument('group');
        $macroPaths = [
            app_path('Macros/') . $group => config("macroplus.namespace", "App\\Macros"),
            base_path('vendor/ahmedsalheia/macro-plus/src/Macros/') . $group => "\MacroPlus\Macros"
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

                    $macros[] = [
                        $class_name,
                        $type,
                        $class::$name,
                        $class::$description
                    ];
                }
            }
        }

        $this->table(['Class Name', 'Type', "Injected Method", 'Description'], $macros);
    }
}
