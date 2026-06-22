<?php $__env->startSection('title', 'Sampah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <h2 class="text-xl font-semibold text-foreground">Sampah</h2>

    <div class="bg-background rounded-lg border border-border shadow-sm">
        <div class="border-b border-border px-4 pt-3">
            <nav class="flex gap-1 overflow-x-auto" x-data="{ tab: '<?php echo e($tab); ?>' }">
                <?php $__currentLoopData = ['wp' => 'Wajib Pajak', 'kendaraan' => 'Kendaraan', 'pajak' => 'Pajak', 'donasi' => 'Donasi', 'perusahaan' => 'Perusahaan', 'user' => 'User', 'role' => 'Role']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('trash.index', ['tab' => $key])); ?>"
                       class="px-4 py-2.5 text-sm font-medium rounded-t-lg transition-colors <?php echo e($tab === $key ? 'bg-background text-foreground border-b-2 border-primary' : 'text-muted-foreground hover:text-foreground'); ?>">
                        <?php echo e($label); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground">Data</th>
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground">Dihapus</th>
                        <th class="h-10 px-4 text-right font-medium text-muted-foreground">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b border-border">
                            <td class="px-4 py-3">
                                <?php switch($tab):
                                    case ('wp'): ?>
                                        <?php echo e($item->nama_lengkap); ?> - <?php echo e($item->nik); ?>

                                        <?php break; ?>
                                    <?php case ('kendaraan'): ?>
                                        <?php echo e($item->nomor_polisi); ?> - <?php echo e($item->merek); ?>

                                        <?php break; ?>
                                    <?php case ('pajak'): ?>
                                        <?php echo e($item->kendaraan?->nomor_polisi); ?> - <?php echo e($item->tahun_pajak); ?>

                                        <?php break; ?>
                                    <?php case ('donasi'): ?>
                                        <?php echo e($item->perusahaan?->nama_perusahaan); ?> - Rp <?php echo e(number_format($item->nominal_donasi, 0, ',', '.')); ?>

                                        <?php break; ?>
                                    <?php case ('perusahaan'): ?>
                                        <?php echo e($item->nama_perusahaan); ?>

                                        <?php break; ?>
                                    <?php case ('user'): ?>
                                        <?php echo e($item->name); ?> (<?php echo e($item->email); ?>)
                                        <?php break; ?>
                                    <?php case ('role'): ?>
                                        <?php echo e($item->name); ?>

                                        <?php break; ?>
                                <?php endswitch; ?>
                            </td>
                            <td class="px-4 py-3 text-muted-foreground"><?php echo e($item->deleted_at?->format('d/m/Y H:i')); ?></td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="<?php echo e(route('trash.restore')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="model" value="<?php echo e(match($tab) { 'wp' => 'WajibPajak', 'kendaraan' => 'Kendaraan', 'pajak' => 'PajakKendaraan', 'donasi' => 'Donasi', 'perusahaan' => 'Perusahaan', 'user' => 'User', 'role' => 'Role', default => '' }); ?>">
                                        <input type="hidden" name="id" value="<?php echo e($item->id); ?>">
                                        <button type="submit" class="px-3 py-1.5 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent transition-colors">Restore</button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('trash.force-delete')); ?>" x-data="{ confirming: false }">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <input type="hidden" name="model" value="<?php echo e(match($tab) { 'wp' => 'WajibPajak', 'kendaraan' => 'Kendaraan', 'pajak' => 'PajakKendaraan', 'donasi' => 'Donasi', 'perusahaan' => 'Perusahaan', 'user' => 'User', 'role' => 'Role', default => '' }); ?>">
                                        <input type="hidden" name="id" value="<?php echo e($item->id); ?>">
                                        <button type="button" @click="confirming = true" class="px-3 py-1.5 rounded-md bg-destructive text-destructive-foreground text-sm font-medium hover:bg-destructive/90 transition-colors">Hapus Permanen</button>
                                        <template x-if="confirming">
                                            <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="confirming = false">
                                                <div class="bg-background rounded-lg p-6 max-w-sm mx-4 shadow-lg">
                                                    <p class="text-foreground font-medium mb-2">Hapus Permanen?</p>
                                                    <p class="text-muted-foreground text-sm mb-4">Data tidak dapat dikembalikan setelah dihapus permanen.</p>
                                                    <div class="flex justify-end gap-2">
                                                        <button type="button" @click="confirming = false" class="px-4 py-2 rounded-md border border-input text-sm">Batal</button>
                                                        <button type="submit" class="px-4 py-2 rounded-md bg-destructive text-destructive-foreground text-sm font-medium">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data di sampah.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(method_exists($data, 'hasPages') && $data->hasPages()): ?>
            <div class="px-4 py-3 border-t border-border">
                <?php echo e($data->withQueryString()->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/trash/index.blade.php ENDPATH**/ ?>