<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;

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
        // Redirect authenticated users from the login page to their role dashboard
        RedirectIfAuthenticated::redirectUsing(function (Request $request) {
            $user = auth()->user();

            // If there is no authenticated user, return to the public home page.
            if (! $user) {
                return '/';
            }

            switch ($user->role) {
                case 'admin':
                    return route('admin.dashboard');
                case 'agent':
                    return route('agent.dashboard');
                case 'client':
                    return route('client.dashboard');
                default:
                    return '/';
            }
        });
    }
}
