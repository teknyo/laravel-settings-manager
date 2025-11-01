<?php

namespace Teknyo\SettingsManager\Repositories;

use Teknyo\SettingsManager\Contracts\SettingsRepository;

class JsonRepository implements SettingsRepository
{
    protected string $path;
    protected array $settings = [];
    protected bool $loaded = false;

    public function __construct(string $path)
    {
        $this->path = $path;
    }

    protected function load(): void
    {
        if ($this->loaded) {
            return;
        }

        if (file_exists($this->path)) {
            $contents = file_get_contents($this->path);
            $this->settings = json_decode($contents, true) ?? [];
        }

        $this->loaded = true;
    }

    protected function save(): bool
    {
        $dir = dirname($this->path);
        
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return file_put_contents(
            $this->path,
            json_encode($this->settings, JSON_PRETTY_PRINT)
        ) !== false;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $this->load();
        return $this->settings[$key] ?? $default;
    }

    public function set(string $key, mixed $value): bool
    {
        $this->load();
        $this->settings[$key] = $value;
        return $this->save();
    }

    public function has(string $key): bool
    {
        $this->load();
        return array_key_exists($key, $this->settings);
    }

    public function forget(string $key): bool
    {
        $this->load();
        
        if (!array_key_exists($key, $this->settings)) {
            return false;
        }

        unset($this->settings[$key]);
        return $this->save();
    }

    public function all(): array
    {
        $this->load();
        return $this->settings;
    }

    public function setMany(array $settings): bool
    {
        $this->load();
        $this->settings = array_merge($this->settings, $settings);
        return $this->save();
    }

    public function forgetMany(array $keys): bool
    {
        $this->load();
        
        foreach ($keys as $key) {
            unset($this->settings[$key]);
        }
        
        return $this->save();
    }

    public function clear(): bool
    {
        $this->settings = [];
        return $this->save();
    }
}