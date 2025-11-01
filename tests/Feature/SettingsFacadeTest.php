<?php

namespace Teknyo\SettingsManager\Tests\Feature;

use Teknyo\SettingsManager\Facades\Setting;
use Teknyo\SettingsManager\Tests\TestCase;

class SettingsFacadeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate')->run();
    }

    /** @test */
    public function it_can_use_facade_to_set_and_get_settings()
    {
        Setting::set('facade_test', 'facade_value');
        
        $this->assertEquals('facade_value', Setting::get('facade_test'));
    }

    /** @test */
    public function it_can_use_facade_for_all_operations()
    {
        Setting::set('key1', 'value1');
        Setting::setMany(['key2' => 'value2', 'key3' => 'value3']);
        
        $this->assertTrue(Setting::has('key1'));
        $this->assertIsArray(Setting::all());
        $this->assertCount(3, Setting::all());
        
        Setting::forget('key1');
        $this->assertFalse(Setting::has('key1'));
        
        Setting::forgetMany(['key2', 'key3']);
        $this->assertEmpty(Setting::all());
    }
}