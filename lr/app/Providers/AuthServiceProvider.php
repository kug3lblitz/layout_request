<?php

namespace App\Providers;

use App\Models\LayoutRequest;
use App\Policies\LayoutRequestPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
        LayoutRequest::class => LayoutRequestPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Manually register the password broker manager
        $this->app->singleton('auth.password', function ($app) {
            return new \Illuminate\Auth\Passwords\PasswordBrokerManager($app);
        });
    }
}