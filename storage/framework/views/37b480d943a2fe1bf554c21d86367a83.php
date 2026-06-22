<?php $__env->startSection('title', 'Pajak'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-foreground">Pajak</h2>
            <p class="text-sm text-muted-foreground mt-1">Kelola pengajuan pajak, verifikasi donasi, dan pembayaran wajib pajak</p>
        </div>

        
        <div class="border-b border-border">
            <nav class="flex gap-1 overflow-x-auto -mb-px">
                <?php
                    $tabs = [
                        'bayar_sendiri'     => ['label' => 'Bayar Sendiri',       'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'text-indigo-600'],
                        'menunggu_donasi'   => ['label' => 'Menunggu Donasi CSR', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'text-yellow-600'],
                        'verifikasi_donasi' => ['label' => 'Verifikasi Donasi',   'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'color' => 'text-purple-600'],
                        'lunas'             => ['label' => 'Lunas',               'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-emerald-600'],
                    ];
                    $tabColors = [
                        'bayar_sendiri'     => 'bg-indigo-100 text-indigo-700',
                        'menunggu_donasi'   => 'bg-yellow-100 text-yellow-700',
                        'verifikasi_donasi' => 'bg-purple-100 text-purple-700',
                        'lunas'             => 'bg-emerald-100 text-emerald-700',
                    ];
                ?>

                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('admin.pembayaran-donasi', ['tab' => $key])); ?>"
                       class="flex items-center gap-2 px-4 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors
                              <?php echo e($key === $tab ? 'border-primary text-foreground' : 'border-transparent text-muted-foreground hover:text-foreground hover:border-muted-foreground/30'); ?>">
                        <svg class="w-4 h-4 <?php echo e($key === $tab ? $t['color'] : ''); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($t['icon']); ?>"/>
                        </svg>
                        <?php echo e($t['label']); ?>

                        <span class="ml-1 px-2 py-0.5 rounded-full text-xs font-semibold <?php echo e($key === $tab ? $tabColors[$key] : 'bg-muted text-muted-foreground'); ?>">
                            <?php echo e($tabCounts[$key]); ?>

                        </span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm p-4">
            <form method="GET" action="<?php echo e(route('admin.pembayaran-donasi')); ?>" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="tab" value="<?php echo e($tab); ?>">
                <div class="flex-1">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                           placeholder="Cari nama WP, NIK<?php echo e($tab !== 'verifikasi_donasi' ? ', atau nopol' : ''); ?>..."
                           class="w-full h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring">
                </div>
                <button type="submit" class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90">Cari</button>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('admin.pembayaran-donasi', ['tab' => $tab])); ?>" class="h-9 px-4 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent flex items-center justify-center">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="overflow-x-auto">

                <?php if($tab === 'verifikasi_donasi'): ?>
                    
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-border bg-muted/50">
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Wajib Pajak</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">NIK</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">CSR / Perusahaan</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nominal Pajak</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nominal Donasi</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Bukti Transfer</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $donasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $donasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="border-b border-border hover:bg-muted/30 transition-colors align-top">
                                    <td class="px-4 py-3"><?php echo e($donasis->firstItem() + $index); ?></td>
                                    <td class="px-4 py-3 font-medium"><?php echo e($donasi->wajibPajak->nama_lengkap ?? '-'); ?></td>
                                    <td class="px-4 py-3 font-mono text-xs"><?php echo e($donasi->wajibPajak->nik ?? '-'); ?></td>
                                    <td class="px-4 py-3">
                                        <div><?php echo e($donasi->csrUser->name ?? '-'); ?></div>
                                        <div class="text-xs text-muted-foreground"><?php echo e($donasi->perusahaan->nama_perusahaan ?? '-'); ?></div>
                                    </td>
                                    <td class="px-4 py-3 font-mono"><?php echo e($donasi->pajakKendaraan->kendaraan->nomor_polisi ?? '-'); ?></td>
                                    <td class="px-4 py-3">Rp <?php echo e(number_format($donasi->nominal_pajak, 0, ',', '.')); ?></td>
                                    <td class="px-4 py-3 font-medium text-green-600">Rp <?php echo e(number_format($donasi->nominal_donasi, 0, ',', '.')); ?></td>
                                    <td class="px-4 py-3">
                                        <?php if($donasi->bukti_transfer_path): ?>
                                            <a href="<?php echo e(route('files.download', ['bukti_transfer', $donasi->id])); ?>"
                                               target="_blank"
                                               class="inline-flex items-center gap-1 text-xs font-medium text-primary hover:underline">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                                Lihat Bukti
                                            </a>
                                        <?php else: ?>
                                            <span class="text-xs text-muted-foreground">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="space-y-2">
                                            <form method="POST" action="<?php echo e(route('admin.pembayaran-donasi.konfirmasi', $donasi)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <div class="space-y-1.5">
                                                    <input type="text" name="keterangan" placeholder="Catatan (opsional)"
                                                           class="h-8 w-40 rounded-md border border-input bg-background px-2 text-xs placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring">
                                                    <button type="submit"
                                                            class="w-full h-8 px-3 rounded-md bg-green-600 text-white text-xs font-medium hover:bg-green-700 transition-colors"
                                                            onclick="return confirm('Konfirmasi dan proses donasi ini sebagai lunas?')">
                                                        Proses Lunas
                                                    </button>
                                                </div>
                                            </form>
                                            <form method="POST" action="<?php echo e(route('admin.pembayaran-donasi.tolak', $donasi)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit"
                                                        class="w-full h-8 px-3 rounded-md border border-destructive text-destructive text-xs font-medium hover:bg-destructive hover:text-destructive-foreground transition-colors"
                                                        onclick="return confirm('Tolak donasi ini?')">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="9" class="px-4 py-8 text-center text-muted-foreground">Tidak ada donasi yang menunggu konfirmasi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <?php if($donasis->hasPages()): ?>
                        <div class="px-4 py-3 border-t border-border">
                            <?php echo e($donasis->withQueryString()->links()); ?>

                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-border bg-muted/50">
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Wajib Pajak</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">NIK</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Total</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Jenis</th>
                                <?php if($tab === 'lunas'): ?>
                                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                                <?php else: ?>
                                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Bukti Bayar</th>
                                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $pajaks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pajak): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $nominalTerisi = $pajak->nominal_total && $pajak->nominal_total > 0;
                                    $tabBerwarna   = in_array($tab, ['bayar_sendiri', 'menunggu_donasi']);
                                    $expired       = $pajak->isExpired();
                                    if ($tabBerwarna) {
                                        if ($expired) {
                                            // Kadaluarsa — kuning meski sudah ada nominal
                                            $rowClass = 'border-b border-border bg-yellow-50 hover:bg-yellow-100 transition-colors';
                                        } elseif ($nominalTerisi) {
                                            $rowClass = 'border-b border-border bg-green-50 hover:bg-green-100 transition-colors';
                                        } else {
                                            $rowClass = 'border-b border-border bg-yellow-50 hover:bg-yellow-100 transition-colors';
                                        }
                                    } else {
                                        $rowClass = 'border-b border-border hover:bg-muted/30 transition-colors';
                                    }
                                ?>
                                <tr class="<?php echo e($rowClass); ?>">
                                    <td class="px-4 py-3"><?php echo e($pajaks->firstItem() + $index); ?></td>
                                    <td class="px-4 py-3 font-medium"><?php echo e($pajak->wajibPajak->nama_lengkap ?? '-'); ?></td>
                                    <td class="px-4 py-3 font-mono text-xs"><?php echo e($pajak->wajibPajak->nik ?? '-'); ?></td>
                                    <td class="px-4 py-3 font-mono"><?php echo e($pajak->kendaraan->nomor_polisi ?? '-'); ?></td>
                                    <td class="px-4 py-3 font-medium">
                                        <?php if($tabBerwarna && !$nominalTerisi): ?>
                                            <span class="text-xs text-yellow-700 font-medium">Belum diisi</span>
                                        <?php else: ?>
                                            Rp <?php echo e(number_format($pajak->nominal_total, 0, ',', '.')); ?>

                                            <?php if($expired): ?>
                                                <div class="mt-0.5">
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700">Kadaluarsa</span>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?php if($pajak->jenis_pembayaran === 'csr_bayar'): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">CSR Donasi</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">Bayar Sendiri</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if($tab !== 'lunas'): ?>
                                        <td class="px-4 py-3">
                                            <?php if($tabBerwarna): ?>
                                                <?php if($pajak->bukti_pembayaran_path): ?>
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        Sudah Upload
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        Belum Upload
                                                    </span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3">
                                            <a href="<?php echo e(route('admin.pajak.show', $pajak)); ?>"
                                               class="inline-flex items-center h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                                                Proses
                                            </a>
                                        </td>
                                    <?php else: ?>
                                        <td class="px-4 py-3">
                                            <a href="<?php echo e(route('admin.pajak.show', $pajak)); ?>"
                                               class="inline-flex items-center h-8 px-3 rounded-md border border-input bg-background text-xs font-medium hover:bg-accent transition-colors">
                                                Detail
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="<?php echo e($tab !== 'lunas' ? 8 : 7); ?>" class="px-4 py-8 text-center text-muted-foreground">
                                        Tidak ada data pada tab ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <?php if($pajaks->hasPages()): ?>
                        <div class="px-4 py-3 border-t border-border">
                            <?php echo e($pajaks->withQueryString()->links()); ?>

                        </div>
                    <?php endif; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/pembayaran-donasi.blade.php ENDPATH**/ ?>