<?php

namespace Teknyo\SettingsManager\Contracts;

interface SettingsRepository
{
    public function get(string $key, mixed $default = null): mixed;
    public function set(string $key, mixed $value): bool;
    public function has(string $key): bool;
    public function forget(string $key): bool;
    public function all(): array;
    public function setMany(array $settings): bool;
    public function forgetMany(array $keys): bool;
    public function clear(): bool;
}