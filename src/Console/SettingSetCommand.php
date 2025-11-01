<?php

namespace Teknyo\SettingsManager\Console;

use Illuminate\Console\Command;
use Teknyo\SettingsManager\Facades\Setting;

class SettingSetCommand extends Command
{
    protected $signature = 'setting:set {key} {value}';
    protected $description = 'Set a setting value';

    public function handle()
    {
        $key = $this->argument('key');
        $value = $this->argument('value');
        
        // Try to decode JSON
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $value = $decoded;
        }
        
        Setting::set($key, $value);
        
        $this->info("Setting '{$key}' has been set successfully.");
    }
}