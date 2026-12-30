<?php

namespace App\Providers;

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
        // Keep this site's cookies to its own folder. With every site on one host, cookies for "/"
        // are sent to all of them and together grow past the size Apache accepts (400 Bad Request).
        config(['session.path' => request()->getBasePath() ?: '/']);
    }
}
