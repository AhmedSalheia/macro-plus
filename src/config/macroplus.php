<?php

return [
    "auto_generate_helpers" => true,

    "app_namespace" => "App\\Macros",
    "app_path" => app_path('Macros/'),

    "auto_register" => [
        \MacroPlus\Macros\Route\RouteEnvMacro::class
    ]
];
