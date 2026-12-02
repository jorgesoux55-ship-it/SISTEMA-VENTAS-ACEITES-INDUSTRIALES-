<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('owner-only', fn (User $user) => $user->isOwner());
        Gate::define('manage-catalog', fn (User $user) => $user->isOwner());
        Gate::define('manage-users', fn (User $user) => $user->isOwner());
        Gate::define('view-costs', fn (User $user) => $user->isOwner());
        Gate::define('adjust-stock', fn (User $user) => $user->isOwner());
        Gate::define('cancel-operations', fn (User $user) => $user->isOwner());
    }
}
