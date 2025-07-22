<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use MacroPlus\MacroManager;

class MacroListCommand extends Command
{
    protected $name = "list:macros {group=all}";
    protected $description = "List all macros, if group was provided it will list only macros of that type";

    public function handle() {
        $group = $this->hasArgument('group') ? $this->argument('group') : '';
        $macroPaths = [
            app_path('Macros') => config("macroplus.namespace", "App\\Macros"),
            base_path('vendor/ahmedsalheia/macro-plus/src/Macros') => "\MacroPlus\Macros"
        ];
        $macros = [];

        foreach ($macroPaths as $path => $namespace)
        {
            if (\File::exists($path)) {
                $files = \File::allFiles($path);
                foreach ($files as $file) {
                    $name = $file->getFilenameWithoutExtension();
                    if ($name === 'Macro') // skip the abstract macro
                        continue;

                    $description = '';
                    $type = explode('\\', $file->getRelativePath())[0];
                    $class_name = $namespace . '\\' . $file->getRelativePath() . '\\' . $name;

                    $macros[] = [
                        $name,
                        $type,
                        $class_name::$desciption
                    ];
                }
            }
        }

        $this->table(['Name', 'Type', 'Description'], $macros);
    }
}
