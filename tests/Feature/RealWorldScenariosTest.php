<?php

namespace Teknyo\SettingsManager\Tests\Feature;

use Teknyo\SettingsManager\Facades\Setting;
use Teknyo\SettingsManager\Tests\TestCase;

class RealWorldScenariosTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate')->run();
    }

    /** @test */
    public function it_can_manage_application_settings()
    {
        Setting::setMany([
            'app_name' => 'My Application',
            'app_version' => '1.0.0',
            'timezone' => 'Asia/Colombo',
            'maintenance_mode' => false,
        ]);
        
        $this->assertEquals('My Application', Setting::get('app_name'));
        $this->assertEquals('Asia/Colombo', Setting::get('timezone'));
        $this->assertFalse(Setting::get('maintenance_mode'));
    }

    /** @test */
    public function it_can_manage_feature_flags()
    {
        Setting::set('features', [
            'new_dashboard' => true,
            'dark_mode' => true,
            'api_v2' => false,
            'beta_features' => false,
        ]);
        
        $features = Setting::get('features');
        
        $this->assertTrue($features['new_dashboard']);
        $this->assertFalse($features['api_v2']);
    }

    /** @test */
    public function it_can_manage_email_configuration()
    {
        Setting::set('email_config', [
            'driver' => 'smtp',
            'host' => 'smtp.mailtrap.io',
            'port' => 587,
            'username' => 'user@example.com',
            'from' => [
                'address' => 'noreply@example.com',
                'name' => 'My App',
            ],
        ]);
        
        $config = Setting::get('email_config');
        
        $this->assertEquals('smtp', $config['driver']);
        $this->assertEquals(587, $config['port']);
        $this->assertIsArray($config['from']);
    }

    /** @test */
    public function it_can_manage_per_user_settings()
    {
        $userId = 123;
        
        Setting::setMany([
            "user.{$userId}.theme" => 'dark',
            "user.{$userId}.language" => 'en',
            "user.{$userId}.notifications" => true,
        ]);
        
        $this->assertEquals('dark', Setting::get("user.{$userId}.theme"));
        $this->assertTrue(Setting::get("user.{$userId}.notifications"));
    }

    /** @test */
    public function it_handles_complex_nested_data()
    {
        $complexData = [
            'payments' => [
                'stripe' => [
                    'enabled' => true,
                    'public_key' => 'pk_test_xxx',
                    'webhooks' => ['payment.success', 'payment.failed'],
                ],
                'paypal' => [
                    'enabled' => false,
                    'client_id' => null,
                ],
            ],
            'currencies' => ['USD', 'EUR', 'GBP', 'LKR'],
            'tax_rates' => [
                'US' => 0.07,
                'UK' => 0.20,
                'LK' => 0.15,
            ],
        ];
        
        Setting::set('payment_config', $complexData);
        
        $retrieved = Setting::get('payment_config');
        
        $this->assertEquals($complexData, $retrieved);
        $this->assertTrue($retrieved['payments']['stripe']['enabled']);
        $this->assertCount(3, $retrieved['payments']['stripe']['webhooks']);
    }
}
