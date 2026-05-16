<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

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
        // Share settings with public views and staff sidebar/topbar
        View::composer(['college.*', 'staff.partials.sidebar', 'staff.partials.topbar'], function ($view) {
            if (!$view->offsetExists('settings') || !is_array($view->settings)) {
                $settings = Setting::all()->pluck('value', 'key')->toArray();
                $view->with('settings', $settings);
            }

            // Always share windowStatus with college views
            $windowStatus = Setting::where('key', 'registration_window_open')->first()->value ?? 'closed';
            $view->with('windowStatus', $windowStatus);
        });
    }
}
