<?php

namespace Teknyo\SettingsManager\Console;

use Illuminate\Console\Command;
use Teknyo\SettingsManager\Facades\Setting;

class SettingListCommand extends Command
{
    protected $signature = 'setting:list';
    protected $description = 'List all settings';

    public function handle()
    {
        $settings = Setting::all();
        
        if (empty($settings)) {
            $this->info('No settings found.');
            return;
        }
        
        $rows = [];
        foreach ($settings as $key => $value) {
            $rows[] = [$key, json_encode($value)];
        }
        
        $this->table(['Key', 'Value'], $rows);
    }
}