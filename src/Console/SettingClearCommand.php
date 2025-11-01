<?php

namespace Teknyo\SettingsManager\Console;

use Illuminate\Console\Command;
use Teknyo\SettingsManager\Facades\Setting;

class SettingClearCommand extends Command
{
    protected $signature = 'setting:clear {--force}';
    protected $description = 'Clear all settings';

    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('Are you sure you want to clear all settings?')) {
                return;
            }
        }
        
        Setting::clear();
        
        $this->info('All settings have been cleared.');
    }
}