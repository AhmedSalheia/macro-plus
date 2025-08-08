<?php

namespace MacroPlus\Enums;

enum Macroables: string
{
    case Route = \Illuminate\Routing\Router::class;
    case Request = \Illuminate\Http\Request::class;
    case Response = \Illuminate\Http\Response::class;
    case Str = \Illuminate\Support\Str::class;
    case Collection = \Illuminate\Support\Collection::class;
    case Model = \Illuminate\Database\Eloquent\Model::class;
    case QueryBuilder = \Illuminate\Database\Query\Builder::class;

    public static function get($option) : Macroables
    {
        $macroables = array_filter(self::cases(), fn ($macroable) => $macroable->name === ucfirst($option));
        if (empty($macroables))
            throw new \Exception("{$option} is not a valid macroable class");
        return array_shift($macroables);
    }
}
