<?php

namespace Teknyo\SettingsManager\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed get(string $key, mixed $default = null)
 * @method static bool set(string $key, mixed $value)
 * @method static bool has(string $key)
 * @method static bool forget(string $key)
 * @method static array all()
 * @method static bool setMany(array $settings)
 * @method static bool forgetMany(array $keys)
 * @method static bool clear()
 */
class Setting extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'settings-manager';
    }
}