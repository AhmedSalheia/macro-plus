<?php

return [
    "auto_generate_helpers" => true,

    "app" => [
        'path' => app_path('Macros/'),
        'namespace' => "App\\Macros"
    ],

    "auto_register" => [
        \MacroPlus\Macros\Route\RouteEnvMacro::class
    ],

    "exclude" => [
        
    ]
];
