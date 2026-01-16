<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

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
        // Inertia::share([
        //     'auth' => function () {
        //         $user = Auth::user();
        
        //         return [
        //             'user' => $user ? [
        //                 'id' => $user->id,
        //                 'name' => $user->name,
        //                 'email' => $user->email,
        //                 'roles' => method_exists($user, 'roles')
        //                     ? $user->roles->pluck('name')
        //                     : [],
        //             ] : null,
        //         ];
        //     },
        // ]);

        if (!app()->environment('local')) {
            URL::forceScheme('https');
        }

        //URL::forceScheme('https');

        Vite::prefetch(concurrency: 3);
    }
}
