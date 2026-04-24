<?php

namespace App\Support;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class AdminRbac
{
    public static function syncDefaults(): void
    {
        if (! Schema::hasTable('roles') || ! Schema::hasTable('permissions')) {
            return;
        }

        $roles = config('admin_rbac.default_roles', []);
        $permissions = config('admin_rbac.default_permissions', []);

        $superAdminRole = Role::updateOrCreate(
            ['slug' => $roles['super_admin']['slug'] ?? 'super-admin'],
            [
                'name' => $roles['super_admin']['name'] ?? 'Super Admin',
                'is_super_admin' => true,
            ]
        );

        $dashboardOnlyRole = Role::updateOrCreate(
            ['slug' => $roles['dashboard_only']['slug'] ?? 'dashboard-only'],
            [
                'name' => $roles['dashboard_only']['name'] ?? 'Dashboard Only',
                'is_super_admin' => false,
            ]
        );

        $permissionIds = [];

        foreach ($permissions as $permission) {
            $record = Permission::updateOrCreate(
                ['code' => $permission['code']],
                [
                    'name' => $permission['name'],
                    'module' => $permission['module'] ?? null,
                ]
            );

            $permissionIds[] = $record->id;
        }

        if (! empty($permissionIds)) {
            $superAdminRole->permissions()->syncWithoutDetaching(array_values(array_unique($permissionIds)));
        }

        $dashboardPermission = Permission::where('code', 'dashboard')->first();
        if ($dashboardPermission) {
            $dashboardOnlyRole->permissions()->syncWithoutDetaching([$dashboardPermission->id]);
        }
    }

    public static function assignDefaultRoleIfMissing(User $user): void
    {
        if (! Schema::hasTable('roles')) {
            return;
        }

        if ($user->roles()->exists()) {
            return;
        }

        $emailRoleMap = config('admin_rbac.email_role_map', []);
        $roleKey = $emailRoleMap[$user->email] ?? 'dashboard_only';

        $role = match ($roleKey) {
            'super_admin' => Role::where('slug', config('admin_rbac.default_roles.super_admin.slug', 'super-admin'))->first(),
            'dashboard_only' => Role::where('slug', config('admin_rbac.default_roles.dashboard_only.slug', 'dashboard-only'))->first(),
            default => null,
        };

        if ($role) {
            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}
