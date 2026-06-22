@extends('layouts.app')

@section('title', 'Pajak Saya')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-foreground">Pajak Saya</h1>
        <p class="text-sm text-muted-foreground mt-1">Daftar pajak kendaraan Anda</p>
    </div>
    @if(auth()->user()->wajibPajak)
        <a href="{{ route('wp.ajukan-pajak') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Ajukan Pajak Baru
        </a>
    @endif
</div>

{{-- Banner Warning Masa Berlaku --}}
@if(isset($pajakSegera) && $pajakSegera->count() > 0)
    @foreach($pajakSegera as $ps)
        @php $sisa = $ps->sisaHari(); @endphp
        <div class="mb-4 p-4 rounded-lg border-2 flex items-start gap-3
            {{ $sisa <= 3 ? 'bg-red-50 border-red-300' : 'bg-amber-50 border-amber-300' }}">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5 {{ $sisa <= 3 ? 'text-red-500' : 'text-amber-500' }}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-sm font-semibold {{ $sisa <= 3 ? 'text-red-800' : 'text-amber-800' }}">
                    Masa Berlaku Tagihan Segera Berakhir
                </p>
                <p class="text-xs mt-0.5 {{ $sisa <= 3 ? 'text-red-700' : 'text-amber-700' }}">
                    Tagihan kendaraan <strong>{{ $ps->kendaraan?->nomor_polisi }}</strong>
                    akan kadaluarsa dalam <strong>{{ $sisa }} hari</strong>
                    ({{ $ps->masa_berlaku_pembayaran->format('d M Y') }}).
                    Segera selesaikan pembayaran sebelum masa berlaku habis.
                </p>
            </div>
        </div>
    @endforeach
@endif

