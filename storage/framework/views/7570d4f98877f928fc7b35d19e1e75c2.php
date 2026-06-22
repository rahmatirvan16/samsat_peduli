<?php $__env->startSection('title', 'Verifikasi Donasi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-foreground">Verifikasi Donasi</h2>
            <p class="text-sm text-muted-foreground mt-1">Daftar donasi yang menunggu konfirmasi</p>
        </div>

        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Wajib Pajak</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">NIK</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">CSR / Perusahaan</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nominal Pajak</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nominal Donasi</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $donasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $donasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3"><?php echo e($donasis->firstItem() + $index); ?></td>
                                <td class="px-4 py-3 font-medium"><?php echo e($donasi->wajibPajak->nama_lengkap ?? '-'); ?></td>
                                <td class="px-4 py-3 font-mono text-xs"><?php echo e($donasi->wajibPajak->nik ?? '-'); ?></td>
                                <td class="px-4 py-3">
                                    <div><?php echo e($donasi->csrUser->name ?? '-'); ?></div>
                                    <div class="text-xs text-muted-foreground"><?php echo e($donasi->perusahaan->nama_perusahaan ?? '-'); ?></div>
                                </td>
                                <td class="px-4 py-3 font-mono"><?php echo e($donasi->pajakKendaraan->kendaraan->nomor_polisi ?? '-'); ?></td>
                                <td class="px-4 py-3">Rp <?php echo e(number_format($donasi->nominal_pajak, 0, ',', '.')); ?></td>
                                <td class="px-4 py-3 font-medium text-green-600">Rp <?php echo e(number_format($donasi->nominal_donasi, 0, ',', '.')); ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <form method="POST" action="<?php echo e(route('bpka.donasi.konfirmasi', $donasi)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                    class="h-8 px-3 rounded-md bg-green-600 text-white text-xs font-medium hover:bg-green-700 transition-colors"
                                                    onclick="return confirm('Konfirmasi donasi ini?')">
                                                Konfirmasi
                                            </button>
                                        </form>
                                        <form method="POST" action="<?php echo e(route('bpka.donasi.tolak', $donasi)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                    class="h-8 px-3 rounded-md bg-destructive text-destructive-foreground text-xs font-medium hover:bg-destructive/90 transition-colors"
                                                    onclick="return confirm('Tolak donasi ini?')">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-muted-foreground">Tidak ada donasi yang menunggu konfirmasi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($donasis->hasPages()): ?>
                <div class="px-4 py-3 border-t border-border">
                    <?php echo e($donasis->withQueryString()->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/bpka/donasi.blade.php ENDPATH**/ ?>