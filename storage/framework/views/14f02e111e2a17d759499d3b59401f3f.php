<?php $__env->startSection('title', 'Data Role'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-lg font-semibold text-foreground">Data Role</h2>
            <a href="<?php echo e(route('role.create')); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium hover:bg-primary/90 transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Role
            </a>
        </div>

        
        <div class="rounded-lg border border-border bg-background shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nama Role</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Jumlah Permission</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Jumlah User</th>
                            <th class="text-right px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border last:border-0 hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-foreground"><?php echo e($role->name); ?></td>
                                <td class="px-4 py-3 text-muted-foreground"><?php echo e($role->permissions_count); ?> permission</td>
                                <td class="px-4 py-3 text-muted-foreground"><?php echo e($role->users_count); ?> user</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="<?php echo e(route('role.edit', $role)); ?>" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-1.5 text-xs font-medium h-8 hover:bg-accent transition-colors">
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
                                                        <p class="text-sm text-muted-foreground mb-6">Apakah Anda yakin ingin menghapus role <strong><?php echo e($role->name); ?></strong>?</p>
                                                        <div class="flex justify-end gap-3">
                                                            <button @click="confirming = false" class="rounded-lg border border-border px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors">Batal</button>
                                                            <form method="POST" action="<?php echo e(route('role.destroy', $role)); ?>">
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
                                <td colspan="4" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data role.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="flex justify-center">
            <?php echo e($roles->withQueryString()->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/role/index.blade.php ENDPATH**/ ?>