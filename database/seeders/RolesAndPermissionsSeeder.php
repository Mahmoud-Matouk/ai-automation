<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\Permission;
use App\Models\RoleModel;
use App\Models\PermissionModel;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (UserRole::cases() as $role) {
            app(RoleModel::class)->findOrCreate($role->value);
        }

        foreach (Permission::cases() as $permission) {
            app(PermissionModel::class)->findOrCreate($permission->value);
        }
    }
}
