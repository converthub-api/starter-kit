<?php

namespace App\Providers;

use App\Services\ConversionService;
use App\Services\FormatService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ConversionService::class, function ($app) {
            return new ConversionService();
        });

        $this->app->singleton(FormatService::class, function ($app) {
            return new FormatService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
