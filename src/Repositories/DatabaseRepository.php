<?php
namespace Teknyo\SettingsManager\Repositories;

use Illuminate\Database\ConnectionInterface;
use Teknyo\SettingsManager\Contracts\SettingsRepository;

class DatabaseRepository implements SettingsRepository
{
    protected ConnectionInterface $connection;
    protected string $table;

    public function __construct(ConnectionInterface $connection, string $table)
    {
        $this->connection = $connection;
        $this->table = $table;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $setting = $this->connection->table($this->table)
            ->where('key', $key)
            ->first();

        if (!$setting) {
            return $default;
        }

        return $this->unserialize($setting->value);
    }

    public function set(string $key, mixed $value): bool
    {
        $serialized = $this->serialize($value);

        return $this->connection->table($this->table)->updateOrInsert(
            ['key' => $key],
            [
                'value' => $serialized,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function has(string $key): bool
    {
        return $this->connection->table($this->table)
            ->where('key', $key)
            ->exists();
    }

    public function forget(string $key): bool
    {
        return $this->connection->table($this->table)
            ->where('key', $key)
            ->delete() > 0;
    }

    public function all(): array
    {
        $settings = $this->connection->table($this->table)->get();
        
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting->key] = $this->unserialize($setting->value);
        }
        
        return $result;
    }

    public function setMany(array $settings): bool
    {
        $this->connection->beginTransaction();
        
        try {
            foreach ($settings as $key => $value) {
                $this->set($key, $value);
            }
            $this->connection->commit();
            return true;
        } catch (\Exception $e) {
            $this->connection->rollBack();
            return false;
        }
    }

    public function forgetMany(array $keys): bool
    {
        return $this->connection->table($this->table)
            ->whereIn('key', $keys)
            ->delete() > 0;
    }

    public function clear(): bool
    {
        return $this->connection->table($this->table)->truncate()??false;
    }

    protected function serialize(mixed $value): string
    {
        return json_encode($value);
    }

    protected function unserialize(string $value): mixed
    {
        return json_decode($value, true);
    }
}