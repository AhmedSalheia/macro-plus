<?php

if (!function_exists('macroplus_path'))
{
    function macroplus_path($path = ""): string
    {
        return __DIR__;
    }
}

if (!function_exists('packages_path'))
{
    function packages_path($package = "", $path = ""): string
    {
        $return_path = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR;

        if ($package !== "")
            $return_path .= implode(DIRECTORY_SEPARATOR, explode("/", $package)) . DIRECTORY_SEPARATOR;

        if ($path !== "")
            $return_path .= $path;

        return $return_path;
    }
}
