@extends('layouts.app')

@section('title', 'Detail Perusahaan')

@section('content')
<div class="space-y-6 max-w-4xl">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('perusahaan.index') }}"
           class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-border hover:bg-accent transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h2 class="text-xl font-semibold text-foreground">Detail Perusahaan</h2>
            <p class="text-sm text-muted-foreground">{{ $perusahaan->nama_perusahaan }}</p>
        </div>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('perusahaan.edit', $perusahaan) }}"
               class="h-9 px-4 inline-flex items-center gap-2 rounded-lg border border-border text-sm font-medium hover:bg-accent transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
        </div>
    </div>

    {{-- Info Perusahaan --}}
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Informasi Perusahaan</h3>
        </div>
        <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-xs text-muted-foreground mb-1">Nama Perusahaan</p>
                <p class="text-sm font-medium text-foreground">{{ $perusahaan->nama_perusahaan }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Status</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $perusahaan->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                    {{ ucfirst($perusahaan->status) }}
                </span>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Penanggung Jawab</p>
                <p class="text-sm text-foreground">{{ $perusahaan->penanggung_jawab }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Telepon</p>
                <p class="text-sm text-foreground">{{ $perusahaan->telepon }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Email</p>
                <p class="text-sm text-foreground">{{ $perusahaan->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Terdaftar</p>
                <p class="text-sm text-foreground">{{ $perusahaan->created_at->format('d M Y') }}</p>
            </div>
            @if($perusahaan->alamat)
            <div class="sm:col-span-2">
                <p class="text-xs text-muted-foreground mb-1">Alamat</p>
                <p class="text-sm text-foreground">{{ $perusahaan->alamat }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        <div class="rounded-lg border border-border bg-background shadow-sm px-5 py-4">
            <p class="text-xs text-muted-foreground mb-1">Total User CSR</p>
            <p class="text-2xl font-bold text-foreground">{{ $perusahaan->users->count() }}</p>
        </div>
        <div class="rounded-lg border border-border bg-background shadow-sm px-5 py-4">
            <p class="text-xs text-muted-foreground mb-1">Total Donasi</p>
            <p class="text-2xl font-bold text-foreground">{{ $perusahaan->donasis->count() }}</p>
        </div>
        <div class="rounded-lg border border-border bg-background shadow-sm px-5 py-4">
            <p class="text-xs text-muted-foreground mb-1">Donasi Dikonfirmasi</p>
            <p class="text-2xl font-bold text-emerald-600">{{ $perusahaan->donasis->where('status', 'dikonfirmasi')->count() }}</p>
        </div>
    </div>

    {{-- Daftar User CSR --}}
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">User CSR</h3>
        </div>
        @if($perusahaan->users->isEmpty())
            <div class="px-6 py-10 text-center">
                <p class="text-sm text-muted-foreground">Belum ada user yang terdaftar di perusahaan ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Telepon</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($perusahaan->users as $user)
                        <tr class="hover:bg-muted/30 transition-colors">
                            <td class="px-6 py-3 font-medium text-foreground">{{ $user->name }}</td>
                            <td class="px-6 py-3 text-muted-foreground">{{ $user->email }}</td>
                            <td class="px-6 py-3 text-muted-foreground">{{ $user->phone ?? '-' }}</td>
                            <td class="px-6 py-3 text-muted-foreground">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Riwayat Donasi --}}
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Riwayat Donasi</h3>
        </div>
        @if($perusahaan->donasis->isEmpty())
            <div class="px-6 py-10 text-center">
                <p class="text-sm text-muted-foreground">Belum ada donasi dari perusahaan ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Nominal Donasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Persentase</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($perusahaan->donasis->sortByDesc('created_at') as $donasi)
                        <tr class="hover:bg-muted/30 transition-colors">
                            <td class="px-6 py-3 text-muted-foreground">{{ $donasi->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-3 font-medium text-foreground">Rp {{ number_format($donasi->nominal_donasi, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-muted-foreground">{{ $donasi->persentase }}%</td>
                            <td class="px-6 py-3">
                                @php
                                    $statusClass = match($donasi->status) {
                                        'dikonfirmasi' => 'bg-emerald-100 text-emerald-700',
                                        'ditolak'      => 'bg-red-100 text-red-700',
                                        'menunggu_konfirmasi' => 'bg-amber-100 text-amber-700',
                                        default        => 'bg-muted text-muted-foreground',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                    {{ str_replace('_', ' ', $donasi->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
