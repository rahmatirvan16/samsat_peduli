@extends('layouts.app')

@section('title', 'Ajukan Pajak Baru')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .step-circle { width: 2.25rem; height: 2.25rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; font-weight: 700; transition: all 0.2s; }
    .step.active .step-circle { background: var(--c-primary); color: var(--c-primary-foreground); }
    .step.completed .step-circle { background: #10b981; color: #fff; }
    .step:not(.active):not(.completed) .step-circle { background: var(--c-muted); color: var(--c-muted-foreground); }
    .step.active .step-label { color: var(--c-primary); font-weight: 600; }
    .step.completed .step-label { color: #059669; }
    .step-line { height: 2px; flex: 1; background: var(--c-muted); margin: 0 0.5rem; }
    .step-line.done { background: #10b981; }
    #map { height: 450px; border-radius: 0.75rem; z-index: 0; }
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
</style>
@endpush

@section('content')
<div x-data="ajukanPajakForm()" class="max-w-3xl mx-auto">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-foreground">Ajukan Pajak Baru</h1>
        <p class="text-sm text-muted-foreground mt-1">Lengkapi data berikut untuk mengajukan pajak kendaraan</p>
    </div>

    <form action="{{ route('wp.ajukan-pajak.store') }}" method="POST" enctype="multipart/form-data" id="ajukanPajakFormEl">
        @csrf

        {{-- Step Indicator --}}
        <div class="flex items-center justify-center mb-8 px-2">
            <template x-for="(s, i) in steps" :key="i">
                <div class="flex items-center" :class="i < steps.length - 1 ? 'flex-1' : ''">
                    <div class="step flex flex-col items-center"
                         :class="{ 'active': currentStep === i, 'completed': currentStep > i }">
                        <div class="step-circle" x-text="currentStep > i ? '✓' : (i + 1)"></div>
                        <span class="step-label text-xs mt-1 whitespace-nowrap" x-text="s"></span>
                    </div>
                    <div x-show="i < steps.length - 1" class="step-line" :class="{ 'done': currentStep > i }"></div>
                </div>
            </template>
        </div>

        {{-- STEP 1: Data Kendaraan + STNK --}}
        <div x-show="currentStep === 0" x-transition>
            <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border">
                    <h2 class="text-lg font-semibold">Data Kendaraan & STNK</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Masukkan data kendaraan dan upload foto STNK</p>
                </div>
                <div class="p-6 space-y-4">
                    <div class="space-y-4">
                        <div>
                            <label for="nomor_polisi" class="block text-sm font-medium text-foreground mb-1">Nomor Polisi <span class="text-red-500">*</span></label>
                            <input type="text" name="nomor_polisi" id="nomor_polisi" value="{{ old('nomor_polisi') }}" x-model="form.nomor_polisi"
                                   class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 uppercase"
                                   placeholder="Contoh: BL 1234 AB">
                            @error('nomor_polisi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="jenis_kendaraan" class="block text-sm font-medium text-foreground mb-1">Jenis Kendaraan <span class="text-red-500">*</span></label>
                            <select name="jenis_kendaraan" id="jenis_kendaraan" x-model="form.jenis_kendaraan"
                                    class="w-full h-10 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                                <option value="">-- Pilih Jenis Kendaraan --</option>
                                <option value="motor" {{ old('jenis_kendaraan') === 'motor' ? 'selected' : '' }}>Sepeda Motor</option>
                                <option value="mobil" {{ old('jenis_kendaraan') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                            </select>
                            @error('jenis_kendaraan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-foreground mb-1">Foto STNK <span class="text-red-500">*</span></label>
                            <div class="flex gap-2">
                                <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-11 rounded-lg border-2 border-dashed border-border hover:border-primary/50 hover:bg-primary/5 transition-colors text-sm text-muted-foreground">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Pilih File
                                    <input type="file" accept="image/*" class="hidden" @change="previewFile($event, 'stnk')">
                                </label>
                                <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-11 rounded-lg border-2 border-dashed border-primary/40 bg-primary/5 hover:bg-primary/10 transition-colors text-sm text-primary font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Ambil Foto
                                    <input type="file" accept="image/*" capture="environment" class="hidden" @change="previewCapture($event, 'stnk')">
                                </label>
                            </div>
                            <input type="file" name="foto_stnk" class="hidden">
                            <p class="text-xs text-muted-foreground mt-1">Foto STNK yang jelas. Maks 5MB.</p>
                            @error('foto_stnk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            <template x-if="previews.stnk">
                                <div class="preview-box">
                                    <img :src="previews.stnk" alt="Preview STNK">
                                    <button type="button" class="preview-x" @click="removePreview('stnk')">&times;</button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 2: Nota Pajak + Metode Pembayaran --}}
        <div x-show="currentStep === 1" x-transition>
            <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border">
                    <h2 class="text-lg font-semibold">Nota Pajak & Pembayaran</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Upload nota pajak dan pilih metode pembayaran</p>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-foreground mb-1">Foto Nota Pajak <span class="text-red-500">*</span></label>
                        <div class="flex gap-2">
                            <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-11 rounded-lg border-2 border-dashed border-border hover:border-primary/50 hover:bg-primary/5 transition-colors text-sm text-muted-foreground">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Pilih File
                                <input type="file" accept="image/*" class="hidden" @change="previewFile($event, 'nota')">
                            </label>
                            <label class="flex-1 cursor-pointer flex items-center justify-center gap-2 h-11 rounded-lg border-2 border-dashed border-primary/40 bg-primary/5 hover:bg-primary/10 transition-colors text-sm text-primary font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Ambil Foto
                                <input type="file" accept="image/*" capture="environment" class="hidden" @change="previewCapture($event, 'nota')">
                            </label>
                        </div>
                        <input type="file" name="foto_nota_pajak" class="hidden">
                        <p class="text-xs text-muted-foreground mt-1">Foto nota pajak yang jelas. Maks 5MB.</p>
                        @error('foto_nota_pajak') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        <template x-if="previews.nota">
                            <div class="preview-box">
                                <img :src="previews.nota" alt="Preview Nota Pajak">
                                <button type="button" class="preview-x" @click="removePreview('nota')">&times;</button>
                            </div>
                        </template>
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div class="border-t border-border pt-4">
                        <label class="block text-sm font-medium text-foreground mb-3">Metode Pembayaran <span class="text-red-500">*</span></label>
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
                        @error('metode_pembayaran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 3: Lokasi Pengambilan/Pengantaran --}}
        <div x-show="currentStep === 2" x-transition>
            <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border">
                    <h2 class="text-lg font-semibold">Lokasi Pengambilan & Pengantaran</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Tandai titik lokasi untuk pengambilan dan pengantaran nota pajak</p>
                </div>
                <div class="p-6 space-y-4">
                    {{-- Wilayah Searchable Dropdowns --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div class="wilayah-select">
                            <label class="block text-sm font-medium text-foreground mb-1">Provinsi</label>
                            <input type="text" class="wilayah-input" placeholder="-- Ketik Provinsi --"
                                   x-model="ws.prov.q" @focus="ws.prov.open=true; ws.prov.idx=-1" @blur="setTimeout(()=>ws.prov.open=false,150)"
                                   @keydown.enter.prevent="wsEnter('provinsi')" @keydown.escape="ws.prov.open=false" @keydown.up.prevent="ws.prov.idx>0&&ws.prov.idx--" @keydown.down.prevent="ws.prov.idx<wsFiltered('provinsi').length-1&&ws.prov.idx++">
                            <input type="hidden" name="provinsi_id" x-model="form.provinsi_id">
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
                            <input type="hidden" name="kabupaten_id" x-model="form.kabupaten_id">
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
                            <input type="hidden" name="kecamatan_id" x-model="form.kecamatan_id">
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
                            <input type="hidden" name="desa_id" x-model="form.desa_id">
                            <div x-show="ws.desa.open && wsFiltered('desa').length > 0" class="wilayah-dropdown">
                                <template x-for="(item, i) in wsFiltered('desa')" :key="item.id">
                                    <div class="wilayah-item" :class="{ highlighted: i === ws.desa.idx }"
                                         @mousedown.prevent="wsSelect('desa', item)"
                                         @mouseenter="ws.desa.idx=i" x-text="item.name"></div>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- Map --}}
                    <div>
                        <label class="block text-sm font-medium text-foreground mb-2">Pin Lokasi Anda <span class="text-red-500">*</span></label>
                        <p class="text-xs text-muted-foreground mb-3">Ketuk/tap pada peta untuk menandai lokasi, atau geser penanda ke lokasi yang tepat.</p>
                        <div id="map"></div>
                        <input type="hidden" name="latitude" x-model="form.latitude">
                        <input type="hidden" name="longitude" x-model="form.longitude">
                        @error('latitude') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
        </div>

        {{-- Navigation --}}
        <div class="flex justify-between mt-6">
            <button type="button" x-show="currentStep > 0" @click="currentStep--"
                    class="inline-flex items-center gap-2 px-5 py-2.5 border border-border rounded-lg text-sm font-medium hover:bg-muted/50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </button>
            <div x-show="currentStep === 0" class="flex-1"></div>

            <button type="button" x-show="currentStep < steps.length - 1" @click="nextStep()"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
                Lanjut
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>

            <button type="submit" x-show="currentStep === steps.length - 1"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('alpine:init', () => {
    const WILAYAH_API = 'https://raw.githubusercontent.com/emsifa/api-wilayah-indonesia/master/static/api';

    Alpine.data('ajukanPajakForm', () => ({
        currentStep: 0,
        steps: ['Kendaraan & STNK', 'Nota & Pembayaran', 'Lokasi'],

        form: {
            nomor_polisi: '{{ old("nomor_polisi") }}',
            jenis_kendaraan: '{{ old("jenis_kendaraan") }}',
            metode_pembayaran: 'donasi',
            provinsi_id: '11',
            kabupaten_id: '1108',
            kecamatan_id: '',
            desa_id: '',
            latitude: '',
            longitude: '',
            alamat_lokasi: '',
        },
        provinsis: [],
        kabupatens: [],
        kecamatans: [],
        desas: [],
        previews: { stnk: null, nota: null },
        map: null,
        marker: null,

        // Wilayah search state
        ws: {
            prov: { q: '', open: false, idx: -1 },
            kab:  { q: '', open: false, idx: -1 },
            kec:  { q: '', open: false, idx: -1 },
            desa: { q: '', open: false, idx: -1 },
        },

        init() {
            this.$watch('currentStep', (val) => {
                if (val === 2) {
                    this.$nextTick(() => this.initMap());
                }
            });
            // Load defaults: Aceh > Aceh Besar > kecamatan
            this.loadProvinsis().then(() => {
                this.form.provinsi_id = '11';
                const p = this.provinsis.find(i => i.id === '11');
                if (p) this.ws.prov.q = p.name;
                this.$nextTick(() => {
                    this.loadKabupatens('11').then(() => {
                        this.form.kabupaten_id = '1108';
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
            if (level === 'provinsi') this.form.provinsi_id = item.id;
            else if (level === 'kabupaten') this.form.kabupaten_id = item.id;
            else if (level === 'kecamatan') this.form.kecamatan_id = item.id;
            else this.form.desa_id = item.id;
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
                this.ws.kab.q = ''; this.ws.kec.q = ''; this.ws.desa.q = '';
                this.loadKabupatens(this.form.provinsi_id).then(() => this.geocodeWilayah());
            } else if (level === 'kabupaten') {
                this.ws.kec.q = ''; this.ws.desa.q = '';
                this.loadKecamatans(this.form.kabupaten_id).then(() => this.geocodeWilayah());
            } else if (level === 'kecamatan') {
                this.ws.desa.q = '';
                this.loadDesas(this.form.kecamatan_id).then(() => this.geocodeWilayah());
            } else {
                this.geocodeWilayah();
            }
        },

        geocodeWilayah() {
            let parts = [];
            const desa = this.desas.find(d => d.id === this.form.desa_id);
            const kec = this.kecamatans.find(k => k.id === this.form.kecamatan_id);
            const kab = this.kabupatens.find(k => k.id === this.form.kabupaten_id);
            const prov = this.provinsis.find(p => p.id === this.form.provinsi_id);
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
            this.kabupatens = [];
            this.kecamatans = [];
            this.desas = [];
            this.form.kabupaten_id = '';
            this.form.kecamatan_id = '';
            this.form.desa_id = '';
            if (!provId) return;
            try {
                const r = await fetch(WILAYAH_API + '/regencies/' + provId + '.json');
                this.kabupatens = await r.json();
            } catch {}
        },
        async loadKecamatans(kabId) {
            this.kecamatans = [];
            this.desas = [];
            this.form.kecamatan_id = '';
            this.form.desa_id = '';
            if (!kabId) return;
            try {
                const r = await fetch(WILAYAH_API + '/districts/' + kabId + '.json');
                this.kecamatans = await r.json();
            } catch {}
        },
        async loadDesas(kecId) {
            this.desas = [];
            this.form.desa_id = '';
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

        nextStep() {
            if (this.currentStep === 0) {
                if (!this.form.nomor_polisi) {
                    alert('Nomor polisi wajib diisi.');
                    return;
                }
                if (!this.form.jenis_kendaraan) {
                    alert('Jenis kendaraan wajib dipilih.');
                    return;
                }
            }
            if (this.currentStep === 1) {
                if (!this.form.metode_pembayaran) {
                    alert('Pilih metode pembayaran.');
                    return;
                }
            }
            this.currentStep++;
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

        initMap() {
            if (this.map) {
                this.map.invalidateSize();
                return;
            }
            this.map = L.map('map').setView([-3.3186, 114.5944], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(this.map);

            this.map.on('click', (e) => {
                this.placeMarker(e.latlng.lat, e.latlng.lng);
            });

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((pos) => {
                    this.map.setView([pos.coords.latitude, pos.coords.longitude], 16);
                    this.placeMarker(pos.coords.latitude, pos.coords.longitude);
                }, () => {});
            }
        },

        placeMarker(lat, lng) {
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
            this.reverseGeocode(lat, lng);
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
@endpush
