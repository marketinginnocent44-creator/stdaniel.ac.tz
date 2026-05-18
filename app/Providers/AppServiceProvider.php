<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Database\MySqlConnection;
use Illuminate\Database\Query\Builder;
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
        // Patch the MySQL connection's thread-count query so that php artisan db:show / db:table
        // does not crash on MySQL instances that lack performance_schema.session_status
        // (common on local XAMPP / WAMP installs).
        MySqlConnection::macro('threadCount', function () {
            try {
                return $this->selectOne('select variable_value as `Value` from performance_schema.session_status where variable_name = \'threads_connected\'')->Value ?? 0;
            } catch (\Throwable $e) {
                return 0;
            }
        });

        // Also patch any pre-compiled Builder that resolved the grammar early
        Builder::macro('threadCount', function () {
            try {
                return $this->connection->threadCount();
            } catch (\Throwable $e) {
                return 0;
            }
        });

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
