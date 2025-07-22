<?php

namespace MacroPlus\Events;

use Illuminate\Support\Facades\Event;

class MacroSkipped extends Event
{
    public function __construct(
        public string $macro_class
    ) {

    }
}
