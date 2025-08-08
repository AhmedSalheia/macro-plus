<?php

return [
    "auto_generate_helpers" => true,

    "macros_namespace" => "App\\Macros",
    "macros_paths" => [
        app_path('Macros/')
    ],

    "auto_register" => [
        \MacroPlus\Macros\Route\RouteEnvMacro::class
    ]
];
