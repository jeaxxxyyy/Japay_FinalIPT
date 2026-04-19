<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\StatementOfAccount;
use App\Models\User;
use App\Observers\OrderObserver;
use App\Observers\StatementOfAccountObserver;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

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
        // Register model observers for audit logging
        StatementOfAccount::observe(StatementOfAccountObserver::class);
        Order::observe(OrderObserver::class);
        User::observe(UserObserver::class);

        Inertia::share([
            'auth' => fn () => [
                'user' => auth()->user() ? [
                    'id' => auth()->id(),
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                    'roles' => auth()->user()->roles->pluck('name')->values()->all(),
                ] : null,
            ],
            'flash' => fn () => [
                'message' => session('message'),
                'error' => session('error'),
            ],
        ]);
    }
}
