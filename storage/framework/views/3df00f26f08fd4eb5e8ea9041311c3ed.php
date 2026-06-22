<?php $__env->startSection('title', 'Galeri Donasi CSR'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-lg font-semibold text-foreground">Galeri Donasi CSR</h2>
            <a href="<?php echo e(route('galeri-donasi.create')); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium hover:bg-primary/90 transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Galeri
            </a>
        </div>

        <div class="rounded-lg border border-border bg-background shadow-sm p-4">
            <form method="GET" action="<?php echo e(route('galeri-donasi.index')); ?>" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari judul galeri..." class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div>
                    <select name="aktif" class="rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">Semua Status</option>
                        <option value="ya" <?php echo e(request('aktif') === 'ya' ? 'selected' : ''); ?>>Aktif</option>
                        <option value="tidak" <?php echo e(request('aktif') === 'tidak' ? 'selected' : ''); ?>>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-border bg-background px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors">
                    Cari
                </button>
            </form>
        </div>

        <div class="rounded-lg border border-border bg-background shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground w-12">#</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Preview</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Judul</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Sub Judul</th>
                            <th class="text-center px-4 py-3 font-medium text-muted-foreground">Urutan</th>
                            <th class="text-center px-4 py-3 font-medium text-muted-foreground">Status</th>
                            <th class="text-right px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $galeris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galeri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border last:border-0 hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3 text-muted-foreground"><?php echo e($galeri->urutan); ?></td>
                                <td class="px-4 py-3">
                                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br <?php echo e($galeri->gradient_from); ?> <?php echo e($galeri->gradient_to); ?> flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium text-foreground"><?php echo e($galeri->judul); ?></td>
                                <td class="px-4 py-3 text-muted-foreground text-xs"><?php echo e($galeri->sub_judul ?? '-'); ?></td>
                                <td class="px-4 py-3 text-center text-muted-foreground"><?php echo e($galeri->urutan); ?></td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($galeri->aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'); ?>">
                                        <?php echo e($galeri->aktif ? 'Aktif' : 'Nonaktif'); ?>

                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="<?php echo e(route('galeri-donasi.edit', $galeriDonasi = $galeri)); ?>" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-1.5 text-xs font-medium h-8 hover:bg-accent transition-colors">
                                            Edit
                                        </a>
                                        <div x-data="{ confirming: false }">
                                            <button @click="confirming = true" class="inline-flex items-center justify-center rounded-lg border border-red-200 text-red-600 px-3 py-1.5 text-xs font-medium h-8 hover:bg-red-50 transition-colors">
                                                Hapus
                                            </button>
                                            <template x-if="confirming">
                                                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" x-transition>
                                                    <div class="bg-background rounded-lg border border-border shadow-lg p-6 max-w-sm mx-4" @click.outside="confirming = false">
                                                        <h3 class="text-lg font-semibold text-foreground mb-2">Konfirmasi Hapus</h3>
                                                        <p class="text-sm text-muted-foreground mb-6">Hapus galeri <strong><?php echo e($galeri->judul); ?></strong>?</p>
                                                        <div class="flex justify-end gap-3">
                                                            <button @click="confirming = false" class="rounded-lg border border-border px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors">Batal</button>
                                                            <form method="POST" action="<?php echo e(route('galeri-donasi.destroy', $galeri)); ?>">
                                                                <?php echo csrf_field(); ?>
                                                                <?php echo method_field('DELETE'); ?>
                                                                <button type="submit" class="rounded-lg bg-destructive text-destructive-foreground px-4 py-2 text-sm font-medium h-9 hover:bg-destructive/90 transition-colors">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-muted-foreground">Belum ada data galeri.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-center">
            <?php echo e($galeris->withQueryString()->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/galeri-donasi/index.blade.php ENDPATH**/ ?>