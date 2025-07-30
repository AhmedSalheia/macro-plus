<?php
namespace Tests\Feature;

use Illuminate\Support\Facades\Event;
use MacroPlus\Enums\Macroables;
use MacroPlus\Events\MacroRegistered;
use MacroPlus\Events\MacroSkipped;
use MacroPlus\MacroManager;
use MacroPlus\Tests\ExampleMacro;

beforeEach(function () {
    Event::fake();

    ExampleMacro::$macroable = Macroables::Str->value;
    ExampleMacro::$registered = false;
});

test('Register a macro and Dispatches Events', function () {
    MacroManager::register(ExampleMacro::class);

    Event::assertDispatched(MacroRegistered::class);
    Event::assertDispatched(MacroRegistered::class);
    Event::assertNotDispatched(MacroSkipped::class);

    expect(ExampleMacro::$registered)->toBeTrue()
        ->and(ExampleMacro::$macroable::hasMacro(ExampleMacro::$name))->toBeTrue();
});

test('Skips already registered macros', function () {
    ExampleMacro::$registered = true;

    MacroManager::register(ExampleMacro::class);

    Event::assertNotDispatched(MacroRegistered::class);
    Event::assertNotDispatched(MacroRegistered::class);
    Event::assertDispatched(MacroSkipped::class);

    expect(ExampleMacro::$registered)->toBeTrue();
});
