<?php
    $unreadCount = auth()->user()->unreadNotifications()->count();
?>

<header class="h-16 flex items-center justify-between px-6 bg-white border-b border-blue-100 shadow-sm">
    <div class="flex items-center gap-2">
        <h1 class="text-lg font-semibold text-foreground"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
    </div>

    <div class="flex items-center gap-4">
        <a href="<?php echo e(route('notifikasi.index')); ?>" class="relative p-2 rounded-lg hover:bg-accent transition-colors">
            <svg class="w-5 h-5 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <?php if($unreadCount > 0): ?>
                <span class="absolute -top-0.5 -right-0.5 w-5 h-5 rounded-full bg-destructive text-destructive-foreground text-xs flex items-center justify-center font-medium"><?php echo e($unreadCount > 9 ? '9+' : $unreadCount); ?></span>
            <?php endif; ?>
        </a>

        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-medium">
                <?php echo e(strtoupper(auth()->user()->name[0])); ?>

            </div>
            <div class="hidden sm:block">
                <div class="text-sm font-medium text-foreground"><?php echo e(auth()->user()->name); ?></div>
                <div class="text-xs text-muted-foreground"><?php echo e(auth()->user()->roles->first()?->name); ?></div>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="ml-2">
            <?php echo csrf_field(); ?>
            <button type="submit" class="p-2 rounded-lg hover:bg-accent transition-colors text-muted-foreground hover:text-foreground" title="Logout">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>
    </div>
</header>
<?php /**PATH /var/www/html/resources/views/layouts/header.blade.php ENDPATH**/ ?>