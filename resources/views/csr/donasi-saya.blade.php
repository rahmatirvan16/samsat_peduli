@extends('layouts.app')

@section('title', 'Donasi Saya')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-foreground">Donasi Saya</h1>
        <p class="text-sm text-muted-foreground mt-1">Daftar donasi yang telah Anda berikan</p>
    </div>
    <a href="{{ route('csr.donasi-create') }}" class="inline-flex items-center px-4 py-2 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
        Donasi Baru
    </a>
</div>

{{-- Filter --}}
<div class="bg-background border border-border rounded-lg shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('csr.donasi-saya') }}" class="flex flex-wrap gap-3 items-end">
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
        <button type="submit" class="h-9 px-4 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90">
            Filter
        </button>
        <a href="{{ route('csr.donasi-saya') }}" class="h-9 px-4 bg-muted text-foreground rounded-lg text-sm font-medium hover:bg-muted/80 flex items-center">
            Reset
        </a>
    </form>
</div>

@if($donasis->count() > 0)
<div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-muted/50">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">WP</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                    <th class="text-right px-4 py-3 font-medium text-muted-foreground">Nominal Pajak</th>
                    <th class="text-right px-4 py-3 font-medium text-muted-foreground">Nominal Donasi</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tanggal</th>
                    <th class="text-center px-4 py-3 font-medium text-muted-foreground">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($donasis as $donasi)
                <tr class="hover:bg-muted/30">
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
                    <td class="px-4 py-3">{{ $donasi->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('csr.donasi.show', $donasi->id) }}" class="text-primary hover:underline text-xs font-medium">Lihat</a>
                    </td>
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
    <p class="text-muted-foreground">Belum ada data donasi.</p>
</div>
@endif
@endsection
