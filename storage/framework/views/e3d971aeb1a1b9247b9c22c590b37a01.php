<?php $__env->startSection('title', 'Verifikasi Wajib Pajak'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-foreground">Verifikasi Wajib Pajak</h2>
                <p class="text-sm text-muted-foreground mt-1">Kelola verifikasi wajib pajak berdasarkan status</p>
            </div>
        </div>

        
        <div class="border-b border-border">
            <nav class="flex gap-1 overflow-x-auto -mb-px">
                <?php
                    $tabs = [
                        'pending' => ['label' => 'Pending', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-yellow-600'],
                        'pengajuan_ulang' => ['label' => 'Verifikasi Ulang', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'color' => 'text-orange-600'],
                        'terdaftar_sirehsos' => ['label' => 'Terverifikasi', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-emerald-600'],
                        'belum_tersirehsos' => ['label' => 'Belum SIREHSOS', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-blue-600'],
                        'ditolak' => ['label' => 'Ditolak', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z', 'color' => 'text-red-600'],
                    ];
                ?>

                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($key === $tab): ?>
                        <a href="<?php echo e(route('bpka.verifikasi', ['tab' => $key])); ?>"
                           class="flex items-center gap-2 px-4 py-3 text-sm font-medium border-b-2 border-primary text-foreground whitespace-nowrap">
                            <svg class="w-4 h-4 <?php echo e($t['color']); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($t['icon']); ?>"/></svg>
                            <?php echo e($t['label']); ?>

                            <span class="ml-1 px-2 py-0.5 rounded-full text-xs font-semibold <?php echo e($key === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($key === 'pengajuan_ulang' ? 'bg-orange-100 text-orange-700' : ($key === 'terdaftar_sirehsos' ? 'bg-emerald-100 text-emerald-700' : ($key === 'belum_tersirehsos' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700')))); ?>">
                                <?php echo e($tabCounts[$key]); ?>

                            </span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('bpka.verifikasi', ['tab' => $key])); ?>"
                           class="flex items-center gap-2 px-4 py-3 text-sm font-medium border-b-2 border-transparent text-muted-foreground hover:text-foreground hover:border-muted-foreground/30 whitespace-nowrap transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($t['icon']); ?>"/></svg>
                            <?php echo e($t['label']); ?>

                            <span class="ml-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-muted text-muted-foreground">
                                <?php echo e($tabCounts[$key]); ?>

                            </span>
                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm p-4">
            <form method="GET" action="<?php echo e(route('bpka.verifikasi')); ?>" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="tab" value="<?php echo e($tab); ?>">
                <div class="flex-1">
                    <input type="text"
                           name="search"
                           value="<?php echo e(request('search')); ?>"
                           placeholder="Cari nama atau NIK..."
                           class="w-full h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring">
                </div>
                <button type="submit" class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors">
                    Cari
                </button>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('bpka.verifikasi', ['tab' => $tab])); ?>" class="h-9 px-4 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent transition-colors flex items-center justify-center">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">NIK</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nama Lengkap</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Jenis Disabilitas</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                            <?php if($tab === 'ditolak'): ?>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Catatan</th>
                            <?php endif; ?>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $wajibPajaks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $wp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3"><?php echo e($wajibPajaks->firstItem() + $index); ?></td>
                                <td class="px-4 py-3 font-mono text-xs"><?php echo e($wp->nik); ?></td>
                                <td class="px-4 py-3 font-medium"><?php echo e($wp->nama_lengkap); ?></td>
                                <td class="px-4 py-3"><?php echo e($wp->jenis_disabilitas); ?></td>
                                <td class="px-4 py-3">
                                    <?php
                                        $statusConfig = [
                                            'pending' => ['label' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'],
                                            'belum_tersirehsos' => ['label' => 'Belum SIREHSOS', 'class' => 'bg-blue-100 text-blue-800'],
                                            'terdaftar_sirehsos' => ['label' => 'Terverifikasi', 'class' => 'bg-emerald-100 text-emerald-800'],
                                            'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-800'],
                                            'pengajuan_ulang' => ['label' => 'Verifikasi Ulang', 'class' => 'bg-orange-100 text-orange-800'],
                                        ];
                                        $config = $statusConfig[$wp->status_verifikasi] ?? ['label' => $wp->status_verifikasi, 'class' => 'bg-gray-100 text-gray-800'];
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($config['class']); ?>">
                                        <?php echo e($config['label']); ?>

                                    </span>
                                </td>
                                <?php if($tab === 'ditolak'): ?>
                                    <td class="px-4 py-3 text-xs text-muted-foreground max-w-xs truncate"><?php echo e($wp->catatan_verifikasi ?? '-'); ?></td>
                                <?php endif; ?>
                                <td class="px-4 py-3">
                                    <a href="<?php echo e(route('bpka.verifikasi.show', ['wajibPajak' => $wp, 'tab' => $tab])); ?>"
                                       class="inline-flex items-center h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e($tab === 'ditolak' ? 7 : 6); ?>" class="px-4 py-8 text-center text-muted-foreground">
                                    Tidak ada data wajib pajak dengan status <?php echo e($tabs[$tab]['label'] ?? $tab); ?>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <?php if($wajibPajaks->hasPages()): ?>
                <div class="px-4 py-3 border-t border-border">
                    <?php echo e($wajibPajaks->withQueryString()->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/bpka/verifikasi.blade.php ENDPATH**/ ?>