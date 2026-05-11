<?php

namespace App\Providers;

use App\Models\OwnerProfile;
use App\Models\Setting;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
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
        //Grant full access and ignore ability checks for admin and superadmin
        Gate::before(function ($user, $ability) {
            $roles = ['Super Admin', 'Admin'];
            if (in_array($user->role->name, $roles)) {
                return true;
            }
        });

        $settings = Setting::first();
        $owner = OwnerProfile::first();

        View::share(compact('settings', 'owner'));
    }
}
