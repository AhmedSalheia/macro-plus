<?php

namespace MacroPlus;

use Illuminate\Support\Facades\Event;
use MacroPlus\Events\MacroRegistered;
use MacroPlus\Events\MacroRegistering;
use MacroPlus\Events\MacroSkipped;
use MacroPlus\Macros\Macro;
use MacroPlus\Support\Generator;
use MacroPlus\Support\MacroManifest;
use MacroPlus\Support\Scanner;

class MacroManager
{
    protected static Generator $generator;
    public static function register(string ...$macro_classes): void
    {
        self::$generator = self::$generator ?? new Generator();

        foreach ($macro_classes as $macro_class) {
            self::register_class($macro_class);
        }

        if (app()->environment() !== 'production' && config('macroplus.auto_generate_helpers'))
                self::$generator->generate();
    }

    private static function register_class(string $macro_class): void
    {
        /** @var $macro_class string|Macro */

        Event::dispatch(new MacroRegistering($macro_class, $macro_class::$macroable, $macro_class::$name));
        if (!$macro_class::$registered) {

            $macro_class::booting();
            $macro_class::register();
            $macro_class::booted();

            self::$generator->addHelpersFor($macro_class);

            Event::dispatch(new MacroRegistered($macro_class, $macro_class::$macroable, $macro_class::$name));
        } else
            Event::dispatch(new MacroSkipped($macro_class));
    }

    public static function generate(): void
    {
        self::$generator->generate();
    }
}
