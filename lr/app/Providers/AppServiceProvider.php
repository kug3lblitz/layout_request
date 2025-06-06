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
        // Enable serialization of models with relationships for broadcasting
        if (method_exists(\Illuminate\Database\Eloquent\Model::class, 'preventLazyLoading')) {
            \Illuminate\Database\Eloquent\Model::preventLazyLoading();
        }
        
        // Make sure broadcasting works with Redis
        \Illuminate\Support\Facades\Broadcast::routes();
    }
}
