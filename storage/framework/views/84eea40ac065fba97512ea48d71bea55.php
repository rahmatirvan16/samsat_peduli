<?php $__env->startSection('title', 'Pengajuan Pajak'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-foreground">Pengajuan Pajak Wajib Pajak</h2>
            <p class="text-sm text-muted-foreground mt-1">Daftar semua pengajuan pajak dari wajib pajak</p>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm p-4">
            <form method="GET" action="<?php echo e(route('admin.pajak')); ?>" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                           placeholder="Cari nama WP, NIK, atau nopol..."
                           class="w-full h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring">
                </div>
                <select name="status"
                        class="h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring">
                    <option value="">Semua Status</option>
                    <option value="belum_bayar" <?php echo e(request('status') === 'belum_bayar' ? 'selected' : ''); ?>>Belum Bayar</option>
                    <option value="menunggu_donasi" <?php echo e(request('status') === 'menunggu_donasi' ? 'selected' : ''); ?>>Menunggu Donasi</option>
                    <option value="menunggu_konfirmasi" <?php echo e(request('status') === 'menunggu_konfirmasi' ? 'selected' : ''); ?>>Menunggu Konfirmasi</option>
                    <option value="donasi_diterima" <?php echo e(request('status') === 'donasi_diterima' ? 'selected' : ''); ?>>Donasi Diterima</option>
                    <option value="lunas" <?php echo e(request('status') === 'lunas' ? 'selected' : ''); ?>>Lunas</option>
                </select>
                <select name="jenis"
                        class="h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring">
                    <option value="">Semua Jenis</option>
                    <option value="csr_bayar" <?php echo e(request('jenis') === 'csr_bayar' ? 'selected' : ''); ?>>CSR Donasi</option>
                    <option value="bayar_sendiri" <?php echo e(request('jenis') === 'bayar_sendiri' ? 'selected' : ''); ?>>Bayar Sendiri</option>
                </select>
                <button type="submit" class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90">Cari</button>
                <?php if(request('search') || request('status') || request('jenis')): ?>
                    <a href="<?php echo e(route('admin.pajak')); ?>" class="h-9 px-4 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent flex items-center justify-center">Reset</a>
                <?php endif; ?>
            </form>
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
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tahun</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Total</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Jenis</th>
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
                                <td class="px-4 py-3"><?php echo e($pajak->tahun_pajak); ?></td>
                                <td class="px-4 py-3 font-medium">Rp <?php echo e(number_format($pajak->nominal_total, 0, ',', '.')); ?></td>
                                <td class="px-4 py-3">
                                    <?php
                                        $statusConfig = [
                                            'belum_bayar' => ['label' => 'Belum Bayar', 'class' => 'bg-red-100 text-red-700'],
                                            'menunggu_donasi' => ['label' => $pajak->jenis_pembayaran === 'csr_bayar' ? 'Menunggu Donasi' : 'Menunggu Pembayaran', 'class' => $pajak->jenis_pembayaran === 'csr_bayar' ? 'bg-yellow-100 text-yellow-700' : 'bg-indigo-100 text-indigo-700'],
                                            'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-purple-100 text-purple-700'],
                                            'donasi_diterima' => ['label' => 'Donasi Diterima', 'class' => 'bg-blue-100 text-blue-700'],
                                            'lunas' => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-700'],
                                        ];
                                        $cfg = $statusConfig[$pajak->status] ?? ['label' => ucfirst(str_replace('_', ' ', $pajak->status)), 'class' => 'bg-gray-100 text-gray-700'];
                                    ?>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium <?php echo e($cfg['class']); ?>">
                                        <?php echo e($cfg['label']); ?>

                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if($pajak->jenis_pembayaran === 'csr_bayar'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">CSR Donasi</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">Bayar Sendiri</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="<?php echo e(route('admin.pajak.show', $pajak)); ?>"
                                       class="inline-flex items-center h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data pengajuan pajak.</td>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/pajak.blade.php ENDPATH**/ ?>