<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use MacroPlus\Enums\Macroables;

class MakeMacroCommand extends Command
{
    protected $signature = "make:macro {--macroable=Route} {name}";
    protected $description = "Generate a New Macro Class";

    public function handle() {
        // get class name from the command
        $class_name = $name = Str::studly($this->argument('name'));
        $macroable_option = $this->option('macroable') !== 'qb' ? $this->option('macroable') : "QueryBuilder";
        $macroable = Macroables::get($macroable_option);

        if (!str_starts_with($class_name, $macroable->name))
            $class_name = $macroable->name . $class_name;
        if (!str_ends_with($class_name, 'Macro'))
            $class_name .= 'Macro';

        $stub_path = base_path('stubs/macroplus/macro.stub');
        if(!file_exists($stub_path))
            $stub_path = __DIR__.'/../stubs/macro.stub';

        $stub = file_get_contents($stub_path);
        $stub = str_replace(
            ["{{ namespace }}", "{{ class }}", "{{ name }}", "{{ macroable }}"],
            [
                config("macroplus.namespace", "App\\Macros") . '\\' . $macroable->name,
                $class_name,
                strtolower($name),
                $macroable->value
            ],
            $stub
        );

        // insure the Macros Folder exists
        $fs = new Filesystem();
        $fs->ensureDirectoryExists(app_path("Macros"));
        $fs->ensureDirectoryExists(app_path("Macros/" . $macroable->name));

        $path = app_path('Macros'. DIRECTORY_SEPARATOR . $macroable->name . DIRECTORY_SEPARATOR . $class_name . '.php');
        file_put_contents($path, $stub);
        $this->info("Macro Class [$class_name] created successfully on [$path].");
    }
}
