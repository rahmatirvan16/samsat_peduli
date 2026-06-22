<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $modules = ['unit', 'jabatan', 'pegawai'];
        $actions = ['create', 'read', 'update', 'delete', 'restore', 'force-delete'];
        $now = now();

        $newPermissionIds = [];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $permissionName = "{$module}-{$action}";

                $exists = DB::table('permissions')->where('name', $permissionName)->exists();
                if ($exists) {
                    continue;
                }

                $id = DB::table('permissions')->insertGetId([
                    'name' => $permissionName,
                    'guard_name' => 'web',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $newPermissionIds[] = $id;
            }
        }

        // Assign all new permissions to super-admin and admin
        foreach (['super-admin', 'admin'] as $roleName) {
            $role = DB::table('roles')->where('name', $roleName)->first();
            if (! $role) {
                continue;
            }

            foreach ($newPermissionIds as $permissionId) {
                DB::table('role_has_permissions')->insertOrIgnore([
                    'role_id' => $role->id,
                    'permission_id' => $permissionId,
                ]);
            }
        }
    }

    public function down(): void
    {
        $modules = ['unit', 'jabatan', 'pegawai'];
        $actions = ['create', 'read', 'update', 'delete', 'restore', 'force-delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $permissionName = "{$module}-{$action}";

                $permission = DB::table('permissions')->where('name', $permissionName)->first();
                if ($permission) {
                    DB::table('role_has_permissions')->where('permission_id', $permission->id)->delete();
                    DB::table('permissions')->where('id', $permission->id)->delete();
                }
            }
        }
    }
};
