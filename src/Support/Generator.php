<?php

namespace MacroPlus\Support;

use Exception;
use File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HigherOrderTapProxy;
use Laravel\SerializableClosure\Support\ReflectionClosure;
use MacroPlus\Macros\Macro;
use ReflectionParameter;

class Generator
{
    protected static array $helpers_generator = [];
    protected string $helpers_text = "";

    public function __construct(
        protected bool $force = false
    )
    {
    }

    public function generate(): void
    {
        $this->init_helpers_text();

        $content = trim("\<?php\n/** @noinspection all */\n\nnamespace Illuminate\Database\Eloquent {\n\n\tuse Illuminate\Support\HigherOrderTapProxy;\n\n\t/**\n\t* @method Model|HigherOrderTapProxy createOrRestore(array \$attributes = [], array \$values = [])\n\t* @method \$this onlyTrashed()\n\t* @method int restore()\n\t* @method Model|HigherOrderTapProxy restoreOrCreate(array \$attributes = [], array \$values = [])\n\t* @method \$this withTrashed(\$withTrashed = true)\n\t* @method \$this withoutTrashed()\n\t*/\n\tclass Builder {}\n}\n\nnamespace Illuminate\Http {\n\n\t/**\n\t* @method bool hasValidRelativeSignature()\n\t* @method bool hasValidRelativeSignatureWhileIgnoring(\$ignoreQuery = [])\n\t* @method bool hasValidSignatureWhileIgnoring(\$ignoreQuery = [], \$absolute = true)\n\t*/\n\tclass Request {}\n}\n\n",'\\');
        $redis = "namespace Illuminate\Redis {\n\n\t/**\n\t* @mixin \Illuminate\Redis\Connections\PhpRedisConnection\n\t* @mixin \Redis\n\t*/\n\tclass RedisManager {}\n}\n\n";

        foreach (self::$helpers_generator as $namespace_name => $namespace_definition)
        {
            $body = "namespace " . $namespace_name . " {\n\n";

            foreach (array_keys($namespace_definition) as $class) {
                $phpDoc = "\t/**\n\t* " . implode("\n\t* ", $namespace_definition[$class]) . "\n\t*/\n\n";
                $body .= $phpDoc . "\tclass ". $class ." {}\n";
            }
            $body .= "}\n\n";
            $content .= $body;
        }

        File::ensureDirectoryExists(packages_path("_laravel_idea"));
        if (md5($content) !== md5(File::get(packages_path("_laravel_idea") . "/_ide_helper_macro_static.php")))
        {
            File::put(packages_path("_laravel_idea") . "/_ide_helper_macro.php", $content . $redis);
            File::put(packages_path("_laravel_idea") . "/_ide_helper_macro_static.php", $content);
        }
    }
    private function init_helpers_text(): static
    {
        return $this;
    }

    public function addHelpersFor(Macro|string $macro_class): void
    {
        $handle = new ReflectionClosure($macro_class::handle());

        $function_name = $macro_class::$name;

        $fullClassName = explode('\\',$macro_class::$macroable);
        $class_name = array_pop($fullClassName);
        $namespace = implode('\\',$fullClassName);

        $return_type = $handle->hasReturnType() ? $handle->getReturnType()->getName() : "mixed";
        $params = $handle->getParameters() ?? [];

        $params = implode(', ', array_map(fn ($param) => self::rebuildArg($param), $params));

        if (!isset(self::$helpers_generator[$namespace]))
            self::$helpers_generator[$namespace] = [];
        if (!isset(self::$helpers_generator[$namespace][$class_name]))
            self::$helpers_generator[$namespace][$class_name] = [];
        if (!isset(self::$helpers_generator[$namespace][$class_name][$function_name]))
            self::$helpers_generator[$namespace][$class_name][$function_name] = "@method $return_type $function_name($params)";
    }
    private static function rebuildArg(ReflectionParameter $arg): string
    {
        $type = $arg->hasType() ? (string)$arg->getType() . " " : "";
        $name = ($arg->isVariadic()?"...":""). '$'.$arg->getName();
        $defaultValue = $arg->isDefaultValueAvailable() ? " = " . ($type=="string " ? '"':'') . $arg->getDefaultValue() . ($type=="string " ? '"':'') : "";

        return $type . $name . $defaultValue;
    }
}
