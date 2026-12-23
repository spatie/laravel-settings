<?php

use Spatie\LaravelSettings\Migrations\SettingsMigrator;
use Spatie\LaravelSettings\Settings;
use Spatie\LaravelSettings\SettingsCasts\EnumCast;
use Spatie\LaravelSettings\Tests\TestClasses\DummyIntEnum;
use Spatie\LaravelSettings\Tests\TestClasses\DummyStringEnum;
use Spatie\LaravelSettings\Tests\TestClasses\DummyUnitEnum;
use Spatie\LaravelSettings\Tests\TestClasses\OtherDummyStringEnum;

it('round trips values from the configured enum', function (string $enum, UnitEnum $value, string|int $stored) {
    $cast = new EnumCast($enum);

    expect($cast->set($value))->toBe($stored)
        ->and($cast->get($stored))->toBe($value);
})->with([
    [DummyStringEnum::class, DummyStringEnum::DRAFT, 'draft'],
    [DummyIntEnum::class, DummyIntEnum::ONE, 1],
    [DummyUnitEnum::class, DummyUnitEnum::X, 'X'],
]);

it('preserves null enum values', function (string $enum) {
    $cast = new EnumCast($enum);

    expect($cast->set(null))->toBeNull()
        ->and($cast->get(null))->toBeNull();
})->with([
    DummyStringEnum::class,
    DummyIntEnum::class,
    DummyUnitEnum::class,
]);

it('rejects values from a different enum before serialization', function (string $enum, UnitEnum $value) {
    expect(fn () => (new EnumCast($enum))->set($value))
        ->toThrow(Exception::class, 'Invalid enum');
})->with([
    [DummyStringEnum::class, DummyIntEnum::ONE],
    [DummyStringEnum::class, OtherDummyStringEnum::UNKNOWN],
    [DummyStringEnum::class, OtherDummyStringEnum::DRAFT],
    [DummyIntEnum::class, DummyStringEnum::DRAFT],
    [DummyUnitEnum::class, DummyStringEnum::DRAFT],
]);

it('rejects an incompatible enum array without replacing stored settings', function (OtherDummyStringEnum $invalid) {
    $settings = new class extends Settings {
        /** @var \Spatie\LaravelSettings\Tests\TestClasses\DummyStringEnum[] */
        public array $states;

        public static function group(): string
        {
            return 'enum_array';
        }
    };

    resolve(SettingsMigrator::class)->add('enum_array.states', ['first' => 'draft']);

    expect($settings->states)->toBe(['first' => DummyStringEnum::DRAFT]);

    $settings->states = ['first' => DummyStringEnum::PUBLISHED];
    $settings->save();

    $settings->states = ['first' => DummyStringEnum::ARCHIVED, 'second' => $invalid];

    expect(fn () => $settings->save())->toThrow(Exception::class, 'Invalid enum');

    $this->assertDatabaseHasSetting('enum_array.states', ['first' => 'published']);

    $fresh = new ($settings::class)();

    expect($fresh->states)->toBe(['first' => DummyStringEnum::PUBLISHED]);
})->with([
    OtherDummyStringEnum::UNKNOWN,
    OtherDummyStringEnum::DRAFT,
]);
