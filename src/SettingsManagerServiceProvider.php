<?php

namespace Teknyo\SettingsManager;

use Illuminate\Support\ServiceProvider;

class SettingsManagerServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/settings-manager.php', 'settings-manager');

        $this->app->singleton('settings-manager', function ($app) {
            $driver = config('settings-manager.driver', 'database');
            $cache = config('settings-manager.cache.enabled', true);

            $repository = match ($driver) {
                'json' => new Repositories\JsonRepository(
                    storage_path(config('settings-manager.json.path', 'settings.json'))
                ),
                default => new Repositories\DatabaseRepository(
                    $app['db']->connection(config('settings-manager.database.connection')),
                    config('settings-manager.database.table', 'settings_managers')
                ),
            };

            if ($cache) {
                $repository = new Repositories\CachedRepository(
                    $repository,
                    $app['cache']->store(config('settings-manager.cache.store')),
                    config('settings-manager.cache.prefix', 'settings_managers')
                );
            }

            return new SettingsManager($repository);
        });
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/settings-manager.php' => config_path('settings-manager.php'),
            ], 'settings-config');

            $this->publishes([
                __DIR__ . '/../database/migrations/' => database_path('migrations'),
            ], 'settings-migrations');

            $this->commands([
                Console\SettingGetCommand::class,
                Console\SettingSetCommand::class,
                Console\SettingListCommand::class,
                Console\SettingClearCommand::class,
            ]);
        }
    }
}
