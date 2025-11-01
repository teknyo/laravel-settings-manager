<?php

namespace Teknyo\SettingsManager\Console;

use Illuminate\Console\Command;
use Teknyo\SettingsManager\Facades\Setting;

class SettingGetCommand extends Command
{
    protected $signature = 'setting:get {key} {--default=}';
    protected $description = 'Get a setting value';

    public function handle()
    {
        $key = $this->argument('key');
        $default = $this->option('default');
        
        $value = Setting::get($key, $default);
        
        $this->info("Value for '{$key}': " . json_encode($value));
    }
}