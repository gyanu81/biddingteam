<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];
    public function boot()
    {
        $this->registerPolicies();
        $this->registerGatePolicies();
    }
    public function registerGatePolicies()
    {
        Gate::before(function ($user, $ability) {
            if ($user->isSuperAdmin()) {
                return true;
            }
        });
        $permissions=Permission::all()->pluck('key');
        foreach ($permissions as $permission)
        {
            Gate::define($permission, function ($user) use ($permission) {
                return $user->hasAccess([$permission]);
            });
        }
    }
}
