<?php

$macro = new \MacroPlus\Macros\Route\RouteEnvMacro();

test("macros should extend the MacroPlus\Macros\Macro abstract class", function () use ($macro) {
    expect($macro::class)->toExtend(\MacroPlus\Macros\Macro::class);
});

test('Handle method must return closure', function () use ($macro) {
    expect($macro::handle())->toBeCallable();
});
