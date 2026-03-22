<?php
// app/Providers/AuthServiceProvider.php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('penilai', function ($user) {
            return $user->role === 'penilai' || $user->role === 'admin';
        });

        Gate::define('guru', function ($user) {
            return $user->role === 'guru' || $user->role === 'admin';
        });
    }
}
