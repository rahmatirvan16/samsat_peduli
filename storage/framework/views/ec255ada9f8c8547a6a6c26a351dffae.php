<?php $__env->startSection('title', 'Data User'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-lg font-semibold text-foreground">Data User</h2>
            <a href="<?php echo e(route('user.create')); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium hover:bg-primary/90 transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah User
            </a>
        </div>

        
        <div class="rounded-lg border border-border bg-background shadow-sm p-4">
            <form method="GET" action="<?php echo e(route('user.index')); ?>" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama atau email..." class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div>
                    <select name="role" class="rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">Semua Role</option>
                        <option value="super-admin" <?php echo e(request('role') === 'super-admin' ? 'selected' : ''); ?>>Super Admin</option>
                        <option value="admin" <?php echo e(request('role') === 'admin' ? 'selected' : ''); ?>>Admin</option>
                        <option value="bpka" <?php echo e(request('role') === 'bpka' ? 'selected' : ''); ?>>BPKA</option>
                        <option value="csr" <?php echo e(request('role') === 'csr' ? 'selected' : ''); ?>>CSR</option>
                        <option value="wajib-pajak" <?php echo e(request('role') === 'wajib-pajak' ? 'selected' : ''); ?>>Wajib Pajak</option>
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
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nama</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Email</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Role</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Perusahaan</th>
                            <th class="text-right px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border last:border-0 hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-foreground"><?php echo e($userItem->name); ?></td>
                                <td class="px-4 py-3 text-muted-foreground"><?php echo e($userItem->email); ?></td>
                                <td class="px-4 py-3">
                                    <?php
                                        $roleName = $userItem->roles->first()?->name ?? '-';
                                        $roleColors = [
                                            'super-admin' => 'bg-purple-100 text-purple-700',
                                            'admin' => 'bg-blue-100 text-blue-700',
                                            'bpka' => 'bg-emerald-100 text-emerald-700',
                                            'csr' => 'bg-orange-100 text-orange-700',
                                            'wajib-pajak' => 'bg-gray-100 text-gray-700',
                                        ];
                                        $colorClass = $roleColors[$roleName] ?? 'bg-gray-100 text-gray-700';
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($colorClass); ?>">
                                        <?php echo e($roleName); ?>

                                    </span>
                                </td>
                                <td class="px-4 py-3 text-muted-foreground">
                                    <?php echo e($roleName === 'csr' ? ($userItem->perusahaan?->nama_perusahaan ?? '-') : '-'); ?>

                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="<?php echo e(route('user.edit', $userItem)); ?>" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-1.5 text-xs font-medium h-8 hover:bg-accent transition-colors">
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
                                                        <p class="text-sm text-muted-foreground mb-6">Apakah Anda yakin ingin menghapus user <strong><?php echo e($userItem->name); ?></strong>?</p>
                                                        <div class="flex justify-end gap-3">
                                                            <button @click="confirming = false" class="rounded-lg border border-border px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors">Batal</button>
                                                            <form method="POST" action="<?php echo e(route('user.destroy', $userItem)); ?>">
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
                                <td colspan="5" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data user.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="flex justify-center">
            <?php echo e($users->withQueryString()->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/user/index.blade.php ENDPATH**/ ?>