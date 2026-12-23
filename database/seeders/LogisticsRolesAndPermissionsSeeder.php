<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Services\Logistics\LogisticsPermissions;

class LogisticsRolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (LogisticsPermissions::ALL as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        foreach (LogisticsPermissions::ROLES as $roleName) {
            // Only create roles that do not already exist; reuse existing ones.
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $matrix = LogisticsPermissions::matrix();
        foreach ($matrix as $roleName => $permissions) {
            $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();
            if (! $role) {
                continue;
            }
            $role->givePermissionTo($permissions);
        }
    }
}