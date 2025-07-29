<?php

namespace MacroPlus;

use MacroPlus\Macros\Macro;

class MacroManager
{
    public static function register(string ...$macro_classes): void
    {
        foreach ($macro_classes as $macro_class) {
            self::register_class($macro_class);
        }
    }
    private static function register_class(string $macro_class): void
    {
        /** @var $macro_class Macro */

        if ($macro_class::$registered)
            return;

        $macro_class::booting();

        $macro_class::register();

        $macro_class::booted();
    }
}
