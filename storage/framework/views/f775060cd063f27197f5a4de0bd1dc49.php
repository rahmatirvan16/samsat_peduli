<?php $__env->startSection('title', 'Detail Pajak - ' . ($pajakKendaraan->kendaraan->nomor_polisi ?? '-')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-muted-foreground mb-1">
                    <a href="<?php echo e(route('admin.pembayaran-donasi')); ?>" class="hover:text-foreground transition-colors">Pajak</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span>Detail</span>
                </div>
                <h2 class="text-2xl font-bold text-foreground">Detail Pajak Kendaraan</h2>
            </div>
            <a href="<?php echo e(route('admin.pembayaran-donasi')); ?>" class="h-9 px-4 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-foreground">Data Wajib Pajak</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <label class="text-xs font-medium text-muted-foreground">Nama Lengkap</label>
                        <p class="mt-1 font-medium"><?php echo e($pajakKendaraan->wajibPajak->nama_lengkap ?? '-'); ?></p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-muted-foreground">NIK</label>
                        <p class="mt-1 font-mono"><?php echo e($pajakKendaraan->wajibPajak->nik ?? '-'); ?></p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-muted-foreground">Telepon</label>
                        <p class="mt-1"><?php echo e($pajakKendaraan->wajibPajak->telepon ?? '-'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-foreground">Data Kendaraan</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <label class="text-xs font-medium text-muted-foreground">Nomor Polisi</label>
                        <p class="mt-1 font-mono font-medium"><?php echo e($pajakKendaraan->kendaraan->nomor_polisi ?? '-'); ?></p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-muted-foreground">Jenis</label>
                        <p class="mt-1"><?php echo e($pajakKendaraan->kendaraan->jenis_kendaraan ? ucfirst($pajakKendaraan->kendaraan->jenis_kendaraan) : '-'); ?></p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-muted-foreground">Status Pajak</label>
                        <p class="mt-1">
                            <?php
                                $statusConfig = [
                                    'belum_bayar' => ['label' => 'Belum Bayar', 'class' => 'bg-red-100 text-red-700'],
                                    'menunggu_donasi' => ['label' => $pajakKendaraan->jenis_pembayaran === 'csr_bayar' ? 'Menunggu Donasi' : 'Menunggu Pembayaran', 'class' => $pajakKendaraan->jenis_pembayaran === 'csr_bayar' ? 'bg-yellow-100 text-yellow-700' : 'bg-indigo-100 text-indigo-700'],
                                    'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-purple-100 text-purple-700'],
                                    'donasi_diterima' => ['label' => 'Donasi Diterima', 'class' => 'bg-blue-100 text-blue-700'],
                                    'lunas' => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-700'],
                                ];
                                $cfg = $statusConfig[$pajakKendaraan->status] ?? ['label' => ucfirst(str_replace('_', ' ', $pajakKendaraan->status)), 'class' => 'bg-gray-100 text-gray-700'];
                            ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($cfg['class']); ?>"><?php echo e($cfg['label']); ?></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="flex flex-wrap gap-6">
            
            <div class="bg-background rounded-lg border border-border shadow-sm flex-1 min-w-64">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <h3 class="font-semibold text-foreground">Foto STNK</h3>
                    <?php if($pajakKendaraan->kendaraan->foto_stnk_path): ?>
                        <a href="<?php echo e(route('files.download', ['stnk', $pajakKendaraan->kendaraan->id])); ?>"
                           target="_blank"
                           class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Unduh
                        </a>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <?php if($pajakKendaraan->kendaraan->foto_stnk_path): ?>
                        <img src="<?php echo e(route('files.download', ['stnk', $pajakKendaraan->kendaraan->id])); ?>"
                             alt="Foto STNK <?php echo e($pajakKendaraan->kendaraan->nomor_polisi); ?>"
                             class="w-full rounded-md border border-border object-contain max-h-64">
                    <?php else: ?>
                        <div class="flex items-center justify-center h-32 rounded-md border-2 border-dashed border-border">
                            <p class="text-sm text-muted-foreground">Belum diupload</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="bg-background rounded-lg border border-border shadow-sm flex-1 min-w-64">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <h3 class="font-semibold text-foreground">Nota Pajak</h3>
                    <?php if($pajakKendaraan->notice_path): ?>
                        <a href="<?php echo e(route('files.download', ['notice', $pajakKendaraan->id])); ?>"
                           target="_blank"
                           class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Unduh
                        </a>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <?php if($pajakKendaraan->notice_path): ?>
                        <iframe src="<?php echo e(route('files.download', ['notice', $pajakKendaraan->id])); ?>"
                                class="w-full h-64 rounded-md border border-border"
                                title="Nota Pajak">
                        </iframe>
                    <?php else: ?>
                        <div class="flex items-center justify-center h-32 rounded-md border-2 border-dashed border-border">
                            <p class="text-sm text-muted-foreground">Belum tersedia</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <?php if($pajakKendaraan->latitude && $pajakKendaraan->longitude): ?>
            <div class="bg-background rounded-lg border border-border shadow-sm flex-1 min-w-64">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <h3 class="font-semibold text-foreground">Titik Lokasi</h3>
                    <a href="https://www.google.com/maps?q=<?php echo e($pajakKendaraan->latitude); ?>,<?php echo e($pajakKendaraan->longitude); ?>"
                       target="_blank"
                       class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md border border-input bg-background text-xs font-medium hover:bg-accent transition-colors">
                        <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Google Maps
                    </a>
                </div>
                <div class="p-6 space-y-3">
                    <?php if($pajakKendaraan->alamat_lokasi): ?>
                        <div class="text-sm">
                            <span class="text-xs font-medium text-muted-foreground">Alamat</span>
                            <p class="mt-1"><?php echo e($pajakKendaraan->alamat_lokasi); ?></p>
                        </div>
                    <?php endif; ?>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs font-medium text-muted-foreground">Latitude</span>
                            <p class="mt-1 font-mono text-xs"><?php echo e($pajakKendaraan->latitude); ?></p>
                        </div>
                        <div>
                            <span class="text-xs font-medium text-muted-foreground">Longitude</span>
                            <p class="mt-1 font-mono text-xs"><?php echo e($pajakKendaraan->longitude); ?></p>
                        </div>
                    </div>
                    <div class="rounded-md overflow-hidden border border-border">
                        <iframe
                            src="https://maps.google.com/maps?q=<?php echo e($pajakKendaraan->latitude); ?>,<?php echo e($pajakKendaraan->longitude); ?>&z=16&output=embed"
                            class="w-full h-48"
                            frameborder="0"
                            loading="lazy"
                            title="Titik Lokasi WP">
                        </iframe>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-foreground">Data Nominal Pajak</h3>
            </div>
            <form method="POST" action="<?php echo e(route('admin.pajak.update-nominal', $pajakKendaraan)); ?>" class="p-6 space-y-5" id="formNominalPajak">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <?php
                    $nv = [];
                    foreach (['pkb_pokok','pkb_sanksi','opsen_pkb_pokok','opsen_pkb_sanksi','swdkllj_pokok','swdkllj_sanksi'] as $f) {
                        $n = (int)(old($f) ?? $pajakKendaraan->$f ?? 0);
                        $nv[$f] = $n > 0 ? number_format($n, 0, ',', '.') : '';
                    }
                ?>
                <div class="overflow-x-auto">
                    <table class="table-fixed w-full min-w-[520px] text-sm border border-border rounded-lg overflow-hidden">
                        <colgroup>
                            <col class="w-36">
                            <col>
                            <col>
                            <col class="w-28">
                        </colgroup>
                        <thead>
                            <tr class="bg-muted/60">
                                <th class="text-left px-4 py-3 font-semibold text-foreground border-b border-r border-border">Komponen</th>
                                <th class="text-center px-4 py-3 font-semibold text-foreground border-b border-r border-border">POKOK</th>
                                <th class="text-center px-4 py-3 font-semibold text-foreground border-b border-r border-border">SANKSI ADM</th>
                                <th class="text-center px-4 py-3 font-semibold text-foreground border-b border-border">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr class="border-b border-border">
                                <td class="px-4 py-3 font-medium border-r border-border">PKB</td>
                                <td class="px-3 py-2 border-r border-border">
                                    <input type="text" inputmode="numeric" name="pkb_pokok" id="pkb_pokok"
                                           value="<?php echo e($nv['pkb_pokok']); ?>"
                                           class="nominal-input w-full h-9 rounded-md border border-input bg-background px-3 text-sm text-right focus:outline-none focus:ring-1 focus:ring-ring"
                                           placeholder="0" autocomplete="off">
                                    <?php $__errorArgs = ['pkb_pokok'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-destructive mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                                <td class="px-3 py-2 border-r border-border">
                                    <input type="text" inputmode="numeric" name="pkb_sanksi" id="pkb_sanksi"
                                           value="<?php echo e($nv['pkb_sanksi']); ?>"
                                           class="nominal-input w-full h-9 rounded-md border border-input bg-background px-3 text-sm text-right focus:outline-none focus:ring-1 focus:ring-ring"
                                           placeholder="0" autocomplete="off">
                                    <?php $__errorArgs = ['pkb_sanksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-destructive mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                                <td class="px-4 py-3 text-right font-medium bg-muted/30">
                                    <span id="pkb_total"><?php echo e(number_format((int)(($pajakKendaraan->pkb_pokok ?? 0) + ($pajakKendaraan->pkb_sanksi ?? 0)), 0, ',', '.')); ?></span>
                                </td>
                            </tr>
                            
                            <tr class="border-b border-border">
                                <td class="px-4 py-3 font-medium border-r border-border">OPSEN PKB</td>
                                <td class="px-3 py-2 border-r border-border">
                                    <input type="text" inputmode="numeric" name="opsen_pkb_pokok" id="opsen_pkb_pokok"
                                           value="<?php echo e($nv['opsen_pkb_pokok']); ?>"
                                           class="nominal-input w-full h-9 rounded-md border border-input bg-background px-3 text-sm text-right focus:outline-none focus:ring-1 focus:ring-ring"
                                           placeholder="0" autocomplete="off">
                                    <?php $__errorArgs = ['opsen_pkb_pokok'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-destructive mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                                <td class="px-3 py-2 border-r border-border">
                                    <input type="text" inputmode="numeric" name="opsen_pkb_sanksi" id="opsen_pkb_sanksi"
                                           value="<?php echo e($nv['opsen_pkb_sanksi']); ?>"
                                           class="nominal-input w-full h-9 rounded-md border border-input bg-background px-3 text-sm text-right focus:outline-none focus:ring-1 focus:ring-ring"
                                           placeholder="0" autocomplete="off">
                                    <?php $__errorArgs = ['opsen_pkb_sanksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-destructive mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                                <td class="px-4 py-3 text-right font-medium bg-muted/30">
                                    <span id="opsen_pkb_total"><?php echo e(number_format((int)(($pajakKendaraan->opsen_pkb_pokok ?? 0) + ($pajakKendaraan->opsen_pkb_sanksi ?? 0)), 0, ',', '.')); ?></span>
                                </td>
                            </tr>
                            
                            <tr class="border-b border-border">
                                <td class="px-4 py-3 font-medium border-r border-border">SWDKLLJ</td>
                                <td class="px-3 py-2 border-r border-border">
                                    <input type="text" inputmode="numeric" name="swdkllj_pokok" id="swdkllj_pokok"
                                           value="<?php echo e($nv['swdkllj_pokok']); ?>"
                                           class="nominal-input w-full h-9 rounded-md border border-input bg-background px-3 text-sm text-right focus:outline-none focus:ring-1 focus:ring-ring"
                                           placeholder="0" autocomplete="off">
                                    <?php $__errorArgs = ['swdkllj_pokok'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-destructive mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                                <td class="px-3 py-2 border-r border-border">
                                    <input type="text" inputmode="numeric" name="swdkllj_sanksi" id="swdkllj_sanksi"
                                           value="<?php echo e($nv['swdkllj_sanksi']); ?>"
                                           class="nominal-input w-full h-9 rounded-md border border-input bg-background px-3 text-sm text-right focus:outline-none focus:ring-1 focus:ring-ring"
                                           placeholder="0" autocomplete="off">
                                    <?php $__errorArgs = ['swdkllj_sanksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-destructive mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                                <td class="px-4 py-3 text-right font-medium bg-muted/30">
                                    <span id="swdkllj_total"><?php echo e(number_format((int)(($pajakKendaraan->swdkllj_pokok ?? 0) + ($pajakKendaraan->swdkllj_sanksi ?? 0)), 0, ',', '.')); ?></span>
                                </td>
                            </tr>
                            
                            <tr class="border-b border-border bg-blue-50/50">
                                <td class="px-4 py-3 font-semibold border-r border-border">JUMLAH</td>
                                <td class="px-4 py-3 text-right font-semibold border-r border-border">
                                    <span id="jumlah_pokok"><?php echo e(number_format((int)(($pajakKendaraan->nominal_pokok ?? 0)), 0, ',', '.')); ?></span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold border-r border-border">
                                    <span id="jumlah_sanksi"><?php echo e(number_format((int)(($pajakKendaraan->nominal_sanksi ?? 0)), 0, ',', '.')); ?></span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">
                                    <span id="jumlah_total"><?php echo e(number_format((int)(($pajakKendaraan->nominal_total ?? 0)), 0, ',', '.')); ?></span>
                                </td>
                            </tr>
                            
                            <tr class="bg-primary/10">
                                <td class="px-4 py-3 font-bold border-r border-border" colspan="3">TOTAL KESELURUHAN</td>
                                <td class="px-4 py-3 text-right font-bold text-lg">
                                    Rp <span id="total_keseluruhan"><?php echo e(number_format((int)(($pajakKendaraan->nominal_total ?? 0)), 0, ',', '.')); ?></span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                
                <?php if($pajakKendaraan->isExpired()): ?>
                    <div class="flex items-center gap-2 px-3 py-2 rounded-md bg-red-50 border border-red-200 text-sm">
                        <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-red-700 font-medium">Masa berlaku kadaluarsa sejak <?php echo e($pajakKendaraan->masa_berlaku_pembayaran->format('d M Y')); ?>. Input ulang masa berlaku baru untuk mengaktifkan kembali tagihan.</span>
                    </div>
                <?php endif; ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-foreground mb-1.5">
                            Masa Berlaku Pembayaran <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="masa_berlaku_pembayaran"
                               value="<?php echo e(old('masa_berlaku_pembayaran', $pajakKendaraan->masa_berlaku_pembayaran?->format('Y-m-d'))); ?>"
                               min="<?php echo e(now()->addDay()->format('Y-m-d')); ?>"
                               class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring <?php $__errorArgs = ['masa_berlaku_pembayaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['masa_berlaku_pembayaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-red-500 mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p class="text-xs text-muted-foreground mt-1">Tagihan WP akan tersembunyi setelah tanggal ini.</p>
                    </div>
                    <?php if($pajakKendaraan->masa_berlaku_pembayaran && !$pajakKendaraan->isExpired()): ?>
                        <div class="flex items-end pb-2">
                            <?php $sisa = $pajakKendaraan->sisaHari(); ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm font-medium
                                <?php echo e($sisa <= 3 ? 'bg-red-100 text-red-700' : ($sisa <= 7 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700')); ?>">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Sisa <?php echo e($sisa); ?> hari
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="h-9 px-5 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors">
                        Simpan Nominal
                    </button>
                </div>
            </form>
        </div>

        
        <?php if(!empty($pajakKendaraan->riwayat_nominal)): ?>
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-foreground">Riwayat Input Nominal</h3>
                <p class="text-xs text-muted-foreground mt-0.5">Data nominal sebelumnya yang sudah tidak berlaku</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tgl Input</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Masa Berlaku</th>
                            <th class="text-right px-4 py-3 font-medium text-muted-foreground">Nominal Pokok</th>
                            <th class="text-right px-4 py-3 font-medium text-muted-foreground">Nominal Sanksi</th>
                            <th class="text-right px-4 py-3 font-medium text-muted-foreground">Total</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = array_reverse($pajakKendaraan->riwayat_nominal); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $riwayat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-border bg-muted/20 text-muted-foreground">
                            <td class="px-4 py-3"><?php echo e($riwayat['tanggal_input'] ?? '-'); ?></td>
                            <td class="px-4 py-3"><?php echo e($riwayat['masa_berlaku_pembayaran'] ?? '-'); ?></td>
                            <td class="px-4 py-3 text-right">Rp <?php echo e(number_format($riwayat['nominal_pokok'] ?? 0, 0, ',', '.')); ?></td>
                            <td class="px-4 py-3 text-right">Rp <?php echo e(number_format($riwayat['nominal_sanksi'] ?? 0, 0, ',', '.')); ?></td>
                            <td class="px-4 py-3 text-right font-medium">Rp <?php echo e(number_format($riwayat['nominal_total'] ?? 0, 0, ',', '.')); ?></td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                    Tidak berlaku
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <script>
        (function () {
            var inputs = document.querySelectorAll('#formNominalPajak .nominal-input');

            function toNum(v) {
                return parseInt((v || '').replace(/\./g, ''), 10) || 0;
            }

            function fmtNum(n) {
                return n > 0 ? n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '0';
            }

            function applyFormat(el) {
                var oldVal = el.value;
                var pos    = el.selectionStart;
                var digitsBeforeCursor = (oldVal.substring(0, pos).match(/\d/g) || []).length;

                var num = parseInt(oldVal.replace(/\D/g, ''), 10) || 0;
                el.value = num > 0 ? fmtNum(num) : '';

                // Restore cursor by digit count
                var digitCount = 0, newPos = el.value.length;
                for (var i = 0; i < el.value.length; i++) {
                    if (/\d/.test(el.value[i]) && ++digitCount === digitsBeforeCursor) {
                        newPos = i + 1; break;
                    }
                }
                el.setSelectionRange(newPos, newPos);
            }

            function recalc() {
                var pkbP = toNum(document.getElementById('pkb_pokok').value);
                var pkbS = toNum(document.getElementById('pkb_sanksi').value);
                var opP  = toNum(document.getElementById('opsen_pkb_pokok').value);
                var opS  = toNum(document.getElementById('opsen_pkb_sanksi').value);
                var swP  = toNum(document.getElementById('swdkllj_pokok').value);
                var swS  = toNum(document.getElementById('swdkllj_sanksi').value);

                function set(id, n) { document.getElementById(id).textContent = fmtNum(n); }

                set('pkb_total',       pkbP + pkbS);
                set('opsen_pkb_total', opP  + opS);
                set('swdkllj_total',   swP  + swS);

                var jP = pkbP + opP + swP;
                var jS = pkbS + opS + swS;
                set('jumlah_pokok',      jP);
                set('jumlah_sanksi',     jS);
                set('jumlah_total',      jP + jS);
                set('total_keseluruhan', jP + jS);
            }

            var ALLOWED = ['Backspace','Delete','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Tab','Home','End'];

            inputs.forEach(function (el) {
                el.addEventListener('keydown', function (e) {
                    if (e.ctrlKey || e.metaKey || e.altKey) return;
                    if (ALLOWED.indexOf(e.key) !== -1) return;
                    if (!/^\d$/.test(e.key)) e.preventDefault();
                });
                el.addEventListener('input', function () {
                    applyFormat(this);
                    recalc();
                });
            });

            document.getElementById('formNominalPajak').addEventListener('submit', function () {
                inputs.forEach(function (el) { el.value = el.value.replace(/\./g, ''); });
            });
        })();
        </script>

        
        <?php if($pajakKendaraan->status !== 'lunas'): ?>
            <div class="bg-background rounded-lg border border-border shadow-sm">
                <div class="px-6 py-4 border-b border-border">
                    <h3 class="font-semibold text-foreground">Validasi & Proses Pembayaran</h3>
                    <p class="text-xs text-muted-foreground mt-0.5">Cocokkan jumlah nominal pajak dengan bukti upload wajib pajak sebelum memproses</p>
                </div>
                <div class="p-6 space-y-5">
                    
                    <?php if($pajakKendaraan->bukti_pembayaran_path): ?>
                        <div>
                            <p class="text-xs font-medium text-muted-foreground mb-2">Bukti Pembayaran</p>
                            <div class="flex items-center gap-4">
                                <a href="<?php echo e(route('files.download', ['bukti_pembayaran', $pajakKendaraan->id])); ?>"
                                   target="_blank"
                                   class="inline-flex items-center gap-2 h-9 px-4 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Lihat Bukti
                                </a>
                                <span class="text-sm text-muted-foreground">
                                    Diupload: <?php echo e($pajakKendaraan->tanggal_pembayaran?->format('d M Y H:i') ?? '-'); ?>

                                </span>
                            </div>
                        </div>
                        <hr class="border-border">
                    <?php else: ?>
                        <div class="flex items-center gap-2 p-3 rounded-md bg-yellow-50 border border-yellow-200">
                            <svg class="w-4 h-4 text-yellow-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <p class="text-xs text-yellow-700">Wajib pajak belum mengupload bukti pembayaran.</p>
                        </div>
                    <?php endif; ?>

                    
                    <form method="POST" action="<?php echo e(route('admin.pembayaran-donasi.proses', $pajakKendaraan)); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="flex items-center gap-3">
                            <input type="text" name="keterangan" placeholder="Catatan (opsional)"
                                   class="flex-1 h-9 rounded-md border border-input bg-background px-3 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-ring">
                            <button type="submit"
                                    class="h-9 px-5 rounded-md bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors whitespace-nowrap"
                                    onclick="return confirm('Proses pembayaran pajak ini sebagai lunas?')">
                                Proses Lunas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if($pajakKendaraan->donasis->count() > 0): ?>
            <div class="bg-background rounded-lg border border-border shadow-sm">
                <div class="px-6 py-4 border-b border-border">
                    <h3 class="font-semibold text-foreground">Riwayat Donasi</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-border bg-muted/50">
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">CSR</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Perusahaan</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nominal Donasi</th>
                                <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $pajakKendaraan->donasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $donasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                                    <td class="px-4 py-3"><?php echo e($idx + 1); ?></td>
                                    <td class="px-4 py-3"><?php echo e($donasi->csrUser->name ?? '-'); ?></td>
                                    <td class="px-4 py-3"><?php echo e($donasi->perusahaan->nama ?? '-'); ?></td>
                                    <td class="px-4 py-3 font-medium">Rp <?php echo e(number_format($donasi->nominal_donasi, 0, ',', '.')); ?></td>
                                    <td class="px-4 py-3">
                                        <?php
                                            $ds = ['pending' => 'bg-yellow-100 text-yellow-700', 'dikonfirmasi' => 'bg-green-100 text-green-700', 'ditolak' => 'bg-red-100 text-red-700'];
                                        ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium <?php echo e($ds[$donasi->status] ?? 'bg-gray-100 text-gray-700'); ?>">
                                            <?php echo e(ucfirst($donasi->status)); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/pajak-detail.blade.php ENDPATH**/ ?>