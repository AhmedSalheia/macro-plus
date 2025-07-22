<?php

namespace MacroPlus\Facade;

use Illuminate\Support\Facades\Facade;

class Macro extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'macroplus.manager';
    }
}
