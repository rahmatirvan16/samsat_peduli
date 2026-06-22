<?php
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
?>

<aside class="hidden lg:flex lg:flex-col w-64 bg-gradient-to-b from-blue-700 via-blue-800 to-blue-900 text-white border-r border-blue-900/50">
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        <div class="w-8 h-8 rounded-lg bg-amber-400 flex items-center justify-center text-blue-900 font-bold text-sm">SP</div>
        <div>
            <div class="font-semibold text-sm"><?php echo e(config('app.name')); ?></div>
            <div class="text-xs text-zinc-400">Samsat Aceh Besar</div>
        </div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(in_array($role, $item['roles'])): ?>
                <?php if($item['type'] === 'link'): ?>
                    <?php if (isset($component)) { $__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-link','data' => ['route' => $item['route'],'label' => $item['label'],'icon' => $item['icon']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['route']),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['label']),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['icon'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300)): ?>
<?php $attributes = $__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300; ?>
<?php unset($__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300)): ?>
<?php $component = $__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300; ?>
<?php unset($__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300); ?>
<?php endif; ?>
                <?php elseif($item['type'] === 'group'): ?>
                    <?php
                        $visibleItems = array_filter($item['items'], fn($i) => in_array($role, $i['roles']));
                    ?>
                    <?php if(count($visibleItems) > 0): ?>
                        <?php if (isset($component)) { $__componentOriginald32807dc8f6c938009036f3d7a97d64e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald32807dc8f6c938009036f3d7a97d64e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-group','data' => ['label' => $item['label']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['label'])]); ?>
                            <?php $__currentLoopData = $visibleItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if (isset($component)) { $__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-link','data' => ['route' => $sub['route'],'label' => $sub['label'],'icon' => $sub['icon']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sub['route']),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sub['label']),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sub['icon'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300)): ?>
<?php $attributes = $__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300; ?>
<?php unset($__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300)): ?>
<?php $component = $__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300; ?>
<?php unset($__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300); ?>
<?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald32807dc8f6c938009036f3d7a97d64e)): ?>
<?php $attributes = $__attributesOriginald32807dc8f6c938009036f3d7a97d64e; ?>
<?php unset($__attributesOriginald32807dc8f6c938009036f3d7a97d64e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald32807dc8f6c938009036f3d7a97d64e)): ?>
<?php $component = $__componentOriginald32807dc8f6c938009036f3d7a97d64e; ?>
<?php unset($__componentOriginald32807dc8f6c938009036f3d7a97d64e); ?>
<?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <div class="px-3 py-4 border-t border-white/10">
        <?php if (isset($component)) { $__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-link','data' => ['route' => 'profile.edit','label' => 'Profil','icon' => 'user']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('profile.edit'),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Profil'),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('user')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300)): ?>
<?php $attributes = $__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300; ?>
<?php unset($__attributesOriginal3d3185cbc95d2b4d3b41182ae7d7a300); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300)): ?>
<?php $component = $__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300; ?>
<?php unset($__componentOriginal3d3185cbc95d2b4d3b41182ae7d7a300); ?>
<?php endif; ?>
        <div class="mt-3 px-3 text-xs text-white/30 select-none">v<?php echo e(config('app.version')); ?></div>
    </div>
</aside>

<button x-data="{ open: false }" @click="open = !open" class="lg:hidden fixed top-4 left-4 z-50 p-2 rounded-lg bg-background border border-border shadow-sm">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
</button>
<?php /**PATH /var/www/html/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>