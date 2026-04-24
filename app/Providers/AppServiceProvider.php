<?php

namespace App\Providers;

use App\Models\User;
use App\Support\AdminRbac;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        AdminRbac::syncDefaults();

        Gate::before(function (User $user) {
            return $user->isSuperAdmin() ? true : null;
        });

        foreach (config('admin_rbac.default_permissions', []) as $permission) {
            Gate::define($permission['code'], function (User $user) use ($permission) {
                return $user->hasPermission($permission['code']);
            });
        }

        View::composer('layouts.admin', function ($view) {
            $activeUsers = collect();

            if (Schema::hasTable('sessions')) {
                $activeUsers = User::query()
                    ->select('users.id', 'users.name', 'users.email', DB::raw('MAX(sessions.last_activity) as last_activity'))
                    ->join('sessions', 'sessions.user_id', '=', 'users.id')
                    ->groupBy('users.id', 'users.name', 'users.email')
                    ->orderByDesc('last_activity')
                    ->get();
            }

            $view->with('activeUsers', $activeUsers);
        });
    }
}
