<?php

namespace MacroPlus\Support;

use Cache;
use Exception;
use File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HigherOrderTapProxy;
use Laravel\SerializableClosure\Support\ReflectionClosure;
use MacroPlus\Macros\Macro;
use ReflectionParameter;

class Generator
{
    protected static array $default_helpers = [
        "Illuminate\Database\Eloquent\Builder",
        "Illuminate\Http\Request",
        "Illuminate\Redis\RedisManager"
    ];
    protected static string $helpers_generator_header = "";
    protected static array $helpers_generator = [];
    protected static string $helpers_hash = "";

    public function __construct(
        protected bool $force = false
    )
    {

    }

    public function generate(): void
    {
        $text = trim("\<?php\n/** @noinspection all */\n\nnamespace Illuminate\Database\Eloquent {\n\n\tuse Illuminate\Support\HigherOrderTapProxy;\n\n\t/**\n\t* @method Model|HigherOrderTapProxy createOrRestore(array \$attributes = [], array \$values = [])\n\t* @method \$this onlyTrashed()\n\t* @method int restore()\n\t* @method Model|HigherOrderTapProxy restoreOrCreate(array \$attributes = [], array \$values = [])\n\t* @method \$this withTrashed(\$withTrashed = true)\n\t* @method \$this withoutTrashed()\n\t*/\n\tclass Builder {}\n}\n\nnamespace Illuminate\Http {\n\n\t/**\n\t* @method bool hasValidRelativeSignature()\n\t* @method bool hasValidRelativeSignatureWhileIgnoring(\$ignoreQuery = [])\n\t* @method bool hasValidSignatureWhileIgnoring(\$ignoreQuery = [], \$absolute = true)\n\t*/\n\tclass Request {}\n}\n\n",'\\');
        $redis = "namespace Illuminate\Redis {\n\n\t/**\n\t* @mixin \Illuminate\Redis\Connections\PhpRedisConnection\n\t* @mixin \Redis\n\t*/\n\tclass RedisManager {}\n}\n\n";
        $content = "";

        foreach (self::$helpers_generator as $classname => $helper)
        {
            $classname = explode('\\', $classname);
            $class = array_pop($classname);
            $namespace = implode('\\', $classname);

            $body = "namespace " . $namespace . " {\n\n\t";
            $phpDoc = "/**\n\t";

            foreach ($helper as $item) {
                if ($item['type'] == 'extra')
                    $body .= $item['content'] . "\n\n\t";
                elseif ($item['type'] == 'method')
                    $phpDoc .= "* ". $item['content'] . "\n\t";
            }

            $phpDoc .= "*/\n\n\t";
            $body .= $phpDoc;
            $body .= "class ".$class." {}\n}\n\n";
            $content .= $body;
        }

        $hash = md5(self::$helpers_generator_header . $text . $redis . $content);

        if ($hash !== md5(File::get(packages_path("_laravel_idea") . "/_ide_helper_macro.php")))
        {
            File::put(packages_path("_laravel_idea") . "/_ide_helper_macro.php", $text . $redis . $content);
            File::put(packages_path("_laravel_idea") . "/_ide_helper_macro_static.php", $text . $content);

            Cache::put('macroplus.helpers.header', self::$helpers_generator_header, now()->addDays(60));
            Cache::put('macroplus.helpers.hash', $hash, now()->addDays(60));
        }
    }
    public function addHelpersFor(Macro|string $macro_class): void
    {
        $handle = new ReflectionClosure($macro_class::handle());

        $function_name = $macro_class::$name;
        $return_type = $handle->hasReturnType() ? $handle->getReturnType()->getName() : "mixed";
        $args = $handle->getParameters() ?? [];

        $args = implode(', ', array_map(fn ($arg) => self::rebuildArg($arg), $args));

        if (!isset(self::$helpers_generator[$macro_class::$macroable][$function_name]))
            self::$helpers_generator[$macro_class::$macroable][$function_name] = ["type" => "method", "content" => "@method $return_type $function_name($args)"];
    }
    private static function rebuildArg(ReflectionParameter $arg): string
    {
        $type = $arg->hasType() ? (string)$arg->getType() . " " : "";
        $name = ($arg->isVariadic()?"...":""). '$'.$arg->getName();
        $defaultValue = $arg->isDefaultValueAvailable() ? " = " . ($type=="string " ? '"':'') . $arg->getDefaultValue() . ($type=="string " ? '"':'') : "";

        return $type . $name . $defaultValue;
    }
}
