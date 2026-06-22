<?php $__env->startSection('title', 'Detail Verifikasi - ' . $wajibPajak->nama_lengkap); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-muted-foreground mb-1">
                    <a href="<?php echo e(route('bpka.verifikasi', ['tab' => $tab ?? 'pending'])); ?>" class="hover:text-foreground transition-colors">Verifikasi</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span>Detail</span>
                </div>
                <h2 class="text-2xl font-bold text-foreground"><?php echo e($wajibPajak->nama_lengkap); ?></h2>
            </div>
            <a href="<?php echo e(route('bpka.verifikasi', ['tab' => $tab ?? 'pending'])); ?>" class="h-9 px-4 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-foreground">Data Wajib Pajak</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">NIK</label>
                        <p class="mt-1 text-sm font-mono"><?php echo e($wajibPajak->nik); ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">Nama Lengkap</label>
                        <p class="mt-1 text-sm"><?php echo e($wajibPajak->nama_lengkap); ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">Tempat, Tanggal Lahir</label>
                        <p class="mt-1 text-sm"><?php echo e($wajibPajak->tempat_lahir); ?>, <?php echo e($wajibPajak->tanggal_lahir->format('d M Y')); ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">Jenis Disabilitas</label>
                        <p class="mt-1 text-sm"><?php echo e($wajibPajak->jenis_disabilitas); ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">Telepon</label>
                        <p class="mt-1 text-sm"><?php echo e($wajibPajak->telepon); ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">Alamat</label>
                        <p class="mt-1 text-sm"><?php echo e($wajibPajak->alamat); ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">Status Verifikasi</label>
                        <p class="mt-1">
                            <?php
                                $statusConfig = [
                                    'pending' => ['label' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'],
                                    'belum_tersirehsos' => ['label' => 'Belum SIREHSOS', 'class' => 'bg-red-100 text-red-800'],
                                    'terdaftar_sirehsos' => ['label' => 'Terverifikasi', 'class' => 'bg-green-100 text-green-800'],
                                    'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-800'],
                                    'pengajuan_ulang' => ['label' => 'Verifikasi Ulang', 'class' => 'bg-orange-100 text-orange-800'],
                                ];
                                $config = $statusConfig[$wajibPajak->status_verifikasi] ?? ['label' => $wajibPajak->status_verifikasi, 'class' => 'bg-gray-100 text-gray-800'];
                            ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($config['class']); ?>">
                                <?php echo e($config['label']); ?>

                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if($wajibPajak->verified_at): ?>
            <div class="bg-muted/50 rounded-lg border border-border p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-muted-foreground mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-foreground">Riwayat Verifikasi Terakhir</p>
                        <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted-foreground">
                            <span>Diverifikasi oleh: <strong class="text-foreground"><?php echo e($wajibPajak->bpka?->name ?? '-'); ?></strong></span>
                            <span>Tanggal: <strong class="text-foreground"><?php echo e($wajibPajak->verified_at->format('d M Y H:i')); ?></strong></span>
                        </div>
                        <?php if($wajibPajak->catatan_verifikasi): ?>
                            <p class="mt-1 text-sm text-muted-foreground">Catatan: <em class="text-foreground"><?php echo e($wajibPajak->catatan_verifikasi); ?></em></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if($wajibPajak->status_verifikasi === 'pengajuan_ulang'): ?>
            <div class="bg-orange-50 border-2 border-orange-200 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-orange-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <div>
                        <p class="text-sm text-orange-800 font-semibold">Permintaan Verifikasi Ulang</p>
                        <p class="text-sm text-orange-700 mt-0.5">WP ini telah mengubah data profilnya dan memerlukan verifikasi ulang.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-foreground">Ubah Status Verifikasi</h3>
            </div>
            <form method="POST" action="<?php echo e(route('bpka.verifikasi.update', $wajibPajak)); ?>" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="tab" value="<?php echo e($tab ?? 'pending'); ?>">

                
                <div class="flex items-center gap-2">
                    <span class="text-sm text-muted-foreground">Status saat ini:</span>
                    <?php
                        $currentStatusConfig = [
                            'pending' => ['label' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'],
                            'belum_tersirehsos' => ['label' => 'Belum SIREHSOS', 'class' => 'bg-blue-100 text-blue-800'],
                            'terdaftar_sirehsos' => ['label' => 'Terverifikasi', 'class' => 'bg-emerald-100 text-emerald-800'],
                            'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-800'],
                            'pengajuan_ulang' => ['label' => 'Verifikasi Ulang', 'class' => 'bg-orange-100 text-orange-800'],
                        ];
                        $curCfg = $currentStatusConfig[$wajibPajak->status_verifikasi] ?? ['label' => $wajibPajak->status_verifikasi, 'class' => 'bg-gray-100 text-gray-800'];
                    ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($curCfg['class']); ?>">
                        <?php echo e($curCfg['label']); ?>

                    </span>
                </div>

                
                <?php
                    $statusOptions = [
                        'pending' => ['terdaftar_sirehsos', 'belum_tersirehsos', 'ditolak'],
                        'pengajuan_ulang' => ['terdaftar_sirehsos', 'belum_tersirehsos', 'ditolak'],
                        'terdaftar_sirehsos' => ['belum_tersirehsos', 'ditolak'],
                        'belum_tersirehsos' => ['terdaftar_sirehsos', 'ditolak'],
                        'ditolak' => ['terdaftar_sirehsos', 'belum_tersirehsos'],
                    ];
                    $availableOptions = $statusOptions[$wajibPajak->status_verifikasi] ?? ['terdaftar_sirehsos', 'belum_tersirehsos', 'ditolak'];
                    $optionLabels = [
                        'terdaftar_sirehsos' => 'Terdaftar SIREHSOS',
                        'belum_tersirehsos' => 'Belum Tersirehsos',
                        'ditolak' => 'Ditolak',
                    ];
                ?>

                <div class="space-y-3">
                    <label class="text-sm font-medium text-foreground">Ubah ke Status</label>

                    <?php $__currentLoopData = $availableOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-3">
                            <input type="radio" name="status_verifikasi" id="opt_<?php echo e($option); ?>" value="<?php echo e($option); ?>" class="h-4 w-4 text-primary border-input">
                            <label for="opt_<?php echo e($option); ?>" class="text-sm text-foreground"><?php echo e($optionLabels[$option]); ?></label>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php $__errorArgs = ['status_verifikasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-destructive"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="catatan" class="text-sm font-medium text-foreground">Catatan</label>
                    <textarea name="catatan" id="catatan" rows="3" placeholder="Tambahkan catatan (opsional, wajib jika ditolak)..."
                              class="mt-1 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring"></textarea>
                    <?php $__errorArgs = ['catatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-destructive"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="<?php echo e(route('bpka.verifikasi', ['tab' => $tab ?? 'pending'])); ?>" class="h-9 px-4 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent transition-colors flex items-center">
                        Batal
                    </a>
                    <button type="submit" class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/bpka/verifikasi-detail.blade.php ENDPATH**/ ?>