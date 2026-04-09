<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Automatically load helpers.php
        if (file_exists(app_path('Helpers/helpers.php'))) {
            require_once app_path('Helpers/helpers.php');
        }

        // You can register other service bindings here
        // $this->app->bind(SomeInterface::class, SomeImplementation::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Example: Share global data with all views
        View::composer('*', function ($view) {
            // You can share active user count, site settings, etc.
            $view->with('activeUserCount', \App\Models\User::where('last_activity', '>=', now()->subMinutes(5))->count());
        });

        // You can add macros, custom validation rules, etc.
        // Example: Custom string macro
        // \Illuminate\Support\Str::macro('short', function ($string, $length = 50) {
        //     return strlen($string) > $length ? substr($string, 0, $length) . '...' : $string;
        // });
    }
}