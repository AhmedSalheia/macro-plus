<?php

namespace MacroPlus\Support;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\PackageManifest;
use Illuminate\Support\Collection;

class MacroManifest extends PackageManifest
{
    public function build(): void
    {
        $this->write(Scanner::getManifestArray());
    }

    public function macros(): array
    {
        return (new Collection($this->manifest()))->mapWithKeys(function ($package,$k) {
            return [$k => $package['macros']];
        })->all();
    }

    public function manifest(): array
    {
        return $this->getManifest();
    }
}
