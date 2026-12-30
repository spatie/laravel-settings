<?php

namespace Spatie\LaravelSettings\SettingsCasts;

use Spatie\LaravelData\Data;

class ArrayDataCast implements SettingsCast
{
    protected DataCast $cast;

    public function __construct(?string $type, bool|string $validate = false)
    {
        $this->cast = new DataCast($type, $validate);
    }

    /**
     * @param array<array>|null $payload
     *
     * @return Data[]|null
     */
    public function get($payload): ?array
    {
        if ($payload === null) {
            return null;
        }

        return array_map(
            fn ($data) => $this->cast->get($data),
            $payload
        );
    }

    /**
     * @param array<array|Data>|null $payload
     *
     * @return array<array>|null
     */
    public function set($payload): ?array
    {
        if ($payload === null) {
            return null;
        }

        return array_map(
            fn ($data) => $this->cast->set($data),
            $payload
        );
    }
}
