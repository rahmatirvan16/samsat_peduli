<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Merge role 'bpka' into 'admin' — role bpka dihapus, user dipindah ke admin.
     */
    public function up(): void
    {
        // 1. Cari ID role bpka dan admin
        $bpkaRoleId = DB::table('roles')->where('name', 'bpka')->value('id');
        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');

        if ($bpkaRoleId && $adminRoleId) {
            // 2. Pindahkan semua user yang role-nya bpka ke admin
            // Hapus dulu jika user sudah punya role admin (hindari duplicate)
            $bpkaUserIds = DB::table('user_has_roles')->where('role_id', $bpkaRoleId)->pluck('user_id');
            foreach ($bpkaUserIds as $userId) {
                $alreadyAdmin = DB::table('user_has_roles')
                    ->where('user_id', $userId)
                    ->where('role_id', $adminRoleId)
                    ->exists();

                if (!$alreadyAdmin) {
                    DB::table('user_has_roles')
                        ->where('user_id', $userId)
                        ->where('role_id', $bpkaRoleId)
                        ->update(['role_id' => $adminRoleId]);
                } else {
                    DB::table('user_has_roles')
                        ->where('user_id', $userId)
                        ->where('role_id', $bpkaRoleId)
                        ->delete();
                }
            }

            // 3. Sinkronkan permissions: bpka permissions → admin permissions
            $bpkaPermIds = DB::table('role_has_permissions')->where('role_id', $bpkaRoleId)->pluck('permission_id');
            foreach ($bpkaPermIds as $permId) {
                $alreadyHas = DB::table('role_has_permissions')
                    ->where('role_id', $adminRoleId)
                    ->where('permission_id', $permId)
                    ->exists();

                if (!$alreadyHas) {
                    DB::table('role_has_permissions')->insert([
                        'role_id' => $adminRoleId,
                        'permission_id' => $permId,
                    ]);
                }
            }

            // 4. Hapus role bpka dari role_has_permissions
            DB::table('role_has_permissions')->where('role_id', $bpkaRoleId)->delete();

            // 5. Hapus role bpka
            DB::table('roles')->where('id', $bpkaRoleId)->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate bpka role
        DB::table('roles')->insert([
            'name' => 'bpka',
            'guard_name' => 'web',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
