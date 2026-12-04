<?php

namespace App\Providers;

use App\Models\Cita;
use App\Policies\CitaPolicy;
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
        Gate::policy(Cita::class, CitaPolicy::class);
        Gate::define('manageUsers', fn ($user): bool => $user->role === \App\Models\User::ROLE_ADMIN);
    }
}
