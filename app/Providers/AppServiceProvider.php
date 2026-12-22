<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view): void {
            static $settings = null;

            if ($settings === null) {
                $defaults = [
                    'site_name' => 'MGMP Informatika & KKA SMK Kabupaten Mojokerto',
                    'site_tagline' => 'Wadah kolaborasi, inovasi, dan berbagi perangkat ajar Guru Informatika & KKA SMK se-Kabupaten Mojokerto.',
                    'secretariat_address' => 'Kabupaten Mojokerto, Jawa Timur',
                    'contact_email' => 'sekretariat@tikka-moker.org',
                    'whatsapp_group_url' => '',
                    'site_logo' => '',
                    'hero_banner' => '',
                ];

                try {
                    if (Schema::hasTable('settings')) {
                        $stored = Cache::remember('site.settings', now()->addMinutes(10), function () {
                            return Setting::pluck('value', 'key')->all();
                        });
                        $settings = array_merge($defaults, array_filter($stored, fn ($v) => $v !== null));
                    } else {
                        $settings = $defaults;
                    }
                } catch (\Throwable) {
                    $settings = $defaults;
                }
            }

            $view->with('siteSettings', $settings);
        });
    }
}
