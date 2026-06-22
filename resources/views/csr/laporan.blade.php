@extends('layouts.app')

@section('title', 'Laporan Donasi')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-foreground">Laporan Donasi</h1>
        <p class="text-sm text-muted-foreground mt-1">Riwayat donasi perusahaan Anda</p>
    </div>
    <a href="{{ route('csr.laporan.export', request()->only(['status', 'dari_tanggal', 'sampai_tanggal'])) }}"
       class="inline-flex items-center gap-2 h-9 px-4 rounded-md border border-border bg-background text-sm font-medium hover:bg-accent transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export CSV
    </a>
</div>

{{-- Filters --}}
<div class="bg-background border border-border rounded-lg shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('csr.laporan') }}" class="flex flex-wrap gap-3 items-end">
        <div>
            <label for="status" class="block text-xs font-medium text-muted-foreground mb-1">Status</label>
            <select name="status" id="status"
                    class="h-9 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="dikonfirmasi" {{ request('status') === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div>
            <label for="dari_tanggal" class="block text-xs font-medium text-muted-foreground mb-1">Dari Tanggal</label>
            <input type="date" name="dari_tanggal" id="dari_tanggal" value="{{ request('dari_tanggal') }}"
                   class="h-9 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
        </div>
        <div>
            <label for="sampai_tanggal" class="block text-xs font-medium text-muted-foreground mb-1">Sampai Tanggal</label>
            <input type="date" name="sampai_tanggal" id="sampai_tanggal" value="{{ request('sampai_tanggal') }}"
                   class="h-9 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
        </div>
        <button type="submit" class="h-9 px-4 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90">
            Filter
        </button>
        <a href="{{ route('csr.laporan') }}" class="h-9 px-4 bg-muted text-foreground rounded-lg text-sm font-medium hover:bg-muted/80 flex items-center">
            Reset
        </a>
    </form>
</div>

{{-- Summary --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-background border border-border rounded-lg shadow-sm p-6">
        <div class="text-sm text-muted-foreground">Total Nominal Donasi (Filter Aktif)</div>
        <div class="text-xl font-semibold mt-1 text-emerald-600">Rp {{ number_format($totalNominal, 0, ',', '.') }}</div>
    </div>
</div>

{{-- Table --}}
@if($donasis->count() > 0)
<div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-muted/50">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">WP</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                    <th class="text-right px-4 py-3 font-medium text-muted-foreground">Nominal Pajak</th>
                    <th class="text-right px-4 py-3 font-medium text-muted-foreground">Nominal Donasi</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Dikonfirmasi Oleh</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tanggal</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($donasis as $i => $donasi)
                <tr class="hover:bg-muted/30">
                    <td class="px-4 py-3">{{ $donasis->firstItem() + $loop->index }}</td>
                    <td class="px-4 py-3">{{ $donasi->wajibPajak?->nama_lengkap ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $donasi->pajakKendaraan?->kendaraan?->nomor_polisi ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($donasi->nominal_pajak, 0, ',', '.') }}</td>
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
                    <td class="px-4 py-3">{{ $donasi->confirmedBy?->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $donasi->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3 max-w-xs truncate">{{ $donasi->catatan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-4 py-3 border-t border-border">
        {{ $donasis->links() }}
    </div>
</div>
@else
<div class="bg-background border border-border rounded-lg shadow-sm p-6 text-center">
    <p class="text-muted-foreground">Tidak ada data donasi untuk filter yang dipilih.</p>
</div>
@endif
@endsection
