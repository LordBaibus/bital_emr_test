<?php

namespace App\Providers;

use Illuminate\support\Facades\Gate;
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
        Gate::before(function ($user, $ability) {
            $roles = ['Super Admin', 'Admin'];
            if (in_array($user->role->name, $roles)) {
                return true;
            }
        });
    }
}
