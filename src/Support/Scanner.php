<?php

namespace MacroPlus\Support;

use File;
use Illuminate\Support\Collection;
use MacroPlus\Macros\Macro;

class Scanner
{
    protected static ?array $app = null;

    public static function scan(array $paths = null, string $global_namespace = '', array $exclude = []): array
    {
        $paths = $paths ?? self::getPathsWithData();
        $macros = [];

        foreach ($paths as $package => $data) {
            if (is_array($data))
                $macros[$package] = array_merge(...array_values(array_map(
                    fn($path) => self::getMacrosInPath($path, $data['namespace'], $data['exclude']),
                    $data['path']
                )));
            else
                $macros[] = self::getMacrosInPath($data, $global_namespace, $exclude);
        }

        return $macros;
    }
    protected static function getMacrosInPath(string $path, string $global_namespace = '', array $exclude = []): array
    {
        return collect(\File::allFiles($path))
            ->filter(fn($file) => $file->getExtension() === 'php')
            ->map(fn ($macro_file) => self::getMacroClassname($macro_file, $global_namespace))
            ->filter(fn ($class_name) => !in_array($class_name, $exclude))
            ->filter()
            ->all();
    }
    protected static function getMacroClassname($macro_file, $global_namespace): string
    {
        $macro_name = trim($macro_file->getRelativePath().'\\'.\File::name($macro_file), '\\');
        $classname = trim(trim($global_namespace, '\\').'\\'.$macro_name, '\\');

        if (!(
            class_exists($classname) &&
            in_array(Macro::class, (array)class_parents($classname))
        ))
            return '';

        return $classname;
    }

    public static function getManifestArray(): array
    {
        return (new Collection(self::packages()))
            ->mapWithKeys(fn($package) => self::getPackageData($package))
            ->filter()
            ->prepend(self::getAppData(), 'App')
            ->all();
    }
    protected static function packages(): array
    {
        $packages = [];

        if (File::exists($path = packages_path() . '/composer/installed.json')) {
            $installed = json_decode(File::get($path), true);

            $packages = $installed['packages'] ?? $installed;
        }
        return $packages;
    }
    protected static function getPackageData($package): array
    {
        $paths = self::getMacroPaths($package);

        return (!empty($paths)) ? [
            $package['name'] => [
                'path' => $paths,
                'macros' => array_merge(...Scanner::scan($paths, self::getGlobalNamespace($package),self::getExclude($package))),
            ],
        ] : [];
    }
    protected static function getMacroPaths($package): array
    {
        return array_map(
            fn($path) => packages_path(
                $package['name'],
                DIRECTORY_SEPARATOR . str_replace(['\\', '/'], DIRECTORY_SEPARATOR, ltrim($path, '\\/')
                )
            ),
            $package['extra']['macro-plus']['path'] ?? []
        );
    }
    protected static function getGlobalNamespace($package): string
    {
        $global_namespace = array_filter(array_keys($package['autoload']['psr-4'] ?? []), fn($namespace) => !str_contains($namespace, 'Tests\\'));
        if (empty($global_namespace))
            return '';

        return $global_namespace[0] . 'Macros\\';
    }
    protected static function getExclude($package): array
    {
        return $package['extra']['macro-plus']['exclude'] ?? [];
    }
    protected static function getAppData(): array
    {
        $path = [config('macro-plus.app_macros_path', app_path('Macros'))];
        $macros = Scanner::scan($path,config('macro-plus.macros_namespace','App\\Macros\\'), config('macro-plus.exclude',[]));

        self::$app = self::$app ?? [
            'path' => $path,
            'macros' => array_merge(...$macros),
        ];
        return self::$app;
    }

    public static function getPaths(): array
    {
        return (new Collection(self::packages()))
            ->mapWithKeys(fn($package) => self::getMacroPaths($package))
            ->filter()
            ->mergeRecursive(self::getAppData()['path'])
            ->all();
    }
    public static function getPathsWithData(): array
    {
        return (new Collection(self::packages()))
            ->mapWithKeys(fn($package) => [$package['name'] => self::getPackagePathsWithData($package)])
            ->filter()
            ->prepend([
                'path' => [config('macro-plus.app_macros_path', app_path('Macros'))],
                'namespace' => config('macroplus.macros_namespace','App\\Macros\\'),
                'exclude' => config('macroplus.exclude',[])
            ],'App')
            ->all();
    }
    protected static function getPackagePathsWithData($package): array
    {
        $paths = self::getMacroPaths($package);
        return !empty($paths) ? [
            'path' => $paths,
            'namespace' => self::getGlobalNamespace($package),
            'exclude' => self::getExclude($package)
        ] : [];
    }
}
