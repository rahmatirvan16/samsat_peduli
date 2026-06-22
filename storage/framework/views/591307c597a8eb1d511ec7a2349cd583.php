<?php $__env->startSection('title', 'Notifikasi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-foreground">Notifikasi</h2>
                <?php if($unreadCount > 0): ?>
                    <p class="text-sm text-muted-foreground mt-0.5"><?php echo e($unreadCount); ?> notifikasi belum dibaca</p>
                <?php endif; ?>
            </div>
            <?php if($unreadCount > 0): ?>
                <form method="POST" action="<?php echo e(route('notifikasi.read-all')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-border bg-background px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Tandai Semua Dibaca
                    </button>
                </form>
            <?php endif; ?>
        </div>

        
        <div class="space-y-2">
            <?php $__empty_1 = true; $__currentLoopData = $notifikasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notifikasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="rounded-lg border bg-background shadow-sm p-4 <?php echo e($notifikasi->dibaca ? 'border-border' : 'bg-blue-50 border-l-4 border-l-blue-400 border-t-border border-r-border border-b-border'); ?>">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <?php if(!$notifikasi->dibaca): ?>
                                    <span class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></span>
                                <?php endif; ?>
                                <h3 class="text-sm font-medium text-foreground truncate"><?php echo e($notifikasi->judul); ?></h3>
                            </div>
                            <p class="text-sm text-muted-foreground mt-1"><?php echo e($notifikasi->pesan); ?></p>
                            <div class="flex items-center gap-3 mt-2">
                                <span class="text-xs text-muted-foreground"><?php echo e($notifikasi->created_at->diffForHumans()); ?></span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-muted text-muted-foreground">
                                    <?php echo e($notifikasi->tipe); ?>

                                </span>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <?php if(!$notifikasi->dibaca): ?>
                                <form method="POST" action="<?php echo e(route('notifikasi.read', $notifikasi)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-1.5 text-xs font-medium h-8 hover:bg-accent transition-colors">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-xs text-muted-foreground">Dibaca <?php echo e($notifikasi->dibaca_at?->diffForHumans()); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-lg border border-border bg-background shadow-sm p-8 text-center">
                    <svg class="w-12 h-12 text-muted-foreground/50 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <p class="text-sm text-muted-foreground">Tidak ada notifikasi.</p>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="flex justify-center">
            <?php echo e($notifikasis->withQueryString()->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/notifikasi/index.blade.php ENDPATH**/ ?>