<?php

namespace MacroPlus\Enums;

enum Macroables: \string
{
    case Route = \Illuminate\Routing\Route::class;
    case Request = \Illuminate\Http\Request::class;
    case Response = \Illuminate\Http\Response::class;
    case Str = \Illuminate\Support\Str::class;
    case Collection = \Illuminate\Support\Collection::class;
    case Model = \Illuminate\Database\Eloquent\Model::class;
    case QueryBuilder = \Illuminate\Database\Query\Builder::class;
}
