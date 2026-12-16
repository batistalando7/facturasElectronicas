<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{

    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    public function boot()
    {
        $this->registerPolicies();

       /*  // Gate para admins
        Gate::define('isAdmin', function (User $user) {
            return $user->role === 'admin';
        });

        // Gate para chefes de departamento
        Gate::define('isDepartmentHead', function (User $user) {
            return $user->role === 'departmentHead';
        });

        // Gate para funcionários comuns
        Gate::define('isEmployee', function (User $user) {
            return $user->role === 'employee';
        }); */
    }
}
