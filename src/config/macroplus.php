<?php

return [
    "auto_generate_helpers" => true,

    "macros_namespace" => "App\\Macros",
    "macros_path" => app_path('Macros/'),

    "auto_register" => [
        \MacroPlus\Macros\Route\RouteEnvMacro::class
    ],
    "exclude" => [
        
    ]
];
