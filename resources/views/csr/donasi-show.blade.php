@extends('layouts.app')

@section('title', 'Detail Donasi')

@section('content')
<div class="mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('csr.donasi-saya') }}" class="text-muted-foreground hover:text-foreground">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-foreground">Detail Donasi</h1>
            <p class="text-sm text-muted-foreground mt-1">Informasi lengkap donasi Anda</p>
        </div>
    </div>
</div>

<div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-border">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Donasi #{{ $donasi->id }}</h2>
            @switch($donasi->status)
                @case('pending')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Pending</span>
                    @break
                @case('dikonfirmasi')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Dikonfirmasi</span>
                    @break
                @case('ditolak')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Ditolak</span>
                    @break
            @endswitch
        </div>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <div class="text-sm text-muted-foreground">Wajib Pajak</div>
                <div class="font-medium">{{ $donasi->wajibPajak?->nama_lengkap ?? '-' }}</div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Kendaraan</div>
                <div class="font-medium">{{ $donasi->pajakKendaraan?->kendaraan?->merek }} {{ $donasi->pajakKendaraan?->kendaraan?->tipe }} ({{ $donasi->pajakKendaraan?->kendaraan?->nomor_polisi }})</div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Tahun Pajak</div>
                <div class="font-medium">{{ $donasi->pajakKendaraan?->tahun_pajak }}</div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Nominal Pajak</div>
                <div class="font-medium">Rp {{ number_format($donasi->nominal_pajak, 0, ',', '.') }}</div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Nominal Donasi ({{ $donasi->persentase }}%)</div>
                <div class="font-semibold text-emerald-600 text-lg">Rp {{ number_format($donasi->nominal_donasi, 0, ',', '.') }}</div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Tanggal Donasi</div>
                <div class="font-medium">{{ $donasi->created_at->format('d M Y H:i') }}</div>
            </div>
            @if($donasi->confirmedBy)
            <div>
                <div class="text-sm text-muted-foreground">Dikonfirmasi Oleh</div>
                <div class="font-medium">{{ $donasi->confirmedBy->name }}</div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Tanggal Konfirmasi</div>
                <div class="font-medium">{{ $donasi->confirmed_at?->format('d M Y H:i') }}</div>
            </div>
            @endif
            @if($donasi->catatan)
            <div class="md:col-span-2">
                <div class="text-sm text-muted-foreground">Catatan</div>
                <div class="font-medium">{{ $donasi->catatan }}</div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
