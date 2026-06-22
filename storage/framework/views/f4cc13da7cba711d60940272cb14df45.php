<?php $__env->startSection('title', 'Jemput / Antar'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-foreground">Jemput / Antar</h2>
            <p class="text-sm text-muted-foreground mt-1">Kelola permintaan jemput dan antar dokumen</p>
        </div>

        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Wajib Pajak</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tipe</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Alamat</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tanggal Jadwal</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $jemputAntars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $ja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3"><?php echo e($jemputAntars->firstItem() + $index); ?></td>
                                <td class="px-4 py-3 font-medium"><?php echo e($ja->wajibPajak->nama_lengkap ?? '-'); ?></td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($ja->tipe === 'jemput' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'); ?>">
                                        <?php echo e(ucfirst($ja->tipe)); ?>

                                    </span>
                                </td>
                                <td class="px-4 py-3 max-w-xs truncate"><?php echo e($ja->alamat); ?></td>
                                <td class="px-4 py-3"><?php echo e($ja->tanggal_jadwal ? $ja->tanggal_jadwal->format('d M Y') : '-'); ?></td>
                                <td class="px-4 py-3">
                                    <?php
                                        $jaStatusConfig = [
                                            'pending'          => ['label' => 'Menunggu',        'class' => 'bg-yellow-100 text-yellow-800'],
                                            'dijadwalkan'      => ['label' => 'Dijadwalkan',      'class' => 'bg-blue-100 text-blue-800'],
                                            'dalam_perjalanan' => ['label' => 'Dalam Perjalanan', 'class' => 'bg-indigo-100 text-indigo-800'],
                                            'selesai'          => ['label' => 'Selesai',          'class' => 'bg-green-100 text-green-800'],
                                            'dibatalkan'       => ['label' => 'Dibatalkan',       'class' => 'bg-red-100 text-red-800'],
                                        ];
                                        $jaConfig = $jaStatusConfig[$ja->status] ?? ['label' => $ja->status, 'class' => 'bg-gray-100 text-gray-800'];
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($jaConfig['class']); ?>">
                                        <?php echo e($jaConfig['label']); ?>

                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="<?php echo e(route('bpka.jemput-antar.update', $ja)); ?>" class="flex items-center gap-2">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>

                                        <select name="status" class="h-8 rounded-md border border-input bg-background px-2 text-xs focus:outline-none focus:ring-1 focus:ring-ring">
                                            <option value="pending"          <?php echo e($ja->status === 'pending'          ? 'selected' : ''); ?>>Menunggu</option>
                                            <option value="dijadwalkan"      <?php echo e($ja->status === 'dijadwalkan'      ? 'selected' : ''); ?>>Dijadwalkan</option>
                                            <option value="dalam_perjalanan" <?php echo e($ja->status === 'dalam_perjalanan' ? 'selected' : ''); ?>>Dalam Perjalanan</option>
                                            <option value="selesai"          <?php echo e($ja->status === 'selesai'          ? 'selected' : ''); ?>>Selesai</option>
                                            <option value="dibatalkan"       <?php echo e($ja->status === 'dibatalkan'       ? 'selected' : ''); ?>>Dibatalkan</option>
                                        </select>

                                        <button type="submit" class="h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data jemput/antar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($jemputAntars->hasPages()): ?>
                <div class="px-4 py-3 border-t border-border">
                    <?php echo e($jemputAntars->withQueryString()->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/bpka/jemput-antar.blade.php ENDPATH**/ ?>