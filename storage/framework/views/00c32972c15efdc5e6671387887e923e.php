<?php $__env->startSection('title', 'Profil Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-foreground">Profil Saya</h2>
        <p class="text-sm text-muted-foreground mt-1">Kelola nama dan password akun Anda</p>
    </div>

    
    <?php if(session('status') === 'profile-updated'): ?>
        <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
            Nama berhasil diperbarui.
        </div>
    <?php endif; ?>
    <?php if(session('status') === 'password-updated'): ?>
        <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
            Password berhasil diperbarui.
        </div>
    <?php endif; ?>

    
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Ubah Nama</h3>
            <p class="text-xs text-muted-foreground mt-0.5">Nama yang ditampilkan di seluruh aplikasi</p>
        </div>
        <form method="POST" action="<?php echo e(route('profile.update')); ?>" class="px-6 py-5 space-y-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            
            <div>
                <label for="name" class="block text-sm font-medium text-foreground mb-1.5">Nama</label>
                <input type="text" id="name" name="name"
                       value="<?php echo e(old('name', $user->name)); ?>"
                       class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       required autocomplete="name">
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors">
                    Simpan Nama
                </button>
            </div>
        </form>
    </div>

    
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Ubah Password</h3>
            <p class="text-xs text-muted-foreground mt-0.5">Gunakan password yang panjang dan unik untuk keamanan akun</p>
        </div>
        <form method="POST" action="<?php echo e(route('password.update')); ?>" class="px-6 py-5 space-y-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <div>
                <label for="current_password" class="block text-sm font-medium text-foreground mb-1.5">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password"
                       class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring <?php if($errors->updatePassword->has('current_password')): ?> border-red-400 <?php endif; ?>"
                       autocomplete="current-password">
                <?php if($errors->updatePassword->has('current_password')): ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($errors->updatePassword->first('current_password')); ?></p>
                <?php endif; ?>
            </div>

            
            <div>
                <label for="password" class="block text-sm font-medium text-foreground mb-1.5">Password Baru</label>
                <input type="password" id="password" name="password"
                       class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring <?php if($errors->updatePassword->has('password')): ?> border-red-400 <?php endif; ?>"
                       autocomplete="new-password">
                <?php if($errors->updatePassword->has('password')): ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($errors->updatePassword->first('password')); ?></p>
                <?php endif; ?>
            </div>

            
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-foreground mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring <?php if($errors->updatePassword->has('password_confirmation')): ?> border-red-400 <?php endif; ?>"
                       autocomplete="new-password">
                <?php if($errors->updatePassword->has('password_confirmation')): ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($errors->updatePassword->first('password_confirmation')); ?></p>
                <?php endif; ?>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/profile/edit.blade.php ENDPATH**/ ?>