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
        if (class_exists('\OpenAI\Client')) {
            $this->app->singleton(\OpenAI\Client::class, function ($app) {
                return \OpenAI::client(config('services.openai.api_key'));
            });
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
