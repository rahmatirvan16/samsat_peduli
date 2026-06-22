<?php $__env->startSection('title', 'Edit Pengajuan Pajak'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 400px; border-radius: 0.75rem; z-index: 0; }
    .preview-box { position: relative; margin-top: 0.5rem; border-radius: 0.75rem; overflow: hidden; border: 1px solid var(--c-border); }
    .preview-box img { width: 100%; max-height: 16rem; object-fit: contain; }
    .preview-x { position: absolute; top: 0.5rem; right: 0.5rem; background: #ef4444; color: #fff; border-radius: 9999px; width: 1.75rem; height: 1.75rem; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; cursor: pointer; border: none; }
    .preview-x:hover { background: #dc2626; }
    .wilayah-select { position: relative; }
    .wilayah-input { width: 100%; height: 2.5rem; border-radius: 0.5rem; border: 1px solid var(--c-border); background: var(--c-background); padding: 0 0.75rem; font-size: 0.875rem; outline: none; cursor: pointer; }
    .wilayah-input:focus { box-shadow: 0 0 0 2px color-mix(in srgb, var(--c-primary) 30%, transparent); }
    .wilayah-input::placeholder { color: var(--c-muted-foreground); }
    .wilayah-dropdown { position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; margin-top: 0.25rem; background: #ffffff; border: 1px solid var(--c-border); border-radius: 0.5rem; max-height: 12rem; overflow-y: auto; box-shadow: 0 4px 16px rgba(0,0,0,0.2); }
    .wilayah-item { padding: 0.5rem 0.75rem; font-size: 0.875rem; cursor: pointer; }
    .wilayah-item:hover, .wilayah-item.highlighted { background: var(--c-primary); color: var(--c-primary-foreground); }
    /* Lightbox */
    .lightbox-overlay { position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.85); display: flex; align-items: center; justify-content: center; cursor: zoom-out; }
    .lightbox-overlay img { max-width: 95vw; max-height: 92vh; object-fit: contain; border-radius: 0.5rem; box-shadow: 0 8px 32px rgba(0,0,0,0.4); }
    .lightbox-close { position: fixed; top: 1rem; right: 1rem; z-index: 10000; background: rgba(255,255,255,0.15); color: #fff; border: none; border-radius: 9999px; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; cursor: pointer; transition: background 0.15s; }
    .lightbox-close:hover { background: rgba(255,255,255,0.3); }
    /* Photo card */
    .photo-card { border: 1px solid var(--c-border); border-radius: 0.75rem; overflow: hidden; background: var(--c-background); transition: box-shadow 0.15s; }
    .photo-card:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
    .photo-card img { width: 100%; height: 14rem; object-fit: contain; background: #f8f8f8; cursor: zoom-in; }
    .photo-card-footer { padding: 0.5rem 0.75rem; border-top: 1px solid var(--c-border); display: flex; align-items: center; justify-content: space-between; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div x-data="pajakEditForm()" class="max-w-4xl mx-auto">
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-muted-foreground mb-2">
            <a href="<?php echo e(route('wp.pajak-saya')); ?>" class="hover:text-foreground transition-colors">Pajak Saya</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-foreground">Edit</span>
        </div>
        <h1 class="text-2xl font-bold text-foreground">Edit Pengajuan Pajak</h1>
        <p class="text-sm text-muted-foreground mt-1">
            Ubah data kendaraan, foto dokumen, dan lokasi pengambilan/pengantaran
        </p>
    </div>

    <form action="<?php echo e(route('wp.pajak.update', $pajakKendaraan)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
        <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-border">
                <h2 class="text-lg font-semibold">Data Kendaraan</h2>
                <p class="text-xs text-muted-foreground mt-0.5">Ubah nomor polisi dan jenis kendaraan</p>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label for="nomor_polisi" class="block text-sm font-medium text-foreground mb-1">Nomor Polisi <span class="text-red-500">*</span></label>
                    <input type="text" name="nomor_polisi" id="nomor_polisi"
                           value="<?php echo e(old('nomor_polisi', $pajakKendaraan->kendaraan->nomor_polisi)); ?>"
                           x-model="form.nomor_polisi"
                           class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 uppercase"
                           placeholder="Contoh: BL 1234 AB">
                    <?php $__errorArgs = ['nomor_polisi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="jenis_kendaraan" class="block text-sm font-medium text-foreground mb-1">Jenis Kendaraan <span class="text-red-500">*</span></label>
                    <select name="jenis_kendaraan" id="jenis_kendaraan" x-model="form.jenis_kendaraan"
                            class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                        <option value="">-- Pilih Jenis Kendaraan --</option>
                        <option value="motor" <?php echo e(old('jenis_kendaraan', $pajakKendaraan->kendaraan->jenis_kendaraan) === 'motor' ? 'selected' : ''); ?>>Sepeda Motor</option>
                        <option value="mobil" <?php echo e(old('jenis_kendaraan', $pajakKendaraan->kendaraan->jenis_kendaraan) === 'mobil' ? 'selected' : ''); ?>>Mobil</option>
                    </select>
                    <?php $__errorArgs = ['jenis_kendaraan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Foto Dokumen</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Klik foto untuk memperbesar — upload foto baru untuk mengganti</p>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-sm font-semibold text-foreground">Foto STNK</label>
                            <?php if($pajakKendaraan->kendaraan->foto_stnk_path): ?>
                                <span class="text-xs text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Tersimpan
                                </span>
                            <?php else: ?>
                                <span class="text-xs text-muted-foreground">Belum ada</span>
                            <?php endif; ?>
                        </div>

                        
                        <?php if($pajakKendaraan->kendaraan->foto_stnk_path): ?>
                            <div class="photo-card mb-3">
                                <img src="<?php echo e(route('files.download', ['stnk', $pajakKendaraan->kendaraan->id])); ?>"
                                     alt="STNK <?php echo e($pajakKendaraan->kendaraan->nomor_polisi); ?>"
                                     @click="openLightbox('<?php echo e(route('files.download', ['stnk', $pajakKendaraan->kendaraan->id])); ?>')">
                                <div class="photo-card-footer">
                                    <span class="text-xs text-muted-foreground">STNK saat ini</span>
                                    <button type="button" @click="openLightbox('<?php echo e(route('files.download', ['stnk', $pajakKendaraan->kendaraan->id])); ?>')"
                                            class="inline-flex items-center gap-1 text-xs text-primary hover:underline font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                        Perbesar
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        
                        <template x-if="previews.stnk">
                            <div class="preview-box">
                                <img :src="previews.stnk" alt="Preview STNK Baru">
                                <button type="button" class="preview-x" @click="removePreview('stnk')">&times;</button>
                            </div>
                        </template>
                        <div class="flex gap-2">
                            <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-10 rounded-lg border-2 border-dashed border-border hover:border-primary/50 hover:bg-primary/5 transition-colors text-xs text-muted-foreground">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Pilih File
                                <input type="file" accept="image/*" class="hidden" @change="previewFile($event, 'stnk')">
                            </label>
                            <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-10 rounded-lg border-2 border-dashed border-primary/40 bg-primary/5 hover:bg-primary/10 transition-colors text-xs text-primary font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Ambil Foto
                                <input type="file" accept="image/*" capture="environment" class="hidden" @change="previewCapture($event, 'stnk')">
                            </label>
                        </div>
                        <input type="file" name="foto_stnk" class="hidden">
                        <p class="text-xs text-muted-foreground mt-1.5">JPG/PNG, maks 5MB. Kosongkan jika tidak ingin mengubah.</p>
                        <?php $__errorArgs = ['foto_stnk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-sm font-semibold text-foreground">Foto Nota Pajak</label>
                            <?php if($pajakKendaraan->notice_path): ?>
                                <span class="text-xs text-emerald-600 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Tersimpan
                                </span>
                            <?php else: ?>
                                <span class="text-xs text-muted-foreground">Belum ada</span>
                            <?php endif; ?>
                        </div>

                        
                        <?php if($pajakKendaraan->notice_path): ?>
                            <div class="photo-card mb-3">
                                <img src="<?php echo e(route('files.download', ['notice', $pajakKendaraan->id])); ?>"
                                     alt="Nota Pajak <?php echo e($pajakKendaraan->kendaraan->nomor_polisi); ?>"
                                     @click="openLightbox('<?php echo e(route('files.download', ['notice', $pajakKendaraan->id])); ?>')">
                                <div class="photo-card-footer">
                                    <span class="text-xs text-muted-foreground">Nota pajak saat ini</span>
                                    <button type="button" @click="openLightbox('<?php echo e(route('files.download', ['notice', $pajakKendaraan->id])); ?>')"
                                            class="inline-flex items-center gap-1 text-xs text-primary hover:underline font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                        Perbesar
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        
                        <template x-if="previews.nota">
                            <div class="preview-box">
                                <img :src="previews.nota" alt="Preview Nota Baru">
                                <button type="button" class="preview-x" @click="removePreview('nota')">&times;</button>
                            </div>
                        </template>
                        <div class="flex gap-2">
                            <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-10 rounded-lg border-2 border-dashed border-border hover:border-primary/50 hover:bg-primary/5 transition-colors text-xs text-muted-foreground">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Pilih File
                                <input type="file" accept="image/*" class="hidden" @change="previewFile($event, 'nota')">
                            </label>
                            <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-10 rounded-lg border-2 border-dashed border-primary/40 bg-primary/5 hover:bg-primary/10 transition-colors text-xs text-primary font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Ambil Foto
                                <input type="file" accept="image/*" capture="environment" class="hidden" @change="previewCapture($event, 'nota')">
                            </label>
                        </div>
                        <input type="file" name="foto_nota_pajak" class="hidden">
                        <p class="text-xs text-muted-foreground mt-1.5">JPG/PNG, maks 5MB. Kosongkan jika tidak ingin mengubah.</p>
                        <?php $__errorArgs = ['foto_nota_pajak'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if($pajakKendaraan->status === 'menunggu_donasi' || $pajakKendaraan->status === 'belum_bayar'): ?>
        <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-border">
                <h2 class="text-lg font-semibold">Metode Pembayaran</h2>
                <p class="text-xs text-muted-foreground mt-0.5">Pilih cara pembayaran pajak Anda</p>
            </div>
            <div class="p-6">
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-muted/30 transition-colors"
                           :class="form.metode_pembayaran === 'donasi' ? 'border-yellow-400 bg-yellow-50' : 'border-border'">
                        <input type="radio" name="metode_pembayaran" value="donasi" x-model="form.metode_pembayaran" class="h-4 w-4 text-yellow-600">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-foreground">Menunggu Donasi CSR</p>
                            <p class="text-xs text-muted-foreground">Tunggu CSR/Perusahaan memberikan donasi untuk pembayaran pajak Anda</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-muted/30 transition-colors"
                           :class="form.metode_pembayaran === 'sendiri' ? 'border-indigo-400 bg-indigo-50' : 'border-border'">
                        <input type="radio" name="metode_pembayaran" value="sendiri" x-model="form.metode_pembayaran" class="h-4 w-4 text-indigo-600">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-foreground">Bayar Sendiri</p>
                            <p class="text-xs text-muted-foreground">Anda membayar sendiri dan upload bukti pembayaran nanti</p>
                        </div>
                    </label>
                </div>
                <?php $__errorArgs = ['metode_pembayaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
        <?php endif; ?>

        
        <template x-teleport="body">
            <div x-show="lightbox.open" x-transition.opacity class="lightbox-overlay" @click="lightbox.open = false">
                <button class="lightbox-close" @click="lightbox.open = false">&times;</button>
                <img :src="lightbox.src" @click.stop alt="Foto diperbesar">
            </div>
        </template>

        
        <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-border">
                <h2 class="text-lg font-semibold">Lokasi Titik Jemput</h2>
                <p class="text-xs text-muted-foreground mt-0.5">Filter wilayah untuk memudahkan pencarian lokasi</p>
            </div>
            <div class="p-6 space-y-4">
                
                <div class="grid grid-cols-2 gap-3">
                    <div class="wilayah-select">
                        <label class="block text-sm font-medium text-foreground mb-1">Provinsi</label>
                        <input type="text" class="wilayah-input" placeholder="-- Ketik Provinsi --"
                               x-model="ws.prov.q" @focus="ws.prov.open=true; ws.prov.idx=-1" @blur="setTimeout(()=>ws.prov.open=false,150)"
                               @keydown.enter.prevent="wsEnter('provinsi')" @keydown.escape="ws.prov.open=false" @keydown.up.prevent="ws.prov.idx>0&&ws.prov.idx--" @keydown.down.prevent="ws.prov.idx<wsFiltered('provinsi').length-1&&ws.prov.idx++">
                        <div x-show="ws.prov.open && wsFiltered('provinsi').length > 0" class="wilayah-dropdown">
                            <template x-for="(item, i) in wsFiltered('provinsi')" :key="item.id">
                                <div class="wilayah-item" :class="{ highlighted: i === ws.prov.idx }"
                                     @mousedown.prevent="wsSelect('provinsi', item)"
                                     @mouseenter="ws.prov.idx=i" x-text="item.name"></div>
                            </template>
                        </div>
                    </div>
                    <div class="wilayah-select">
                        <label class="block text-sm font-medium text-foreground mb-1">Kabupaten/Kota</label>
                        <input type="text" class="wilayah-input" placeholder="-- Ketik Kabupaten --"
                               x-model="ws.kab.q" @focus="ws.kab.open=true; ws.kab.idx=-1" @blur="setTimeout(()=>ws.kab.open=false,150)"
                               @keydown.enter.prevent="wsEnter('kabupaten')" @keydown.escape="ws.kab.open=false" @keydown.up.prevent="ws.kab.idx>0&&ws.kab.idx--" @keydown.down.prevent="ws.kab.idx<wsFiltered('kabupaten').length-1&&ws.kab.idx++">
                        <div x-show="ws.kab.open && wsFiltered('kabupaten').length > 0" class="wilayah-dropdown">
                            <template x-for="(item, i) in wsFiltered('kabupaten')" :key="item.id">
                                <div class="wilayah-item" :class="{ highlighted: i === ws.kab.idx }"
                                     @mousedown.prevent="wsSelect('kabupaten', item)"
                                     @mouseenter="ws.kab.idx=i" x-text="item.name"></div>
                            </template>
                        </div>
                    </div>
                    <div class="wilayah-select">
                        <label class="block text-sm font-medium text-foreground mb-1">Kecamatan</label>
                        <input type="text" class="wilayah-input" placeholder="-- Ketik Kecamatan --"
                               x-model="ws.kec.q" @focus="ws.kec.open=true; ws.kec.idx=-1" @blur="setTimeout(()=>ws.kec.open=false,150)"
                               @keydown.enter.prevent="wsEnter('kecamatan')" @keydown.escape="ws.kec.open=false" @keydown.up.prevent="ws.kec.idx>0&&ws.kec.idx--" @keydown.down.prevent="ws.kec.idx<wsFiltered('kecamatan').length-1&&ws.kec.idx++">
                        <div x-show="ws.kec.open && wsFiltered('kecamatan').length > 0" class="wilayah-dropdown">
                            <template x-for="(item, i) in wsFiltered('kecamatan')" :key="item.id">
                                <div class="wilayah-item" :class="{ highlighted: i === ws.kec.idx }"
                                     @mousedown.prevent="wsSelect('kecamatan', item)"
                                     @mouseenter="ws.kec.idx=i" x-text="item.name"></div>
                            </template>
                        </div>
                    </div>
                    <div class="wilayah-select">
                        <label class="block text-sm font-medium text-foreground mb-1">Desa/Kelurahan</label>
                        <input type="text" class="wilayah-input" placeholder="-- Ketik Desa --"
                               x-model="ws.desa.q" @focus="ws.desa.open=true; ws.desa.idx=-1" @blur="setTimeout(()=>ws.desa.open=false,150)"
                               @keydown.enter.prevent="wsEnter('desa')" @keydown.escape="ws.desa.open=false" @keydown.up.prevent="ws.desa.idx>0&&ws.desa.idx--" @keydown.down.prevent="ws.desa.idx<wsFiltered('desa').length-1&&ws.desa.idx++">
                        <div x-show="ws.desa.open && wsFiltered('desa').length > 0" class="wilayah-dropdown">
                            <template x-for="(item, i) in wsFiltered('desa')" :key="item.id">
                                <div class="wilayah-item" :class="{ highlighted: i === ws.desa.idx }"
                                     @mousedown.prevent="wsSelect('desa', item)"
                                     @mouseenter="ws.desa.idx=i" x-text="item.name"></div>
                            </template>
                        </div>
                    </div>
                </div>

                
                <div>
                    <label class="block text-sm font-medium text-foreground mb-2">Pin Lokasi Anda <span class="text-red-500">*</span></label>
                    <p class="text-xs text-muted-foreground mb-3">Ketuk/tap pada peta untuk menandai lokasi, atau geser penanda ke lokasi yang tepat.</p>
                    <div id="map"></div>
                    <input type="hidden" name="latitude" x-model="form.latitude">
                    <input type="hidden" name="longitude" x-model="form.longitude">
                    <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div x-show="form.alamat_lokasi" x-transition>
                    <label class="block text-sm font-medium text-foreground mb-1">Alamat Lokasi</label>
                    <div class="p-3 bg-muted/50 rounded-lg text-sm" x-text="form.alamat_lokasi"></div>
                    <input type="hidden" name="alamat_lokasi" x-model="form.alamat_lokasi">
                </div>

                <div x-show="!form.alamat_lokasi && form.latitude" class="text-center">
                    <p class="text-xs text-muted-foreground">Mencari alamat...</p>
                </div>
            </div>
        </div>

        
        <div class="flex justify-between">
            <a href="<?php echo e(route('wp.pajak-saya')); ?>"
               class="inline-flex items-center gap-2 px-5 py-2.5 border border-border rounded-lg text-sm font-medium hover:bg-muted/50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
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

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('alpine:init', () => {
    const WILAYAH_API = 'https://raw.githubusercontent.com/emsifa/api-wilayah-indonesia/master/static/api';

    Alpine.data('pajakEditForm', () => ({
        form: {
            nomor_polisi: '<?php echo e(old("nomor_polisi", $pajakKendaraan->kendaraan->nomor_polisi)); ?>',
            jenis_kendaraan: '<?php echo e(old("jenis_kendaraan", $pajakKendaraan->kendaraan->jenis_kendaraan ?? "")); ?>',
            metode_pembayaran: '<?php echo e(old("metode_pembayaran", $pajakKendaraan->jenis_pembayaran === "csr_bayar" ? "donasi" : "sendiri")); ?>',
            latitude: '<?php echo e(old("latitude", $pajakKendaraan->latitude ?? "")); ?>',
            longitude: '<?php echo e(old("longitude", $pajakKendaraan->longitude ?? "")); ?>',
            alamat_lokasi: '<?php echo e(old("alamat_lokasi", $pajakKendaraan->alamat_lokasi ?? "")); ?>',
        },
        previews: { stnk: null, nota: null },
        lightbox: { open: false, src: '' },
        map: null,
        marker: null,

        // Wilayah search state
        ws: {
            prov: { q: '', open: false, idx: -1 },
            kab:  { q: '', open: false, idx: -1 },
            kec:  { q: '', open: false, idx: -1 },
            desa: { q: '', open: false, idx: -1 },
        },
        provinsis: [],
        kabupatens: [],
        kecamatans: [],
        desas: [],

        init() {
            this.$nextTick(() => this.initMap());

            // Load default wilayah: Aceh > Aceh Besar
            this.loadProvinsis().then(() => {
                this.ws.prov.q = 'Aceh';
                const p = this.provinsis.find(i => i.id === '11');
                if (p) this.ws.prov.q = p.name;
                this.$nextTick(() => {
                    this.loadKabupatens('11').then(() => {
                        const k = this.kabupatens.find(i => i.id === '1108');
                        if (k) this.ws.kab.q = k.name;
                        this.$nextTick(() => {
                            this.loadKecamatans('1108');
                        });
                    });
                });
            });
        },

        // --- Wilayah search helpers ---
        wsItems(level) {
            if (level === 'provinsi') return this.provinsis;
            if (level === 'kabupaten') return this.kabupatens;
            if (level === 'kecamatan') return this.kecamatans;
            return this.desas;
        },
        wsKey(level) {
            if (level === 'provinsi') return 'prov';
            if (level === 'kabupaten') return 'kab';
            if (level === 'kecamatan') return 'kec';
            return 'desa';
        },
        wsFiltered(level) {
            const s = this.ws[this.wsKey(level)].q.toLowerCase().trim();
            const items = this.wsItems(level);
            if (!s) return items;
            return items.filter(i => i.name.toLowerCase().includes(s));
        },
        wsSelect(level, item) {
            const k = this.wsKey(level);
            this.ws[k].q = item.name;
            this.ws[k].open = false;
            this.ws[k].idx = -1;
            this.onWilayahChange(level);
        },
        wsEnter(level) {
            const k = this.wsKey(level);
            const f = this.wsFiltered(level);
            if (f.length > 0 && this.ws[k].idx >= 0 && this.ws[k].idx < f.length) {
                this.wsSelect(level, f[this.ws[k].idx]);
            }
        },

        onWilayahChange(level) {
            if (level === 'provinsi') {
                const p = this.provinsis.find(i => i.name === this.ws.prov.q);
                this.ws.kab.q = ''; this.ws.kec.q = ''; this.ws.desa.q = '';
                if (p) this.loadKabupatens(p.id).then(() => this.geocodeWilayah());
            } else if (level === 'kabupaten') {
                const k = this.kabupatens.find(i => i.name === this.ws.kab.q);
                this.ws.kec.q = ''; this.ws.desa.q = '';
                if (k) this.loadKecamatans(k.id).then(() => this.geocodeWilayah());
            } else if (level === 'kecamatan') {
                const kc = this.kecamatans.find(i => i.name === this.ws.kec.q);
                this.ws.desa.q = '';
                if (kc) this.loadDesas(kc.id).then(() => this.geocodeWilayah());
            } else {
                this.geocodeWilayah();
            }
        },

        geocodeWilayah() {
            let parts = [];
            const desa = this.desas.find(d => d.name === this.ws.desa.q);
            const kec = this.kecamatans.find(k => k.name === this.ws.kec.q);
            const kab = this.kabupatens.find(k => k.name === this.ws.kab.q);
            const prov = this.provinsis.find(p => p.name === this.ws.prov.q);
            if (desa) parts.push(desa.name);
            if (kec) parts.push(kec.name);
            if (kab) parts.push(kab.name);
            if (prov) parts.push(prov.name);
            if (parts.length > 0) this.geocodeAddress(parts.join(', '));
        },

        // --- Wilayah data loaders ---
        async loadProvinsis() {
            try {
                const r = await fetch(WILAYAH_API + '/provinces.json');
                this.provinsis = await r.json();
            } catch {}
        },
        async loadKabupatens(provId) {
            this.kabupatens = []; this.kecamatans = []; this.desas = [];
            if (!provId) return;
            try {
                const r = await fetch(WILAYAH_API + '/regencies/' + provId + '.json');
                this.kabupatens = await r.json();
            } catch {}
        },
        async loadKecamatans(kabId) {
            this.kecamatans = []; this.desas = [];
            if (!kabId) return;
            try {
                const r = await fetch(WILAYAH_API + '/districts/' + kabId + '.json');
                this.kecamatans = await r.json();
            } catch {}
        },
        async loadDesas(kecId) {
            this.desas = [];
            if (!kecId) return;
            try {
                const r = await fetch(WILAYAH_API + '/villages/' + kecId + '.json');
                this.desas = await r.json();
            } catch {}
        },

        async geocodeAddress(address) {
            try {
                const r = await fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(address) + '&accept-language=id&countrycodes=id&limit=1');
                const data = await r.json();
                if (data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lng = parseFloat(data[0].lon);
                    this.map.setView([lat, lng], 15);
                    this.placeMarker(lat, lng);
                }
            } catch {}
        },

        // --- File previews ---
        openLightbox(src) {
            this.lightbox.src = src;
            this.lightbox.open = true;
        },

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
            const nameMap = { stnk: 'foto_stnk', nota: 'foto_nota_pajak' };
            const hiddenInput = document.querySelector('input[name="' + nameMap[key] + '"]');
            if (hiddenInput) {
                const dt = new DataTransfer();
                dt.items.add(file);
                hiddenInput.files = dt.files;
            }
            const reader = new FileReader();
            reader.onload = (e) => { this.previews[key] = e.target.result; };
            reader.readAsDataURL(file);
        },

        removePreview(key) {
            this.previews[key] = null;
            const nameMap = { stnk: 'foto_stnk', nota: 'foto_nota_pajak' };
            const hiddenInput = document.querySelector('input[name="' + nameMap[key] + '"]');
            if (hiddenInput) hiddenInput.value = '';
        },

        // --- Map ---
        initMap() {
            const defaultLat = <?php echo e($pajakKendaraan->latitude ?? '-3.3186'); ?>;
            const defaultLng = <?php echo e($pajakKendaraan->longitude ?? '114.5944'); ?>;
            const hasLocation = <?php echo e($pajakKendaraan->latitude ? 'true' : 'false'); ?>;

            this.map = L.map('map').setView([defaultLat, defaultLng], hasLocation ? 15 : 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(this.map);

            if (hasLocation) {
                this.placeMarker(defaultLat, defaultLng, false);
            }

            this.map.on('click', (e) => {
                this.placeMarker(e.latlng.lat, e.latlng.lng);
            });
        },

        placeMarker(lat, lng, geocode = true) {
            if (this.marker) {
                this.marker.setLatLng([lat, lng]);
            } else {
                this.marker = L.marker([lat, lng], { draggable: true }).addTo(this.map);
                this.marker.on('dragend', () => {
                    const p = this.marker.getLatLng();
                    this.form.latitude = p.lat.toFixed(7);
                    this.form.longitude = p.lng.toFixed(7);
                    this.reverseGeocode(p.lat, p.lng);
                });
            }
            this.form.latitude = lat.toFixed(7);
            this.form.longitude = lng.toFixed(7);
            if (geocode) {
                this.reverseGeocode(lat, lng);
            }
        },

        async reverseGeocode(lat, lng) {
            this.form.alamat_lokasi = '';
            try {
                const r = await fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng + '&accept-language=id');
                const d = await r.json();
                this.form.alamat_lokasi = d.display_name || ('Lat: ' + lat.toFixed(5) + ', Lng: ' + lng.toFixed(5));
            } catch {
                this.form.alamat_lokasi = 'Lat: ' + lat.toFixed(5) + ', Lng: ' + lng.toFixed(5);
            }
        },
    }));
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/wp/pajak-edit.blade.php ENDPATH**/ ?>