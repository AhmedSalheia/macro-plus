<?php

namespace MacroPlus\Events;

use Illuminate\Support\Facades\Event;

class MacroRegistering extends Event
{
    public function __construct(
        public string $macro_class,
        public string $macroable_class,
        public string $name
    ) {

    }
}
