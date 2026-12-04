<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;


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

        // Define uma regra de autorização para permitir o acesso à área administrativa
        // Somente usuários com is_admin igual a true terão permissão.
        Gate::define('access-admin', function (User $user) {
            return $user->is_admin;
        });
    }
}
