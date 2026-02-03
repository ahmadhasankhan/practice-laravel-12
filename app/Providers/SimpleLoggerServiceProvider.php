<?php

namespace App\Providers;

use App\Services\SimpleLogger;
use Illuminate\Support\ServiceProvider;

class SimpleLoggerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('simpleLogger', function ($app) {
            return new SimpleLogger();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //\Log::debug("Simple Logger has been bootstrapped");
    }
}
