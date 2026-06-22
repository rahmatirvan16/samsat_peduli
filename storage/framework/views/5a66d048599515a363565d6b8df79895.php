<?php $__env->startSection('title', 'Edit Profil Wajib Pajak'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="profilEditForm()" class="max-w-3xl mx-auto">
    
    <?php if($wajibPajak): ?>
        <?php switch($wajibPajak->status_verifikasi):
            case ('pending'): ?>
                <div class="mb-6 p-4 bg-yellow-50 border-2 border-yellow-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm text-yellow-800 font-semibold">Menunggu Verifikasi</p>
                            <p class="text-sm text-yellow-700 mt-0.5">Data Anda sedang menunggu verifikasi oleh BPKA. Setiap perubahan akan mengubah status menjadi <strong>"Pengajuan Verifikasi Kembali"</strong>.</p>
                        </div>
                    </div>
                </div>
                <?php break; ?>
            <?php case ('belum_tersirehsos'): ?>
                <div class="mb-6 p-4 bg-blue-50 border-2 border-blue-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm text-blue-800 font-semibold">Belum Terdaftar SIREHSOS</p>
                            <p class="text-sm text-blue-700 mt-0.5">Data Anda belum terdaftar di SIREHSOS. Silakan lengkapi data atau hubungi BPKA.</p>
                        </div>
                    </div>
                </div>
                <?php break; ?>
            <?php case ('terdaftar_sirehsos'): ?>
                <div class="mb-6 p-4 bg-emerald-50 border-2 border-emerald-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-emerald-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm text-emerald-800 font-semibold">Terverifikasi</p>
                            <p class="text-sm text-emerald-700 mt-0.5">Data Anda telah terverifikasi. Setiap perubahan akan mengubah status menjadi <strong>"Pengajuan Verifikasi Kembali"</strong> dan memerlukan verifikasi ulang oleh BPKA.</p>
                        </div>
                    </div>
                </div>
                <?php break; ?>
            <?php case ('ditolak'): ?>
                <div class="mb-6 p-5 bg-red-50 border-2 border-red-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-base font-semibold text-red-800">Verifikasi Ditolak</h3>
                            <p class="text-sm text-red-700 mt-1">
                                <?php echo e($wajibPajak->catatan_verifikasi ?? 'Tidak ada keterangan tambahan dari BPKA.'); ?>

                            </p>
                            <p class="text-sm text-red-600 mt-2 font-medium">Silakan perbaiki data Anda dan kirim ulang untuk verifikasi.</p>
                        </div>
                    </div>
                </div>
                <?php break; ?>
            <?php case ('pengajuan_ulang'): ?>
                <div class="mb-6 p-4 bg-orange-50 border-2 border-orange-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-orange-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <div>
                            <p class="text-sm text-orange-800 font-semibold">Pengajuan Verifikasi Kembali</p>
                            <p class="text-sm text-orange-700 mt-0.5">Data profil Anda telah diperbarui dan sedang menunggu verifikasi ulang oleh BPKA. Perubahan lebih lanjut akan memperbarui permintaan verifikasi Anda.</p>
                        </div>
                    </div>
                </div>
                <?php break; ?>
        <?php endswitch; ?>
    <?php endif; ?>

    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-foreground">Edit Data Profil</h1>
        <p class="text-sm text-muted-foreground mt-1">Perbarui data diri Anda</p>
    </div>

    <form action="<?php echo e(route('wp.profil.update')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border">
                <h2 class="text-lg font-semibold">Data Pribadi</h2>
                <p class="text-xs text-muted-foreground mt-0.5">Verifikasi melalui NIK via Si Rehsos</p>
            </div>
            <div class="p-6 space-y-4">
                
                <div>
                    <label class="block text-sm font-medium text-foreground mb-1">NIK</label>
                    <div class="h-10 flex items-center px-3 rounded-lg border border-border bg-muted/50 text-sm font-mono">
                        <?php echo e($wajibPajak->nik); ?>

                    </div>
                    <p class="text-xs text-muted-foreground mt-1">NIK tidak dapat diubah</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-foreground mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" value="<?php echo e(old('nama_lengkap', $wajibPajak->nama_lengkap)); ?>" x-model="form.nama_lengkap"
                               class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                        <?php $__errorArgs = ['nama_lengkap'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-foreground mb-1">No. Telepon / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="tel" name="telepon" id="telepon" value="<?php echo e(old('telepon', $wajibPajak->telepon)); ?>" x-model="form.telepon"
                               class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"
                               placeholder="08xxxxxxxxxx">
                        <?php $__errorArgs = ['telepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-medium text-foreground mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="<?php echo e(old('tempat_lahir', $wajibPajak->tempat_lahir)); ?>" x-model="form.tempat_lahir"
                               class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                        <?php $__errorArgs = ['tempat_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-foreground mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?php echo e(old('tanggal_lahir', $wajibPajak->tanggal_lahir?->format('Y-m-d'))); ?>" x-model="form.tanggal_lahir"
                               class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                        <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div>
                    <label for="jenis_disabilitas" class="block text-sm font-medium text-foreground mb-1">Jenis Disabilitas <span class="text-red-500">*</span></label>
                    <select name="jenis_disabilitas" id="jenis_disabilitas" x-model="form.jenis_disabilitas"
                            class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                        <option value="">-- Pilih Jenis Disabilitas --</option>
                        <option value="fisik" <?php echo e(old('jenis_disabilitas', $wajibPajak->jenis_disabilitas) === 'fisik' ? 'selected' : ''); ?>>Fisik</option>
                        <option value="netra" <?php echo e(old('jenis_disabilitas', $wajibPajak->jenis_disabilitas) === 'netra' ? 'selected' : ''); ?>>Netra</option>
                        <option value="rungu" <?php echo e(old('jenis_disabilitas', $wajibPajak->jenis_disabilitas) === 'rungu' ? 'selected' : ''); ?>>Rungu</option>
                        <option value="wicara" <?php echo e(old('jenis_disabilitas', $wajibPajak->jenis_disabilitas) === 'wicara' ? 'selected' : ''); ?>>Wicara</option>
                        <option value="mental" <?php echo e(old('jenis_disabilitas', $wajibPajak->jenis_disabilitas) === 'mental' ? 'selected' : ''); ?>>Mental</option>
                        <option value="berbagai" <?php echo e(old('jenis_disabilitas', $wajibPajak->jenis_disabilitas) === 'berbagai' ? 'selected' : ''); ?>>Berbagai</option>
                    </select>
                    <?php $__errorArgs = ['jenis_disabilitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium text-foreground mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <textarea name="alamat" id="alamat" rows="2" x-model="form.alamat"
                              class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"><?php echo e(old('alamat', $wajibPajak->alamat)); ?></textarea>
                    <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-foreground mb-1">Foto KTP</label>
                    <p class="text-xs text-muted-foreground mb-2">Kosongkan jika tidak ingin mengubah foto KTP.</p>
                    <div class="flex gap-2">
                        <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-11 rounded-lg border-2 border-dashed border-border hover:border-primary/50 hover:bg-primary/5 transition-colors text-sm text-muted-foreground">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Pilih File
                            <input type="file" accept="image/*,.pdf" class="hidden" @change="previewFile($event, 'ktp')">
                        </label>
                        <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-11 rounded-lg border-2 border-dashed border-primary/40 bg-primary/5 hover:bg-primary/10 transition-colors text-sm text-primary font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Ambil Foto
                            <input type="file" accept="image/*" capture="environment" class="hidden" @change="previewCapture($event, 'ktp')">
                        </label>
                    </div>
                    <input type="file" name="foto_ktp" class="hidden">
                    <p class="text-xs text-muted-foreground mt-1">JPG, PNG, atau PDF. Maks 5MB.</p>
                    <?php $__errorArgs = ['foto_ktp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <template x-if="previews.ktp">
                        <div class="preview-box">
                            <img :src="previews.ktp" alt="Preview KTP">
                            <button type="button" class="preview-x" @click="removePreview('ktp')">&times;</button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        
        <div class="flex justify-between mt-6">
            <a href="<?php echo e(route('wp.dashboard')); ?>"
               class="inline-flex items-center gap-2 px-5 py-2.5 border border-border rounded-lg text-sm font-medium hover:bg-muted/50 transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .preview-box { position: relative; margin-top: 0.5rem; border-radius: 0.75rem; overflow: hidden; border: 1px solid var(--c-border); }
    .preview-box img { width: 100%; max-height: 16rem; object-fit: contain; }
    .preview-x { position: absolute; top: 0.5rem; right: 0.5rem; background: #ef4444; color: #fff; border-radius: 9999px; width: 1.75rem; height: 1.75rem; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; cursor: pointer; border: none; }
    .preview-x:hover { background: #dc2626; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('profilEditForm', () => ({
        form: {
            nama_lengkap: '<?php echo e(old("nama_lengkap", $wajibPajak->nama_lengkap)); ?>',
            telepon: '<?php echo e(old("telepon", $wajibPajak->telepon)); ?>',
            tempat_lahir: '<?php echo e(old("tempat_lahir", $wajibPajak->tempat_lahir)); ?>',
            tanggal_lahir: '<?php echo e(old("tanggal_lahir", $wajibPajak->tanggal_lahir?->format("Y-m-d"))); ?>',
            jenis_disabilitas: '<?php echo e(old("jenis_disabilitas", $wajibPajak->jenis_disabilitas)); ?>',
            alamat: '<?php echo e(old("alamat", $wajibPajak->alamat)); ?>',
        },
        previews: { ktp: null },

        previewFile(event, key) {
            const file = event.target.files[0];
            if (!file) return;
            this._setFileAndPreview(file, key);
        },
        previewCapture(event, key) {
            const file = event.target.files[0];
            if (!file) return;
            this._setFileAndPreview(file, key);
            event.target.value = '';
        },
        _setFileAndPreview(file, key) {
            const nameMap = { ktp: 'foto_ktp' };
            const hiddenInput = document.querySelector('input[name="' + nameMap[key] + '"]');
            if (hiddenInput) { const dt = new DataTransfer(); dt.items.add(file); hiddenInput.files = dt.files; }
            const reader = new FileReader();
            reader.onload = (e) => { this.previews[key] = e.target.result; };
            reader.readAsDataURL(file);
        },
        removePreview(key) {
            this.previews[key] = null;
            const nameMap = { ktp: 'foto_ktp' };
            const hiddenInput = document.querySelector('input[name="' + nameMap[key] + '"]');
            if (hiddenInput) hiddenInput.value = '';
        },
    }));
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/wp/profil-edit.blade.php ENDPATH**/ ?>