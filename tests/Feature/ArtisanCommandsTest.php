<?php

namespace Teknyo\SettingsManager\Tests\Feature;

use Teknyo\SettingsManager\Facades\Setting;
use Teknyo\SettingsManager\Tests\TestCase;

class ArtisanCommandsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate')->run();
    }

    /** @test */
    public function it_can_set_setting_via_command()
    {
        $this->artisan('setting:set', ['key' => 'cmd_test', 'value' => 'cmd_value'])
            ->expectsOutput("Setting 'cmd_test' has been set successfully.")
            ->assertExitCode(0);
        
        $this->assertEquals('cmd_value', Setting::get('cmd_test'));
    }

    /** @test */
    public function it_can_set_json_value_via_command()
    {
        $this->artisan('setting:set', [
            'key' => 'json_test',
            'value' => '{"foo":"bar","num":123}'
        ])->assertExitCode(0);
        
        $value = Setting::get('json_test');
        $this->assertEquals(['foo' => 'bar', 'num' => 123], $value);
    }

    /** @test */
    public function it_can_get_setting_via_command()
    {
        Setting::set('get_test', 'test_value');
        
        $this->artisan('setting:get', ['key' => 'get_test'])
            ->expectsOutput("Value for 'get_test': \"test_value\"")
            ->assertExitCode(0);
    }

    /** @test */
    public function it_can_get_setting_with_default_via_command()
    {
        $this->artisan('setting:get', [
            'key' => 'non_existent',
            '--default' => 'default_value'
        ])->expectsOutput("Value for 'non_existent': \"default_value\"")
        ->assertExitCode(0);
    }

    /** @test */
    public function it_can_list_settings_via_command()
    {
        Setting::set('list_key1', 'value1');
        Setting::set('list_key2', 'value2');
        
        $this->artisan('setting:list')
            ->assertExitCode(0);
    }

    /** @test */
    public function it_can_clear_settings_via_command()
    {
        Setting::set('clear_key1', 'value1');
        Setting::set('clear_key2', 'value2');
        
        $this->artisan('setting:clear', ['--force' => true])
            ->expectsOutput('All settings have been cleared.')
            ->assertExitCode(0);
        
        $this->assertEmpty(Setting::all());
    }
}