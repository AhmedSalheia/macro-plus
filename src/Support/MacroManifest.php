<?php

namespace MacroPlus\Support;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\PackageManifest;
use Illuminate\Support\Collection;

class MacroManifest extends PackageManifest
{
    public function __construct(Filesystem $files, $basePath, $manifestPath)
    {
        parent::__construct($files, $basePath, $manifestPath);
        $this->getManifest();
    }

    public function build(): void
    {
        $packages = [];
        $app = [
            'path' => $this->getAppMacroPaths(),
            'macros' => $this->getMacros($this->getAppMacroPaths(), config('macro-plus.macros_namespace', 'App\\Macros\\')),
        ];

        if ($this->files->exists($path = $this->vendorPath.'/composer/installed.json')) {
            $installed = json_decode($this->files->get($path), true);

            $packages = $installed['packages'] ?? $installed;
        }

        $this->write((new Collection($packages))->mapWithKeys(function ($package) {
            $paths = $this->getMacroPaths($package);
            $global_namespace = $this->getGlobalNamespace($package);

            return (! empty($paths)) ? [
                $this->format($package['name']) => [
                    'path' => $paths,
                    'macros' => $this->getMacros($paths, $global_namespace, $package['extra']['macro-plus']['exclude'] ?? []),
                ],
            ] : [];
        })->prepend($app, 'App')->filter()->all());
        $this->getManifest();
    }

    private function getMacroPaths($package): array
    {
        return array_map(
            fn ($path) => packages_path(
                $package['name'],
                DIRECTORY_SEPARATOR.str_replace(['\\', '/'], DIRECTORY_SEPARATOR, ltrim($path, '\\/')
                )
            ),
            $package['extra']['macro-plus']['path'] ?? []
        );
    }

    private function getGlobalNamespace($package): string
    {
        $global_namespace = array_filter(array_keys($package['autoload']['psr-4'] ?? []), fn ($namespace) => ! str_contains($namespace, 'Tests\\'));
        if (empty($global_namespace))
            return '';

        return $global_namespace[0].'Macros\\';
    }

    private function getAppMacroPaths(): array
    {
        return (array) config('macro-plus.macro_paths', app_path('Macros'));
    }

    private function getMacros(array $paths, string $global_namespace = '', array $exclude = []): array
    {
        $macros = [];
        foreach ($paths as $path) {
            $macros[] = collect(\File::allFiles($path))
                ->mapWithKeys(function ($macro_file) use ($global_namespace, $exclude) {
                    $macro_name = trim($macro_file->getRelativePath().'\\'.\File::name($macro_file), '\\');
                    $FQCN = trim($global_namespace, '\\').'\\'.$macro_name;

                    return (! in_array($FQCN, $exclude)) ? [
                        $FQCN => $this->format($macro_file->getRealPath()),
                    ] : [];
                })->filter()->all();
        }

        return array_merge(...$macros);
    }
}
