<?php

namespace Teknyo\SettingsManager\Repositories;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Teknyo\SettingsManager\Contracts\SettingsRepository;

class CachedRepository implements SettingsRepository
{
    protected SettingsRepository $repository;
    protected CacheRepository $cache;
    protected string $prefix;

    public function __construct(
        SettingsRepository $repository,
        CacheRepository $cache,
        string $prefix = 'settings'
    ) {
        $this->repository = $repository;
        $this->cache = $cache;
        $this->prefix = $prefix;
    }

    protected function cacheKey(string $key): string
    {
        return $this->prefix . '.' . $key;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->cache->remember(
            $this->cacheKey($key),
            3600,
            fn() => $this->repository->get($key, $default)
        );
    }

    public function set(string $key, mixed $value): bool
    {
        $result = $this->repository->set($key, $value);
        
        if ($result) {
            $this->cache->forget($this->cacheKey($key));
        }
        
        return $result;
    }

    public function has(string $key): bool
    {
        return $this->repository->has($key);
    }

    public function forget(string $key): bool
    {
        $result = $this->repository->forget($key);
        
        if ($result) {
            $this->cache->forget($this->cacheKey($key));
        }
        
        return $result;
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function setMany(array $settings): bool
    {
        $result = $this->repository->setMany($settings);
        
        if ($result) {
            foreach (array_keys($settings) as $key) {
                $this->cache->forget($this->cacheKey($key));
            }
        }
        
        return $result;
    }

    public function forgetMany(array $keys): bool
    {
        $result = $this->repository->forgetMany($keys);
        
        if ($result) {
            foreach ($keys as $key) {
                $this->cache->forget($this->cacheKey($key));
            }
        }
        
        return $result;
    }

    public function clear(): bool
    {
        $result = $this->repository->clear();
        
        if ($result) {
            $this->cache->flush();
        }
        
        return $result;
    }
}