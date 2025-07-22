<?php

namespace MacroPlus\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use MacroPlus\Enums\Macroables;

class MakeMacroCommand extends Command
{
    protected $signature = "make:macro {--route|-ro} {--request|-req} {--response|-res} {--str|-s} {--collection|-c} {--model|-m} {--query-builder|-qb} {name}";
    protected $description = "Generate a New Macro Class";
    public function handle() {
        // TODO:
    }
}
