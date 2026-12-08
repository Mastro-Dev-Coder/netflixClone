<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        try {
            if (DB::connection()->getPdo()) {
                if (Schema::hasTable('settings')) {
                    $settings = Setting::all(['key', 'value']);
                    foreach ($settings as $setting) {
                        if ($setting->key == 'site_name') {
                            Config::set('app.name', $setting->value);
                        }
                        Config::set('settings.' . $setting->key, $setting->value);
                    }
                }
            }
        } catch (\Exception $e) {
        }
    }
}
