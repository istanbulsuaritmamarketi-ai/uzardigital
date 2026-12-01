<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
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
        Vite::createAssetPathsUsing(function ($path, $secure = null) {
            return '/'.ltrim($path, '/');
        });

        $siteMode = config('app.site_mode', 'service');

        // Share settings globally to all views
        if (Schema::hasTable('settings')) {
            $settings = Setting::all()->pluck('value', 'key')->toArray();

            // Eğer telefon veya whatsapp boş veya 555 dummy ise gerçek numarayı ata
            if (empty($settings['phone']) || str_contains($settings['phone'], '555 55 55') || str_contains($settings['phone'], '0850')) {
                $settings['phone'] = '0212 909 42 10';
            }
            if (empty($settings['whatsapp']) || str_contains($settings['whatsapp'], '5555555')) {
                $settings['whatsapp'] = '905321112233';
            }

            $themeKey = $settings['theme_preset'] ?? config('app.theme', 'indigo');
            $themePalette = config("theme.palettes.{$themeKey}", config('theme.palettes.indigo'));

            View::share('siteSettings', $settings);
            View::share('siteMode', $siteMode);
            View::share('currentTheme', $themePalette);
            View::share('currentThemeKey', $themeKey);
        } else {
            $themeKey = config('app.theme', 'indigo');
            $themePalette = config("theme.palettes.{$themeKey}", config('theme.palettes.indigo'));

            View::share('siteMode', $siteMode);
            View::share('currentTheme', $themePalette);
            View::share('currentThemeKey', $themeKey);
        }

        if ($rootUrl = config('app.url')) {
            URL::forceRootUrl($rootUrl);
        }

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::define('manage-users', function ($user) {
            return in_array($user->role, ['superadmin', 'admin']);
        });
    }
}
