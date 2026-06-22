@php
    $user = auth()->user();
    $role = $user->roles->first()?->name ?? '';

    // ── Definisi menu: satu tempat untuk semua role ──
    // roles: array of role yang bisa melihat item/group
    // Jika group punya 'roles', seluruh group tampil hanya untuk role tersebut
    // Jika item punya 'roles', item tampil hanya untuk role tersebut
    $menu = [
        // ═══ Dashboard ═══
        [
            'type' => 'link',
            'roles' => ['super-admin', 'admin'],
            'route' => 'admin.dashboard',
            'label' => 'Dashboard',
            'icon' => 'home',
        ],
        [
            'type' => 'link',
            'roles' => ['csr'],
            'route' => 'csr.dashboard',
            'label' => 'Dashboard',
            'icon' => 'home',
        ],
        [
            'type' => 'link',
            'roles' => ['wajib-pajak'],
            'route' => 'wp.dashboard',
            'label' => 'Dashboard',
            'icon' => 'home',
        ],

        // ═══ Group: Operasional (Admin/BPKA — satu role) ═══
        [
            'type' => 'group',
            'label' => 'Operasional',
            'roles' => ['super-admin', 'admin'],
            'items' => [
                ['route' => 'bpka.verifikasi', 'label' => 'Verifikasi WP', 'icon' => 'check-circle', 'roles' => ['super-admin', 'admin']],
                ['route' => 'admin.pembayaran-donasi', 'label' => 'Pajak', 'icon' => 'credit-card', 'roles' => ['super-admin', 'admin']],
                ['route' => 'bpka.jemput-antar', 'label' => 'Jemput/Antar', 'icon' => 'truck', 'roles' => ['super-admin', 'admin']],
            ],
        ],

        // ═══ Group: Donasi (CSR) ═══
        [
            'type' => 'group',
            'label' => 'Donasi',
            'roles' => ['csr'],
            'items' => [
                ['route' => 'csr.donasi-create', 'label' => 'Donasi Baru', 'icon' => 'plus-circle', 'roles' => ['csr']],
                ['route' => 'csr.donasi-saya', 'label' => 'Donasi Saya', 'icon' => 'heart', 'roles' => ['csr']],
            ],
        ],

        // ═══ Group: Layanan (Wajib Pajak) ═══
        [
            'type' => 'group',
            'label' => 'Layanan',
            'roles' => ['wajib-pajak'],
            'items' => [
                ['route' => 'wp.profil.edit', 'label' => 'Profil', 'icon' => 'user', 'roles' => ['wajib-pajak']],
                ['route' => 'wp.pajak-saya', 'label' => 'Pajak Saya', 'icon' => 'file-text', 'roles' => ['wajib-pajak']],
                ['route' => 'wp.jemput-antar', 'label' => 'Jemput/Antar', 'icon' => 'truck', 'roles' => ['wajib-pajak']],
            ],
        ],

        // ═══ Group: Laporan ═══
        [
            'type' => 'group',
            'label' => 'Laporan',
            'roles' => ['super-admin', 'admin', 'csr'],
            'items' => [
                ['route' => 'bpka.laporan', 'label' => 'Laporan', 'icon' => 'bar-chart', 'roles' => ['super-admin', 'admin']],
                ['route' => 'csr.laporan', 'label' => 'Laporan', 'icon' => 'bar-chart', 'roles' => ['csr']],
            ],
        ],

        // ═══ Group: Pengaturan (Admin only) ═══
        [
            'type' => 'group',
            'label' => 'Pengaturan',
            'roles' => ['super-admin', 'admin'],
            'items' => [
                ['route' => 'perusahaan.index', 'label' => 'Perusahaan', 'icon' => 'building', 'roles' => ['super-admin', 'admin']],
                ['route' => 'galeri-donasi.index', 'label' => 'Galeri Donasi', 'icon' => 'image', 'roles' => ['super-admin', 'admin']],
                ['route' => 'user.index', 'label' => 'User', 'icon' => 'users', 'roles' => ['super-admin', 'admin']],
                ['route' => 'role.index', 'label' => 'Role', 'icon' => 'shield', 'roles' => ['super-admin', 'admin']],
            ],
        ],

        // ═══ Group: Sistem (Admin only) ═══
        [
            'type' => 'group',
            'label' => 'Sistem',
            'roles' => ['super-admin', 'admin'],
            'items' => [
                ['route' => 'activity-log.index', 'label' => 'Activity Log', 'icon' => 'file-text', 'roles' => ['super-admin', 'admin']],
                ['route' => 'backup.index', 'label' => 'Backup DB', 'icon' => 'database', 'roles' => ['super-admin', 'admin']],
                ['route' => 'trash.index', 'label' => 'Sampah', 'icon' => 'trash', 'roles' => ['super-admin', 'admin']],
            ],
        ],
    ];
@endphp

<aside class="hidden lg:flex lg:flex-col w-64 bg-gradient-to-b from-blue-700 via-blue-800 to-blue-900 text-white border-r border-blue-900/50">
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        <div class="w-8 h-8 rounded-lg bg-amber-400 flex items-center justify-center text-blue-900 font-bold text-sm">SP</div>
        <div>
            <div class="font-semibold text-sm">{{ config('app.name') }}</div>
            <div class="text-xs text-zinc-400">Samsat Aceh Besar</div>
        </div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        @foreach($menu as $item)
            @if(in_array($role, $item['roles']))
                @if($item['type'] === 'link')
                    <x-sidebar-link :route="$item['route']" :label="$item['label']" :icon="$item['icon']" />
                @elseif($item['type'] === 'group')
                    @php
                        $visibleItems = array_filter($item['items'], fn($i) => in_array($role, $i['roles']));
                    @endphp
                    @if(count($visibleItems) > 0)
                        <x-sidebar-group :label="$item['label']">
                            @foreach($visibleItems as $sub)
                                <x-sidebar-link :route="$sub['route']" :label="$sub['label']" :icon="$sub['icon']" />
                            @endforeach
                        </x-sidebar-group>
                    @endif
                @endif
            @endif
        @endforeach
    </nav>

    <div class="px-3 py-4 border-t border-white/10">
        <x-sidebar-link :route="'profile.edit'" :label="'Profil'" :icon="'user'" />
        <div class="mt-3 px-3 text-xs text-white/30 select-none">v{{ config('app.version') }}</div>
    </div>
</aside>

<button x-data="{ open: false }" @click="open = !open" class="lg:hidden fixed top-4 left-4 z-50 p-2 rounded-lg bg-background border border-border shadow-sm">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
</button>
