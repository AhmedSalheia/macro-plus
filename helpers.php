<?php

if (!function_exists('macroplus_path'))
{
    function macroplus_path($path = ""): string
    {
        return clear_path(__DIR__);
    }
}

if (!function_exists('packages_path'))
{
    function packages_path($package = "", $path = ""): string
    {
        $return_path = base_path('vendor/');

        if ($package !== "")
            $return_path .= $package;

        if ($path !== "")
            $return_path .= $path;

        return clear_path($return_path);
    }
}

function clear_path($path) : string
{
    return str_replace(['\\','/'],DIRECTORY_SEPARATOR, trim($path, '\\/'));
}
