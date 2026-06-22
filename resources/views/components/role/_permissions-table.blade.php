@props(['groups', 'checkedIds' => []])

@php
    $checkedIds = array_map('intval', (array) $checkedIds);
    $actions = ['create', 'read', 'update', 'delete', 'restore', 'force-delete'];
    $actionLabels = [
        'create' => 'Create',
        'read' => 'Read',
        'update' => 'Update',
        'delete' => 'Delete',
        'restore' => 'Restore',
        'force-delete' => 'Force Del.',
    ];

    // Helper: ambil property dari object atau array
    $getVal = fn($item, $key) => is_array($item) ? ($item[$key] ?? null) : ($item->$key ?? null);
@endphp

<div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr style="border-bottom: 1px solid var(--c-border, #e5e7eb); background: rgba(0,0,0,0.03);">
                <th style="text-align:left; padding: 10px 16px; font-weight:500; font-size:12px; color: #6b7280; min-width:180px;">Modul</th>
                @foreach($actions as $action)
                    <th style="text-align:center; padding: 10px 8px; font-weight:500; font-size:12px; color: #6b7280; white-space:nowrap;">{{ $actionLabels[$action] }}</th>
                @endforeach
                <th style="text-align:center; padding: 10px 8px; font-weight:500; font-size:12px; color: #6b7280; width:40px;">All</th>
            </tr>
        </thead>
        <tbody>
            @foreach($groups as $group)
                {{-- Group Header --}}
                <tr style="border-bottom: 1px solid #e5e7eb; background: #f0f4ff;">
                    <td colspan="{{ count($actions) + 2 }}" style="padding: 10px 16px;">
                        <span style="font-size:13px; font-weight:600; color: #1e3a8a;">{{ $group['label'] }}</span>
                        <span style="font-size:11px; color: #93a3b8; margin-left: 8px;">{{ $group['description'] }}</span>
                    </td>
                </tr>

                {{-- Module Rows --}}
                @foreach($group['modules'] as $module => $modulePermissions)
                    @php
                        $permsByAction = [];
                        foreach ($actions as $action) {
                            $permName = $module . '-' . $action;
                            $perm = collect($modulePermissions)->first(fn($p) => $getVal($p, 'name') === $permName);
                            $permsByAction[$action] = $perm;
                        }
                    @endphp
                    <tr style="border-bottom: 1px solid #e5e7eb;" onmouseover="this.style.background='rgba(0,0,0,0.02)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 10px 16px 10px 44px; font-size:13px; color: #374151;">
                            @php
                                $moduleLabels = [
                                    'wajib-pajak' => 'Verifikasi WP',
                                    'kendaraan' => 'Data Kendaraan',
                                    'pajak' => 'Pengajuan Pajak',
                                    'donasi' => 'Donasi CSR',
                                    'pembayaran-donasi' => 'Pembayaran & Donasi',
                                    'jemput-antar' => 'Jemput / Antar',
                                    'laporan' => 'Laporan',
                                    'perusahaan' => 'Perusahaan',
                                    'galeri-donasi' => 'Galeri Donasi',
                                    'unit' => 'Unit',
                                    'jabatan' => 'Jabatan',
                                    'pegawai' => 'Pegawai',
                                    'user' => 'User',
                                    'role' => 'Role',
                                    'notifikasi' => 'Notifikasi',
                                    'activity-log' => 'Activity Log',
                                    'backup' => 'Backup DB',
                                    'trash' => 'Sampah',
                                ];
                                $moduleLabel = $moduleLabels[$module] ?? Str::title(str_replace('-', ' ', $module));
                            @endphp
                            {{ $moduleLabel }}
                        </td>
                        @foreach($actions as $action)
                            @php
                                $perm = $permsByAction[$action] ?? null;
                                $permId = $perm ? $getVal($perm, 'id') : null;
                                $permName = $perm ? $getVal($perm, 'name') : null;
                            @endphp
                            <td style="text-align:center; padding: 10px 8px;">
                                @if($perm)
                                    <label style="display:inline-flex; align-items:center; justify-content:center; cursor:pointer;" title="{{ $permName }}">
                                        <input type="checkbox"
                                               name="permissions[]"
                                               value="{{ $permId }}"
                                               data-module="{{ $module }}"
                                               class="module-permission"
                                               style="width:16px; height:16px; cursor:pointer;"
                                               {{ in_array((int) $permId, $checkedIds) ? 'checked' : '' }}>
                                    </label>
                                @else
                                    <span style="color: rgba(0,0,0,0.15);">—</span>
                                @endif
                            </td>
                        @endforeach
                        <td style="text-align:center; padding: 10px 8px;">
                            <label style="display:inline-flex; align-items:center; justify-content:center; cursor:pointer;" title="Pilih semua {{ $module }}">
                                <input type="checkbox"
                                       data-module="{{ $module }}"
                                       class="module-select-all"
                                       style="width:16px; height:16px; cursor:pointer;">
                            </label>
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateSelectAll(module) {
        var perms = document.querySelectorAll('input.module-permission[data-module="' + module + '"]');
        var allChecked = perms.length > 0 && Array.from(perms).every(function(p) { return p.checked; });
        var selectAll = document.querySelector('input.module-select-all[data-module="' + module + '"]');
        if (selectAll) selectAll.checked = allChecked;
    }

    document.querySelectorAll('input.module-select-all').forEach(function(cb) {
        var module = cb.getAttribute('data-module');
        updateSelectAll(module);

        cb.addEventListener('change', function () {
            document.querySelectorAll('input.module-permission[data-module="' + module + '"]').forEach(function(p) {
                p.checked = cb.checked;
            });
        });
    });

    document.querySelectorAll('input.module-permission').forEach(function(p) {
        p.addEventListener('change', function () {
            updateSelectAll(p.getAttribute('data-module'));
        });
    });
});
</script>
@endpush
