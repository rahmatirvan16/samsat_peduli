<?php $__env->startSection('title', 'Dashboard Wajib Pajak'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="{ activeTab: 'status' }">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-foreground">Dashboard Wajib Pajak</h1>
        <p class="text-sm text-muted-foreground mt-1">Selamat datang, <?php echo e(auth()->user()->name); ?></p>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        <div class="bg-background border border-border rounded-lg shadow-sm p-6">
            <div class="text-sm text-muted-foreground">Status Verifikasi</div>
            <div class="text-xl font-semibold mt-1">
                <?php if($wajibPajak): ?>
                    <?php switch($statusVerifikasi):
                        case ('pending'): ?>
                            <span class="text-yellow-600">Menunggu Verifikasi</span>
                            <?php break; ?>
                        <?php case ('belum_tersirehsos'): ?>
                            <span class="text-blue-600">Belum Terdaftar SIREHSOS</span>
                            <?php break; ?>
                        <?php case ('terdaftar_sirehsos'): ?>
                            <span class="text-emerald-600">Terdaftar SIREHSOS</span>
                            <?php break; ?>
                        <?php case ('ditolak'): ?>
                            <span class="text-red-600">Ditolak</span>
                            <?php break; ?>
                        <?php case ('pengajuan_ulang'): ?>
                            <span class="text-orange-600">Pengajuan Verifikasi Kembali</span>
                            <?php break; ?>
                        <?php default: ?>
                            <span class="text-muted-foreground">-</span>
                    <?php endswitch; ?>
                <?php else: ?>
                    <span class="text-muted-foreground">Belum Terdaftar</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-background border border-border rounded-lg shadow-sm p-6">
            <div class="text-sm text-muted-foreground">Jumlah Pajak</div>
            <div class="text-xl font-semibold mt-1"><?php echo e($jumlahPajak); ?></div>
        </div>
    </div>

    
    <?php if($wajibPajak && $wajibPajak->status_verifikasi === 'ditolak'): ?>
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
                    <a href="<?php echo e(route('wp.profil.edit')); ?>"
                       class="inline-flex items-center gap-1 mt-3 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Perbaiki Data Profil
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($wajibPajak): ?>
        <?php
            $pajakMauKadaluarsa = $pajaks->filter(function($p) {
                if (in_array($p->status, ['lunas','donasi_diterima'])) return false;
                $sisa = $p->sisaHari();
                return $sisa !== null && $sisa <= 7 && $sisa >= 0;
            });
            $pajakKadaluarsa = $pajaks->filter(function($p) {
                if (in_array($p->status, ['lunas','donasi_diterima'])) return false;
                return $p->isExpired();
            });
        ?>

        <?php $__currentLoopData = $pajakKadaluarsa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pExpired): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mb-4 p-4 bg-red-50 border-2 border-red-200 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-red-800">Tagihan Pajak Kadaluarsa</p>
                    <p class="text-xs text-red-700 mt-0.5">
                        Masa berlaku tagihan kendaraan <strong><?php echo e($pExpired->kendaraan?->nomor_polisi); ?></strong>
                        telah berakhir pada <?php echo e($pExpired->masa_berlaku_pembayaran->format('d M Y')); ?>.
                        Hubungi petugas BPKA untuk pembaruan tagihan.
                    </p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php $__currentLoopData = $pajakMauKadaluarsa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pSegera): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $sisa = $pSegera->sisaHari(); ?>
            <div class="mb-4 p-4 <?php echo e($sisa <= 3 ? 'bg-red-50 border-red-200' : 'bg-amber-50 border-amber-200'); ?> border-2 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 <?php echo e($sisa <= 3 ? 'text-red-500' : 'text-amber-500'); ?> mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold <?php echo e($sisa <= 3 ? 'text-red-800' : 'text-amber-800'); ?>">
                        Masa Berlaku Tagihan Segera Berakhir
                    </p>
                    <p class="text-xs <?php echo e($sisa <= 3 ? 'text-red-700' : 'text-amber-700'); ?> mt-0.5">
                        Tagihan kendaraan <strong><?php echo e($pSegera->kendaraan?->nomor_polisi); ?></strong>
                        akan kadaluarsa dalam <strong><?php echo e($sisa); ?> hari</strong>
                        (<?php echo e($pSegera->masa_berlaku_pembayaran->format('d M Y')); ?>).
                        Segera lakukan pembayaran sebelum masa berlaku habis.
                    </p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    
    <?php if($wajibPajak && $wajibPajak->status_verifikasi === 'pengajuan_ulang'): ?>
        <div class="mb-6 p-5 bg-orange-50 border-2 border-orange-200 rounded-lg">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-orange-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <div>
                    <h3 class="text-base font-semibold text-orange-800">Permintaan Perubahan Data</h3>
                    <p class="text-sm text-orange-700 mt-1">
                        Data profil Anda telah diperbarui dan sedang menunggu verifikasi ulang oleh BPKA.
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="border-b border-border mb-6">
        <nav class="flex gap-6">
            <button @click="activeTab = 'status'"
                    :class="activeTab === 'status' ? 'border-primary text-foreground' : 'border-transparent text-muted-foreground hover:text-foreground'"
                    class="pb-3 border-b-2 text-sm font-medium transition-colors">
                Status Pendaftaran
            </button>
            <button @click="activeTab = 'pajak'"
                    :class="activeTab === 'pajak' ? 'border-primary text-foreground' : 'border-transparent text-muted-foreground hover:text-foreground'"
                    class="pb-3 border-b-2 text-sm font-medium transition-colors">
                Pajak Saya
            </button>
        </nav>
    </div>

    
    <div x-show="activeTab === 'status'" x-transition>
        <?php if(!$wajibPajak): ?>
            <div class="bg-background border border-border rounded-lg shadow-sm p-6 text-center">
                <p class="text-muted-foreground mb-4">Anda belum terdaftar sebagai Wajib Pajak.</p>
                <a href="<?php echo e(route('wp.pendaftaran')); ?>" class="inline-flex items-center px-4 py-2 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90">
                    Daftar Sekarang
                </a>
            </div>
        <?php else: ?>
            <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Data Pendaftaran</h2>
                    <a href="<?php echo e(route('wp.profil.edit')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary text-primary-foreground rounded-lg text-xs font-medium hover:bg-primary/90 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Profil
                    </a>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-muted-foreground">NIK</div>
                            <div class="font-medium"><?php echo e($wajibPajak->nik); ?></div>
                        </div>
                        <div>
                            <div class="text-sm text-muted-foreground">Nama Lengkap</div>
                            <div class="font-medium"><?php echo e($wajibPajak->nama_lengkap); ?></div>
                        </div>
                        <div>
                            <div class="text-sm text-muted-foreground">Jenis Disabilitas</div>
                            <div class="font-medium"><?php echo e(ucfirst($wajibPajak->jenis_disabilitas)); ?></div>
                        </div>
                        <div>
                            <div class="text-sm text-muted-foreground">Alamat</div>
                            <div class="font-medium"><?php echo e($wajibPajak->alamat); ?></div>
                        </div>
                        <div>
                            <div class="text-sm text-muted-foreground">Tempat, Tanggal Lahir</div>
                            <div class="font-medium"><?php echo e($wajibPajak->tempat_lahir); ?>, <?php echo e($wajibPajak->tanggal_lahir?->format('d M Y')); ?></div>
                        </div>
                        <div>
                            <div class="text-sm text-muted-foreground">Catatan Verifikasi</div>
                            <div class="font-medium"><?php echo e($wajibPajak->catatan_verifikasi ?? '-'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    
    <div x-show="activeTab === 'pajak'" x-transition>
        <?php if($pajaks->count() > 0): ?>
            <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-muted/50">
                            <tr>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tahun Pajak</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nominal Total</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Masa Berlaku</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <?php $__currentLoopData = $pajaks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pajak): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-muted/30">
                                <td class="px-4 py-3"><?php echo e($pajak->kendaraan?->merek); ?> <?php echo e($pajak->kendaraan?->tipe); ?> (<?php echo e($pajak->kendaraan?->nomor_polisi); ?>)</td>
                                <td class="px-4 py-3"><?php echo e($pajak->tahun_pajak); ?></td>
                                <td class="px-4 py-3">Rp <?php echo e(number_format($pajak->nominal_total, 0, ',', '.')); ?></td>
                                <td class="px-4 py-3">
                                    <?php switch($pajak->status):
                                        case ('belum_bayar'): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Belum Bayar</span>
                                            <?php break; ?>
                                        <?php case ('menunggu_donasi'): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Menunggu Donasi</span>
                                            <?php break; ?>
                                        <?php case ('donasi_diterima'): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Donasi Diterima</span>
                                            <?php break; ?>
                                        <?php case ('lunas'): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Lunas</span>
                                            <?php break; ?>
                                        <?php default: ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700"><?php echo e(ucfirst(str_replace('_', ' ', $pajak->status))); ?></span>
                                    <?php endswitch; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if($pajak->masa_berlaku_pembayaran): ?>
                                        <?php $sisa = $pajak->sisaHari(); ?>
                                        <span class="<?php echo e($sisa !== null && $sisa <= 3 ? 'text-red-600 font-semibold' : ($sisa !== null && $sisa <= 7 ? 'text-amber-600 font-semibold' : '')); ?>">
                                            <?php echo e($pajak->masa_berlaku_pembayaran->format('d M Y')); ?>

                                        </span>
                                        <?php if($sisa !== null && $sisa <= 7 && $sisa >= 0): ?>
                                            <span class="block text-xs <?php echo e($sisa <= 3 ? 'text-red-500' : 'text-amber-500'); ?>">⚠ <?php echo e($sisa); ?> hari lagi</span>
                                        <?php elseif($pajak->isExpired()): ?>
                                            <span class="block text-xs text-red-500">Kadaluarsa</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-background border border-border rounded-lg shadow-sm p-6 text-center">
                <p class="text-muted-foreground">Belum ada data pajak.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/wp/dashboard.blade.php ENDPATH**/ ?>