<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use Spatie\LaravelSettings\Settings;
use Spatie\LaravelSettings\Tests\TestClasses\DummySimpleSettings;

it('returns settings values through Laravel JSON response paths', function (string $responseType): void {
    $values = [
        'text' => 'A "quoted" value with a \\ slash and İstanbul',
        'enabled' => false,
        'count' => 0,
        'nested' => ['items' => [1, 'two'], 'empty' => []],
        'optional' => null,
    ];

    $settings = new class($values) extends Settings {
        public string $text;

        public bool $enabled;

        public int $count;

        public array $nested;

        public ?string $optional;

        public static function group(): string
        {
            return 'http_response';
        }
    };

    Route::get('/settings-response', function () use ($responseType, $settings) {
        return match ($responseType) {
            'array' => $settings->toArray(),
            'jsonable' => new JsonResponse($settings),
            'responsable' => $settings,
        };
    });

    $this->getJson('/settings-response')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json')
        ->assertExactJson($values)
        ->assertJsonPath('enabled', false)
        ->assertJsonPath('count', 0)
        ->assertJsonPath('optional', null);
})->with(['array', 'jsonable', 'responsable']);

it('loads settings returned directly from a route', function (): void {
    $this->migrateDummySimpleSettings('Nina Simone', 'Feeling Good');

    Route::get('/settings-response', fn () => resolve(DummySimpleSettings::class));

    $this->getJson('/settings-response')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json')
        ->assertExactJson([
            'name' => 'Nina Simone',
            'description' => 'Feeling Good',
        ]);
});

it('preserves custom JSON serialization when settings are returned from a route', function (): void {
    $values = ['name' => 'Nina Simone', 'description' => 'Feeling Good'];

    $settings = new class($values) extends DummySimpleSettings {
        public function toJson($options = 0): string
        {
            return json_encode(['data' => $this->toArray()], $options);
        }
    };

    Route::get('/settings-response', fn () => $settings);

    $this->getJson('/settings-response')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json')
        ->assertExactJson(['data' => $values]);
});
