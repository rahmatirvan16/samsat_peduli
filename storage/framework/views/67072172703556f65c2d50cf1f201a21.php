<?php $__env->startSection('title', 'Pembayaran Pajak'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-foreground">Pembayaran Pajak</h2>
            <p class="text-sm text-muted-foreground mt-1">Daftar pajak siap diproses — donasi diterima & bukti bayar sendiri</p>
        </div>

        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Wajib Pajak</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">NIK</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Total</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Jenis</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Bukti Bayar</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pajaks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pajak): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3"><?php echo e($pajaks->firstItem() + $index); ?></td>
                                <td class="px-4 py-3 font-medium"><?php echo e($pajak->wajibPajak->nama_lengkap ?? '-'); ?></td>
                                <td class="px-4 py-3 font-mono text-xs"><?php echo e($pajak->wajibPajak->nik ?? '-'); ?></td>
                                <td class="px-4 py-3 font-mono"><?php echo e($pajak->kendaraan->nomor_polisi ?? '-'); ?></td>
                                <td class="px-4 py-3 font-medium">Rp <?php echo e(number_format($pajak->nominal_total, 0, ',', '.')); ?></td>
                                <td class="px-4 py-3">
                                    <?php if($pajak->jenis_pembayaran === 'sendiri_bayar'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">Bayar Sendiri</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">CSR Donasi</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if($pajak->bukti_pembayaran_path): ?>
                                        <a href="<?php echo e(route('files.download', ['bukti_pembayaran', $pajak->id])); ?>"
                                           target="_blank"
                                           class="inline-flex items-center gap-1 text-xs font-medium text-primary hover:underline">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            Lihat Bukti
                                        </a>
                                        <p class="text-xs text-muted-foreground mt-0.5"><?php echo e($pajak->tanggal_pembayaran ? $pajak->tanggal_pembayaran->format('d M Y H:i') : ''); ?></p>
                                    <?php else: ?>
                                        <span class="text-xs text-muted-foreground">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="<?php echo e(route('bpka.pembayaran.proses', $pajak)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <div class="flex items-center gap-2">
                                            <input type="text" name="keterangan" placeholder="Catatan (opsional)"
                                                   class="h-8 rounded-md border border-input bg-background px-2 text-xs w-36 placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring">
                                            <button type="submit"
                                                    class="h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors whitespace-nowrap"
                                                    onclick="return confirm('Proses pembayaran pajak ini sebagai lunas?')">
                                                Proses Lunas
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-muted-foreground">Tidak ada pajak yang menunggu proses pembayaran.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($pajaks->hasPages()): ?>
                <div class="px-4 py-3 border-t border-border">
                    <?php echo e($pajaks->withQueryString()->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/bpka/pembayaran.blade.php ENDPATH**/ ?>