<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            
            <div class="rounded-lg border border-border bg-background shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted-foreground">WP Pending</p>
                        <p class="text-2xl font-bold text-foreground mt-1"><?php echo e($stats['wp_pending']); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-yellow-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            
            <div class="rounded-lg border border-border bg-background shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted-foreground">WP Belum Sirehsos</p>
                        <p class="text-2xl font-bold text-foreground mt-1"><?php echo e($stats['wp_belum_sirehsos']); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            
            <div class="rounded-lg border border-border bg-background shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted-foreground">WP Terverifikasi</p>
                        <p class="text-2xl font-bold text-foreground mt-1"><?php echo e($stats['wp_terverifikasi']); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            
            <div class="rounded-lg border border-border bg-background shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted-foreground">WP Ditolak</p>
                        <p class="text-2xl font-bold text-foreground mt-1"><?php echo e($stats['wp_ditolak']); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            
            <div class="rounded-lg border border-border bg-background shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted-foreground">Donasi Pending</p>
                        <p class="text-2xl font-bold text-foreground mt-1"><?php echo e($stats['donasi_pending']); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                </div>
            </div>

            
            <div class="rounded-lg border border-border bg-background shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted-foreground">Donasi Dikonfirmasi</p>
                        <p class="text-2xl font-bold text-foreground mt-1"><?php echo e($stats['donasi_konfirmasi']); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
            </div>

            
            <div class="rounded-lg border border-border bg-background shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted-foreground">Pajak Menunggu Proses</p>
                        <p class="text-2xl font-bold text-foreground mt-1"><?php echo e($stats['pajak_menunggu']); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-yellow-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </div>
            </div>

            
            <div class="rounded-lg border border-border bg-background shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted-foreground">Pajak Lunas</p>
                        <p class="text-2xl font-bold text-foreground mt-1"><?php echo e($stats['pajak_lunas']); ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="rounded-lg border border-border bg-background shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Total Donasi Terkonfirmasi</p>
                    <p class="text-3xl font-bold text-foreground mt-1">Rp <?php echo e(number_format($stats['total_donasi_nominal'], 0, ',', '.')); ?></p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="rounded-lg border border-border bg-background shadow-sm">
                <div class="p-4 border-b border-border">
                    <h3 class="font-semibold text-foreground">Wajib Pajak Terbaru</h3>
                </div>
                <div class="p-4">
                    <?php $__empty_1 = true; $__currentLoopData = $recentWp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between py-2 <?php echo e(!$loop->last ? 'border-b border-border' : ''); ?>">
                            <div>
                                <p class="text-sm font-medium text-foreground"><?php echo e($wp->nama_lengkap); ?></p>
                                <p class="text-xs text-muted-foreground"><?php echo e($wp->nik); ?></p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full
                                <?php echo e($wp->status_verifikasi === 'terdaftar_sirehsos' ? 'bg-emerald-100 text-emerald-700' :
                                   ($wp->status_verifikasi === 'ditolak' ? 'bg-red-100 text-red-700' :
                                   ($wp->status_verifikasi === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700'))); ?>">
                                <?php echo e(ucfirst(str_replace('_', ' ', $wp->status_verifikasi))); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-muted-foreground text-center py-4">Belum ada data wajib pajak.</p>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="rounded-lg border border-border bg-background shadow-sm">
                <div class="p-4 border-b border-border">
                    <h3 class="font-semibold text-foreground">Donasi Terbaru</h3>
                </div>
                <div class="p-4">
                    <?php $__empty_1 = true; $__currentLoopData = $recentDonasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between py-2 <?php echo e(!$loop->last ? 'border-b border-border' : ''); ?>">
                            <div>
                                <p class="text-sm font-medium text-foreground"><?php echo e($donasi->wajibPajak->nama_lengkap ?? '-'); ?></p>
                                <p class="text-xs text-muted-foreground">Rp <?php echo e(number_format($donasi->nominal_donasi, 0, ',', '.')); ?> - <?php echo e($donasi->perusahaan->nama_perusahaan ?? '-'); ?></p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full
                                <?php echo e($donasi->status === 'dikonfirmasi' ? 'bg-emerald-100 text-emerald-700' :
                                   ($donasi->status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700')); ?>">
                                <?php echo e(ucfirst($donasi->status)); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-muted-foreground text-center py-4">Belum ada data donasi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>