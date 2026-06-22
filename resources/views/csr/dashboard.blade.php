@extends('layouts.app')

@section('title', 'Dashboard CSR')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-foreground">Dashboard CSR</h1>
    <p class="text-sm text-muted-foreground mt-1">Selamat datang, {{ auth()->user()->name }}</p>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-background border border-border rounded-lg shadow-sm p-6">
        <div class="text-sm text-muted-foreground">WP Butuh Donasi</div>
        <div class="text-xl font-semibold mt-1 text-yellow-600">{{ $wpButuhDonasi }}</div>
    </div>

    <div class="bg-background border border-border rounded-lg shadow-sm p-6">
        <div class="text-sm text-muted-foreground">Total Donasi</div>
        <div class="text-xl font-semibold mt-1">{{ $totalDonasi }} (<span class="text-emerald-600">Rp {{ number_format($totalNominalDonasi, 0, ',', '.') }}</span>)</div>
    </div>

    <div class="bg-background border border-border rounded-lg shadow-sm p-6">
        <div class="text-sm text-muted-foreground">Status Donasi</div>
        <div class="flex gap-3 mt-1">
            <span class="text-sm"><span class="font-semibold text-yellow-600">{{ $donasiPending }}</span> Pending</span>
            <span class="text-sm"><span class="font-semibold text-emerald-600">{{ $donasiKonfirmasi }}</span> Dikonfirmasi</span>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="flex gap-3 mb-6">
    <a href="{{ route('csr.donasi-create') }}" class="inline-flex items-center px-4 py-2 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
        Buat Donasi Baru
    </a>
    <a href="{{ route('csr.donasi-saya') }}" class="inline-flex items-center px-4 py-2 bg-background border border-border rounded-lg text-sm font-medium hover:bg-muted/50 transition-colors">
        Donasi Saya
    </a>
    <a href="{{ route('csr.laporan') }}" class="inline-flex items-center px-4 py-2 bg-background border border-border rounded-lg text-sm font-medium hover:bg-muted/50 transition-colors">
        Laporan
    </a>
</div>

{{-- Recent Donations --}}
@if($recentDonasis->count() > 0)
<div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-border">
        <h2 class="text-lg font-semibold">Donasi Terakhir</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-muted/50">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">WP</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                    <th class="text-right px-4 py-3 font-medium text-muted-foreground">Nominal Donasi</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($recentDonasis as $donasi)
                <tr class="hover:bg-muted/30">
                    <td class="px-4 py-3">{{ $donasi->wajibPajak?->nama_lengkap ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $donasi->pajakKendaraan?->kendaraan?->nomor_polisi ?? '-' }}</td>
                    <td class="px-4 py-3 text-right font-medium">Rp {{ number_format($donasi->nominal_donasi, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        @switch($donasi->status)
                            @case('pending')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Pending</span>
                                @break
                            @case('dikonfirmasi')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Dikonfirmasi</span>
                                @break
                            @case('ditolak')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Ditolak</span>
                                @break
                        @endswitch
                    </td>
                    <td class="px-4 py-3">{{ $donasi->created_at->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
