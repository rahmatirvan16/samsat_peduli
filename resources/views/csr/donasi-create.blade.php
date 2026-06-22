@extends('layouts.app')

@section('title', 'Buat Donasi')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-foreground">Buat Donasi Baru</h1>
    <p class="text-sm text-muted-foreground mt-1">Pilih Wajib Pajak yang membutuhkan donasi</p>
</div>

{{-- WP List Needing Donation --}}
@if($pajaks->count() > 0)
<div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-border">
        <h2 class="text-lg font-semibold">Wajib Pajak Menunggu Donasi ({{ $pajaks->count() }})</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-muted/50">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Nama WP</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">NIK</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tahun Pajak</th>
                    <th class="text-right px-4 py-3 font-medium text-muted-foreground">Nominal Total</th>
                    <th class="text-right px-4 py-3 font-medium text-muted-foreground">Donasi (50%)</th>
                    <th class="text-center px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($pajaks as $pajak)
                <tr class="hover:bg-muted/30">
                    <td class="px-4 py-3 font-medium">{{ $pajak->wajibPajak?->nama_lengkap ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $pajak->wajibPajak?->nik ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $pajak->kendaraan?->merek }} {{ $pajak->kendaraan?->tipe }} ({{ $pajak->kendaraan?->nomor_polisi }})</td>
                    <td class="px-4 py-3">{{ $pajak->tahun_pajak }}</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($pajak->nominal_total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-emerald-600">Rp {{ number_format($pajak->nominal_total * 0.5, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('csr.donasi-create', ['pajak_id' => $pajak->id]) }}"
                           class="inline-flex items-center px-3 py-1.5 bg-primary text-primary-foreground rounded-lg text-xs font-medium hover:bg-primary/90">
                            Pilih
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="bg-background border border-border rounded-lg shadow-sm p-6 text-center">
    <p class="text-muted-foreground">Saat ini tidak ada WP yang membutuhkan donasi.</p>
</div>
@endif

{{-- Donation Form (shown when a WP is selected) --}}
@if($selectedPajak)
<div x-data="{ showModal: true }" x-init="" class="mt-6">
    <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-emerald-50">
            <h2 class="text-lg font-semibold text-emerald-800">Form Donasi</h2>
        </div>
        <form action="{{ route('csr.donasi.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            <input type="hidden" name="pajak_kendaraan_id" value="{{ $selectedPajak->id }}">

            <div class="bg-muted/30 rounded-lg p-4 mb-4">
                <h3 class="font-medium mb-2">Detail Pajak Terpilih</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                    <div><span class="text-muted-foreground">WP:</span> {{ $selectedPajak->wajibPajak?->nama_lengkap }}</div>
                    <div><span class="text-muted-foreground">Kendaraan:</span> {{ $selectedPajak->kendaraan?->merek }} {{ $selectedPajak->kendaraan?->tipe }} ({{ $selectedPajak->kendaraan?->nomor_polisi }})</div>
                    <div><span class="text-muted-foreground">Tahun Pajak:</span> {{ $selectedPajak->tahun_pajak }}</div>
                    <div><span class="text-muted-foreground">Nominal Pajak:</span> Rp {{ number_format($selectedPajak->nominal_total, 0, ',', '.') }}</div>
                </div>
                <div class="mt-2 text-sm font-semibold text-emerald-700">
                    Nominal Donasi (50%): Rp {{ number_format($selectedPajak->nominal_total * 0.5, 0, ',', '.') }}
                </div>
            </div>

            <div>
                <label for="bukti_transfer" class="block text-sm font-medium text-foreground mb-1">Bukti Transfer <span class="text-red-500">*</span></label>
                <input type="file" name="bukti_transfer" id="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full text-sm file:mr-3 file:h-9 file:rounded-lg file:border-0 file:bg-primary file:text-primary-foreground file:px-4 file:text-sm file:font-medium hover:file:bg-primary/90">
                <p class="text-xs text-muted-foreground mt-1">JPG, PNG, atau PDF. Maks 5MB.</p>
                @error('bukti_transfer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('csr.donasi-create') }}" class="text-sm text-muted-foreground hover:text-foreground">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center px-6 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition-colors">
                    Kirim Donasi
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
