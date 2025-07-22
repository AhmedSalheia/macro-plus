<?php

namespace MacroPlus\Macros;

use Illuminate\Support\Facades\Event;
use MacroPlus\Events\MacroRegistered;
use MacroPlus\Events\MacroRegistering;
use MacroPlus\Events\MacroSkipped;

abstract class Macro
{
    protected string $name;
    protected string $desciption;
    protected string $macroable;

    public static bool $registered = false;

    abstract public function handle(): \Closure;

    public function register(): void
    {
        if (!static::$registered) {
            Event::dispatch(MacroRegistering::class);

            $this->macroable::macro($this->name, $this->handle());
            static::$registered = true;

            Event::dispatch(MacroRegistered::class);
        } else
            \Event::dispatch(new MacroSkipped(self::class));
    }

}
