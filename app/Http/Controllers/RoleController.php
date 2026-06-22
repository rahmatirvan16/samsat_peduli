<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Pengelompokkan modul permission (sama seperti sidebar menu).
     */
    private function getPermissionGroups($permissions)
    {
        $allGrouped = $permissions->groupBy(fn($p) => (string) Str::beforeLast($p->name, '-'));

        $groupDefs = [
            [
                'label' => 'Operasional',
                'description' => 'Verifikasi WP, pengajuan pajak, pembayaran & donasi, layanan',
                'modules' => ['wajib-pajak', 'pajak', 'pembayaran-donasi', 'donasi', 'kendaraan', 'jemput-antar'],
            ],
            [
                'label' => 'Laporan',
                'description' => 'Laporan & statistik',
                'modules' => ['laporan'],
            ],
            [
                'label' => 'Pengaturan',
                'description' => 'Data master & manajemen pengguna',
                'modules' => ['perusahaan', 'galeri-donasi', 'user', 'role', 'unit', 'jabatan', 'pegawai'],
            ],
            [
                'label' => 'Sistem',
                'description' => 'Notifikasi, log, backup, sampah',
                'modules' => ['notifikasi', 'activity-log', 'backup', 'trash'],
            ],
        ];

        $groups = [];
        $assigned = [];

        foreach ($groupDefs as $def) {
            $modules = [];
            foreach ($def['modules'] as $module) {
                if (isset($allGrouped[$module])) {
                    $modules[$module] = $allGrouped[$module];
                    $assigned[] = $module;
                }
            }
            if (!empty($modules)) {
                $groups[] = [
                    'label' => $def['label'],
                    'description' => $def['description'],
                    'modules' => $modules,
                ];
            }
        }

        // Modul yang belum terkategori
        $unassigned = $allGrouped->filter(fn($_, $key) => !in_array($key, $assigned));
        if ($unassigned->isNotEmpty()) {
            $groups[] = [
                'label' => 'Lainnya',
                'description' => 'Permission lainnya',
                'modules' => $unassigned->toArray(),
            ];
        }

        return $groups;
    }

    public function index()
    {
        $roles = Role::withCount('permissions')->withCount('users')->latest()->paginate(10);

        return view('role.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all();
        $groups = $this->getPermissionGroups($permissions);

        return view('role.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        if (!empty($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        }

        return redirect()->route('role.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function show(Role $role)
    {
        $role->load('permissions');

        return view('role.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $role->load('permissions');

        $permissions = Permission::all();
        $groups = $this->getPermissionGroups($permissions);
        $rolePermissionIds = $role->permissions->pluck('id')->toArray();

        return view('role.edit', compact('role', 'groups', 'rolePermissionIds'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $validated['name'],
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('role.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return back()->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh user.');
        }

        $role->delete();

        return redirect()->route('role.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
