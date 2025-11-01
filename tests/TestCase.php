<?php

namespace Teknyo\SettingsManager\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Teknyo\SettingsManager\SettingsManagerServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    protected function getPackageProviders($app)
    {
        return [
            SettingsManagerServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app)
    {
        return [
            'Setting' => \Teknyo\SettingsManager\Facades\Setting::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Setup default database to use sqlite :memory:
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);

        // Setup settings config
        $app['config']->set('settings.driver', 'database');
        $app['config']->set('settings.cache.enabled', false);
    }
}