<?php

namespace EveBuyback;

use Seat\Services\AbstractSeatPlugin;

class BuybackServiceProvider extends AbstractSeatPlugin
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/buyback.php', 'buyback');
        $this->mergeConfigFrom(__DIR__ . '/../config/buyback.sidebar.php', 'package.sidebar');

        $this->app->singleton(Services\JaniceClient::class, function ($app) {
            return new Services\JaniceClient(
                $app['http'],
                config('buyback.janice.base_url'),
                config('buyback.janice.api_key'),
                (int) config('buyback.janice.timeout', 20)
            );
        });
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'buyback');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        $this->publishes([
            __DIR__ . '/../config/buyback.php' => config_path('buyback.php'),
        ], 'buyback-config');
    }
}
