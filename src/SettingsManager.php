<?php

namespace Teknyo\SettingsManager;

use Teknyo\SettingsManager\Contracts\SettingsRepository;

class SettingsManager
{
    protected SettingsRepository $repository;

    public function __construct(SettingsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->repository->get($key, $default);
    }

    public function set(string $key, mixed $value): bool
    {
        return $this->repository->set($key, $value);
    }

    public function has(string $key): bool
    {
        return $this->repository->has($key);
    }

    public function forget(string $key): bool
    {
        return $this->repository->forget($key);
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function setMany(array $settings): bool
    {
        return $this->repository->setMany($settings);
    }

    public function forgetMany(array $keys): bool
    {
        return $this->repository->forgetMany($keys);
    }

    public function clear(): bool
    {
        return $this->repository->clear();
    }
}