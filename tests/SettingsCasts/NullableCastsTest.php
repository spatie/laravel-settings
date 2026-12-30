<?php

use Spatie\LaravelSettings\Migrations\SettingsBlueprint;
use Spatie\LaravelSettings\Migrations\SettingsMigrator;
use Spatie\LaravelSettings\Settings;
use Spatie\LaravelSettings\SettingsCasts\ArrayDataCast;
use Spatie\LaravelSettings\Tests\TestClasses\DummyData;
use Spatie\LaravelSettings\Tests\TestClasses\DummyStringEnum;

it('can save and retrieve null for data objects and arrays of casted values', function () {
    $settingsClass = new class extends Settings {
        public string $company;

        public ?DummyData $manager;

        /** @var \Spatie\LaravelSettings\Tests\TestClasses\DummyData[]|null */
        public ?array $members;

        public ?array $admins;

        /** @var \Spatie\LaravelSettings\Tests\TestClasses\DummyStringEnum[]|null */
        public ?array $states;

        public static function group(): string
        {
            return 'test_nullable';
        }

        public static function casts(): array
        {
            return [
                'admins' => ArrayDataCast::class . ':' . DummyData::class,
            ];
        }
    };

    resolve(SettingsMigrator::class)->inGroup('test_nullable', function (SettingsBlueprint $blueprint): void {
        $blueprint->add('company', 'Spatie');
        $blueprint->add('manager', null);
        $blueprint->add('members', null);
        $blueprint->add('admins', null);
        $blueprint->add('states', null);
    });

    $settings = resolve($settingsClass::class);

    expect($settings->company)->toBe('Spatie')
        ->and($settings->manager)->toBeNull()
        ->and($settings->members)->toBeNull()
        ->and($settings->admins)->toBeNull()
        ->and($settings->states)->toBeNull();

    $settings->manager = DummyData::from(['name' => 'Freek']);
    $settings->members = [DummyData::from(['name' => 'Ruben'])];
    $settings->admins = [DummyData::from(['name' => 'Brent'])];
    $settings->states = [DummyStringEnum::DRAFT];
    $settings->save();
    $settings->refresh();

    expect($settings->manager->name)->toBe('Freek')
        ->and($settings->members[0]->name)->toBe('Ruben')
        ->and($settings->admins[0]->name)->toBe('Brent')
        ->and($settings->states)->toBe([DummyStringEnum::DRAFT]);

    $settings->manager = null;
    $settings->members = null;
    $settings->admins = null;
    $settings->states = null;
    $settings->save();

    $this->assertDatabaseHasSetting('test_nullable.manager', null);
    $this->assertDatabaseHasSetting('test_nullable.members', null);
    $this->assertDatabaseHasSetting('test_nullable.admins', null);
    $this->assertDatabaseHasSetting('test_nullable.states', null);

    $settings->refresh();

    expect($settings->company)->toBe('Spatie')
        ->and($settings->manager)->toBeNull()
        ->and($settings->members)->toBeNull()
        ->and($settings->admins)->toBeNull()
        ->and($settings->states)->toBeNull();
});
