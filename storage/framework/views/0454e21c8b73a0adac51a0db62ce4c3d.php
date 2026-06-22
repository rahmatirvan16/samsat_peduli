<?php $__env->startSection('title', 'Backup Database'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-lg font-semibold text-foreground">Backup Database</h2>
            <form method="POST" action="<?php echo e(route('backup.store')); ?>" class="flex items-center gap-2">
                <?php echo csrf_field(); ?>
                <input type="text" name="nama" value="" placeholder="Nama backup (opsional)" class="rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring w-48">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium hover:bg-primary/90 transition-colors h-9">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Buat Backup
                </button>
            </form>
        </div>

        <?php if(session('success')): ?>
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="text-sm">
                    <p class="font-medium text-amber-800">Catatan Keamanan</p>
                    <p class="text-amber-700 mt-1">Demi keamanan data, file backup hanya dapat dilihat. Download dan penghapusan tidak tersedia. File tersimpan di <code class="bg-amber-100 px-1 py-0.5 rounded text-xs">storage/app/backups</code></p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-border bg-background shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nama File</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Ukuran</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tanggal Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border last:border-0 hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-foreground">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <?php echo e($file['name']); ?>

                                    </div>
                                </td>
                                <td class="px-4 py-3 text-muted-foreground"><?php echo e($file['size']); ?></td>
                                <td class="px-4 py-3 text-muted-foreground"><?php echo e($file['date']); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-muted-foreground">Belum ada backup database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/backup/index.blade.php ENDPATH**/ ?>