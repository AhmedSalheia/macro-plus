<?php

namespace MacroPlus\Macros\QueryBuilder;

use Illuminate\Database\Query\Builder;
use MacroPlus\Macros\Macro;

/**
 * @inject @class \Illuminate\Database\Query\Builder
 * @inject @method whereLike(array | string $columns, string $value)
 * */

class QueryBuilderWhereColsLikeMacro extends Macro
{
    public static string $name = "whereColsLike";
    public static string $description = "add or where like constrain to columns";
    public static string $macroable = \Illuminate\Database\Query\Builder::class;

    public static bool $registered = false;

    public static function handle(): \Closure
    {
        return function (array | string $columns, string $value) {
            /** @var Builder $this */

            if (is_string($columns))
                $columns = [$columns];

            $this->where(function ($query) use ($columns, $value) {
                foreach ($columns as $column) {
                    $query->orWhere($column, 'LIKE', "%{$value}%");
                }
            });
            return $this;
        };
    }

    public static function booting() : void
    {

    }
    public static function booted() : void
    {

    }
}