{{-- Filters --}}
<div class="bg-background border border-border rounded-lg shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('wp.pajak-saya') }}" class="flex flex-wrap gap-3 items-end">
        <div>
            <label for="status" class="block text-xs font-medium text-muted-foreground mb-1">Status</label>
            <select name="status" id="status"
                    class="h-9 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                <option value="">Semua Status</option>
                <option value="belum_bayar" {{ request('status') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                <option value="menunggu_donasi" {{ request('status') === 'menunggu_donasi' ? 'selected' : '' }}>Menunggu Donasi</option>
                <option value="menunggu_konfirmasi" {{ request('status') === 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                <option value="donasi_diterima" {{ request('status') === 'donasi_diterima' ? 'selected' : '' }}>Donasi Diterima</option>
                <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>
        </div>
        <button type="submit" class="h-9 px-4 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90">
            Filter
        </button>
        <a href="{{ route('wp.pajak-saya') }}" class="h-9 px-4 bg-muted text-foreground rounded-lg text-sm font-medium hover:bg-muted/80 flex items-center">
            Reset
        </a>
    </form>
</div>

@if($pajaks->count() > 0)
    <div class="space-y-4">
        @foreach($pajaks as $pajak)
            <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
                {{-- Header Row --}}
                <div class="px-4 py-3 flex items-center justify-between gap-4 border-b border-border bg-muted/30">
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-semibold text-foreground">{{ $pajak->kendaraan?->nomor_polisi ?? '-' }}</span>
                        <span class="text-xs text-muted-foreground">{{ $pajak->kendaraan?->jenis_kendaraan ? ucfirst($pajak->kendaraan->jenis_kendaraan) : '-' }}</span>
                        @if($pajak->tahun_pajak)
                            <span class="text-xs text-muted-foreground">Tahun {{ $pajak->tahun_pajak }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        @switch($pajak->status)
                            @case('belum_bayar')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Belum Bayar</span>
                                @break
                            @case('menunggu_donasi')
                                @if($pajak->jenis_pembayaran === 'csr_bayar')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Menunggu Donasi</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">Menunggu Pembayaran</span>
                                @endif
                                @break
                            @case('menunggu_konfirmasi')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-700">Menunggu Konfirmasi</span>
                                @break
                            @case('donasi_diterima')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Donasi Diterima</span>
                                @break
                            @case('lunas')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Lunas</span>
                                @break
                            @default
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">{{ ucfirst(str_replace('_', ' ', $pajak->status)) }}</span>
                        @endswitch

                        @if(in_array($pajak->status, ['belum_bayar', 'menunggu_donasi']))
                            <a href="{{ route('wp.pajak.edit', $pajak) }}"
                               class="inline-flex items-center h-7 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                                Edit
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Data Nominal --}}
                <div class="px-4 py-3 grid grid-cols-2 sm:grid-cols-4 gap-3 border-b border-border text-sm">
                    <div>
                        <p class="text-xs text-muted-foreground">Pokok</p>
                        <p class="font-semibold text-foreground">Rp {{ number_format($pajak->nominal_pokok, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted-foreground">Sanksi</p>
                        <p class="font-semibold text-foreground">Rp {{ number_format($pajak->nominal_sanksi, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted-foreground">Total</p>
                        <p class="font-bold text-primary">Rp {{ number_format($pajak->nominal_total, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted-foreground">Masa Berlaku Pembayaran</p>
                        @if($pajak->masa_berlaku_pembayaran)
                            @php $sisa = $pajak->sisaHari(); @endphp
                            <p class="font-semibold {{ $sisa !== null && $sisa <= 3 ? 'text-red-600' : ($sisa !== null && $sisa <= 7 ? 'text-amber-600' : 'text-foreground') }}">
                                {{ $pajak->masa_berlaku_pembayaran->format('d M Y') }}
                            </p>
                            @if($sisa !== null && $sisa <= 7 && $sisa > 0)
                                <p class="text-xs {{ $sisa <= 3 ? 'text-red-500' : 'text-amber-500' }} font-medium mt-0.5">
                                    ⚠ Sisa {{ $sisa }} hari
                                </p>
                            @endif
                        @else
                            <p class="text-muted-foreground">-</p>
                        @endif
                    </div>
                </div>

                {{-- Keterangan dari Admin --}}
                @if($pajak->keterangan)
                    <div class="px-4 py-3 bg-blue-50 border-b border-blue-100">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-xs font-semibold text-blue-800">Keterangan dari Admin</p>
                                <p class="text-sm text-blue-700 mt-0.5">{{ $pajak->keterangan }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Indikator bukti bayar sudah diupload --}}
                @if($pajak->status === 'menunggu_konfirmasi' && $pajak->bukti_pembayaran_path)
                    <div class="px-4 py-3 bg-purple-50 border-b border-purple-100">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-purple-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="text-xs font-semibold text-purple-800">Bukti pembayaran telah diupload</p>
                                    <p class="text-xs text-purple-600 mt-0.5">Menunggu konfirmasi BPKA · {{ $pajak->tanggal_pembayaran?->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                {{-- Preview Bukti --}}
                                <button type="button"
                                        onclick="openPreviewBukti('{{ route('files.download', ['bukti_pembayaran', $pajak->id]) }}', {{ $pajak->canUploadBuktiBayar() ? 'true' : 'false' }}, {{ $pajak->id }})"
                                        class="inline-flex items-center h-7 px-3 rounded-md border border-purple-300 bg-white text-purple-700 text-xs font-medium hover:bg-purple-50 transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Lihat Bukti
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Metode: Menunggu Donasi CSR --}}
                @if($pajak->status === 'menunggu_donasi' && $pajak->jenis_pembayaran === 'csr_bayar')
                    <div class="px-4 py-3 bg-yellow-50 border-b border-yellow-100">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-yellow-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div>
                                <p class="text-xs font-semibold text-yellow-800">Menunggu Donasi CSR</p>
                                <p class="text-xs text-yellow-600 mt-0.5">Anda memilih menunggu donasi. Data Anda tersedia untuk CSR/Perusahaan.</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Metode: Bayar Sendiri (belum upload) --}}
                @if($pajak->status === 'menunggu_donasi' && !$pajak->jenis_pembayaran)
                    <div class="px-4 py-3 border-b border-border bg-indigo-50/50">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span class="text-xs font-semibold text-indigo-800">Upload bukti pembayaran Anda untuk verifikasi Admin/BPKA</span>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" onclick="openUploadModal({{ $pajak->id }})"
                                        class="inline-flex items-center h-8 px-3 rounded-md bg-indigo-600 text-white text-xs font-medium hover:bg-indigo-700 transition-colors">
                                    Upload Bukti
                                </button>
                                <button type="button" onclick="openCameraModal({{ $pajak->id }})"
                                        class="inline-flex items-center h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                                    Ambil Foto
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    @if($pajaks->hasPages())
        <div class="mt-4">
            {{ $pajaks->links() }}
        </div>
    @endif
@else
    <div class="bg-background border border-border rounded-lg shadow-sm p-6 text-center">
        <p class="text-muted-foreground">Belum ada data pajak.</p>
    </div>
@endif

{{-- Modal Preview Bukti --}}
<div id="previewBuktiModal" style="display:none; position:fixed; inset:0; z-index:9999;">
    {{-- Backdrop --}}
    <div onclick="closePreviewBukti()"
         style="position:fixed; inset:0; background:rgba(0,0,0,0.75);"></div>
    {{-- Card --}}
    <div style="position:fixed; inset:0; display:flex; align-items:center; justify-content:center; padding:1rem; pointer-events:none;">
        <div style="background:white; border-radius:0.75rem; box-shadow:0 25px 50px rgba(0,0,0,0.4); width:100%; max-width:480px; pointer-events:auto; overflow:hidden;">
            {{-- Header --}}
            <div style="padding:1rem 1.25rem; border-bottom:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <p style="font-weight:600; font-size:0.9rem; color:#111827;">Bukti Pembayaran</p>
                    <p style="font-size:0.75rem; color:#6b7280; margin-top:2px;">Menunggu konfirmasi BPKA</p>
                </div>
                <button onclick="closePreviewBukti()" style="color:#9ca3af; cursor:pointer; background:none; border:none; padding:4px;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Gambar --}}
            <div style="padding:1rem; background:#f9fafb;">
                <div id="previewBuktiLoading"
                     style="display:flex; align-items:center; justify-content:center; height:260px; color:#6b7280; font-size:0.85rem; gap:8px;">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" style="animation:spin 1s linear infinite;"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" style="opacity:0.25"/><path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" style="opacity:0.75"/></svg>
                    Memuat gambar...
                </div>
                <div style="display:flex; align-items:center; justify-content:center; min-height:260px;">
                    <img id="previewBuktiImg" src="" alt="Bukti Pembayaran"
                         style="display:none; max-width:100%; max-height:380px; object-fit:contain; border-radius:0.5rem; border:1px solid #e5e7eb;"
                         onload="document.getElementById('previewBuktiLoading').style.display='none'; this.style.display='block';"
                         onerror="document.getElementById('previewBuktiLoading').innerHTML='Gagal memuat gambar.';">
                </div>
            </div>

            {{-- Footer --}}
            <div style="padding:0.875rem 1.25rem; border-top:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between; gap:0.75rem;">
                <button onclick="closePreviewBukti()"
                        style="height:36px; padding:0 1rem; border-radius:6px; border:1px solid #d1d5db; background:white; font-size:0.85rem; font-weight:500; cursor:pointer;">
                    Tutup
                </button>
                <button id="btnGantiBukti" onclick="gantiDariPreview()"
                        style="display:none; height:36px; padding:0 1rem; border-radius:6px; border:none; background:#7c3aed; color:white; font-size:0.85rem; font-weight:500; cursor:pointer; align-items:center; gap:6px;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:inline;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Upload Ulang
                </button>
            </div>
        </div>
    </div>
</div>
<style>@keyframes spin{to{transform:rotate(360deg)}}</style>

{{-- Upload Bukti Bayar Modal --}}
<div id="uploadModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black/50" onclick="closeUploadModal()"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-background rounded-lg border border-border shadow-xl w-full max-w-md z-10">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h3 class="font-semibold text-foreground">Upload Bukti Pembayaran</h3>
                <button type="button" onclick="closeUploadModal()" class="text-muted-foreground hover:text-foreground">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="uploadForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-foreground mb-1">Bukti Pembayaran</label>
                    <div class="flex gap-2">
                        <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-11 rounded-lg border-2 border-dashed border-border hover:border-primary/50 hover:bg-primary/5 transition-colors text-sm text-muted-foreground">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Pilih File
                            <input type="file" id="fileInput" accept="image/*" name="bukti_pembayaran" class="hidden" onchange="previewUploadFile(this)">
                        </label>
                    </div>
                    <p class="text-xs text-muted-foreground mt-1">Foto bukti transfer/pembayaran. Maks 5MB (JPG/PNG).</p>
                </div>

                {{-- Preview --}}
                <div id="previewContainer" class="hidden">
                    <div class="relative inline-block">
                        <img id="previewImage" src="" alt="Preview" class="w-full h-40 object-cover rounded-lg border border-border">
                        <button type="button" onclick="removePreview()" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-600">&times;</button>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeUploadModal()" class="h-9 px-4 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="submitBtn" class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors disabled:opacity-50" disabled>
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Hidden camera input --}}
<input type="file" id="cameraInput" accept="image/*" capture="environment" class="hidden" onchange="previewCameraFile(this)">

<script>
    let currentPajakId = null;
    let previewPajakId = null;

    function openPreviewBukti(url, bisaGanti, pajakId) {
        previewPajakId = pajakId;
        var img     = document.getElementById('previewBuktiImg');
        var loading = document.getElementById('previewBuktiLoading');
        var btnGanti = document.getElementById('btnGantiBukti');
        var modal   = document.getElementById('previewBuktiModal');

        // Reset
        img.style.display = 'none';
        img.src = '';
        loading.style.display = 'flex';
        loading.innerHTML = '<svg width="20" height="20" fill="none" viewBox="0 0 24 24" style="animation:spin 1s linear infinite;"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" style="opacity:0.25"/><path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" style="opacity:0.75"/></svg>Memuat gambar...';

        // Tampilkan modal dulu
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';

        // Load gambar
        img.src = url;

        // Tombol ganti
        btnGanti.style.display = bisaGanti ? 'inline-flex' : 'none';
    }

    function closePreviewBukti() {
        document.getElementById('previewBuktiModal').style.display = 'none';
        document.getElementById('previewBuktiImg').src = '';
        document.body.style.overflow = '';
        previewPajakId = null;
    }

    function gantiDariPreview() {
        var id = previewPajakId;
        closePreviewBukti();
        if (id) openUploadModal(id);
    }

    function openUploadModal(pajakId) {
        currentPajakId = pajakId;
        document.getElementById('uploadForm').action = '{{ url("/wp/pajak") }}/' + pajakId + '/upload-bukti';
        document.getElementById('uploadModal').classList.remove('hidden');
        removePreview();
    }

    function openCameraModal(pajakId) {
        currentPajakId = pajakId;
        document.getElementById('uploadForm').action = '{{ url("/wp/pajak") }}/' + pajakId + '/upload-bukti';
        document.getElementById('cameraInput').click();
    }

    function closeUploadModal() {
        document.getElementById('uploadModal').classList.add('hidden');
        removePreview();
        currentPajakId = null;
    }

    function previewUploadFile(input) {
        if (input.files && input.files[0]) {
            showPreview(input.files[0]);
        }
    }

    function previewCameraFile(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            document.getElementById('fileInput').files = dataTransfer.files;
            showPreview(file);
            document.getElementById('uploadModal').classList.remove('hidden');
        }
    }

    function showPreview(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('previewContainer').classList.remove('hidden');
            document.getElementById('submitBtn').disabled = false;
        };
        reader.readAsDataURL(file);
    }

    function removePreview() {
        document.getElementById('previewContainer').classList.add('hidden');
        document.getElementById('previewImage').src = '';
        document.getElementById('fileInput').value = '';
        document.getElementById('cameraInput').value = '';
        document.getElementById('submitBtn').disabled = true;
    }
</script>
@endsection
