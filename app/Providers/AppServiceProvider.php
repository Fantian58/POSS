<?php

namespace App\Providers;

use App\Models\WebSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        // Share web settings (store info) with all views.
        View::composer('*', function ($view) {
            $settings = cache()->remember('web_settings_singleton', 60, function () {
                return WebSetting::getOrDefault();
            });

            $view->with('webSettings', $settings);
        });
    }
}
