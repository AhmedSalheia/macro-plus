<?php

namespace MacroPlus;

use MacroPlus\Macros\Macro;

class MacroManager
{
    public static function register(string $macro_class,string ...$macro_classes): void
    {
        $macro_classes = [$macro_class, ...$macro_classes];

        foreach ($macro_classes as $macro_class) {
            self::register_class($macro_class);
        }
    }
    private static function register_class($macro_class): void
    {
        /** @var $macro Macro */

        $macro = new $macro_class();
        if ($macro::$registered)
            return;

        $macro::booting();

        $macro::register();

        $macro::booted();
    }
}
