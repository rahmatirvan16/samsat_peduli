@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="space-y-6 max-w-3xl">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('user.index') }}"
           class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-border hover:bg-accent transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h2 class="text-xl font-semibold text-foreground">Detail User</h2>
            <p class="text-sm text-muted-foreground">{{ $user->email }}</p>
        </div>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('user.edit', $user) }}"
               class="h-9 px-4 inline-flex items-center gap-2 rounded-lg border border-border text-sm font-medium hover:bg-accent transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
        </div>
    </div>

    {{-- Info Akun --}}
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Informasi Akun</h3>
        </div>
        <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-xs text-muted-foreground mb-1">Nama</p>
                <p class="text-sm font-medium text-foreground">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Email</p>
                <p class="text-sm text-foreground">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Telepon</p>
                <p class="text-sm text-foreground">{{ $user->phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Role</p>
                @forelse($user->roles as $role)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                        {{ $role->name }}
                    </span>
                @empty
                    <span class="text-sm text-muted-foreground">-</span>
                @endforelse
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Terdaftar</p>
                <p class="text-sm text-foreground">{{ $user->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Verifikasi Email</p>
                @if($user->email_verified_at)
                    <span class="inline-flex items-center gap-1 text-xs text-emerald-600">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Terverifikasi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 text-xs text-amber-600">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Belum Verifikasi
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Perusahaan (CSR) --}}
    @if($user->perusahaan)
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Perusahaan CSR</h3>
        </div>
        <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-xs text-muted-foreground mb-1">Nama Perusahaan</p>
                <p class="text-sm font-medium text-foreground">{{ $user->perusahaan->nama_perusahaan }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Status</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->perusahaan->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                    {{ ucfirst($user->perusahaan->status) }}
                </span>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Penanggung Jawab</p>
                <p class="text-sm text-foreground">{{ $user->perusahaan->penanggung_jawab }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Telepon</p>
                <p class="text-sm text-foreground">{{ $user->perusahaan->telepon }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Wajib Pajak --}}
    @if($user->wajibPajak)
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Data Wajib Pajak</h3>
        </div>
        <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-xs text-muted-foreground mb-1">Nama Lengkap</p>
                <p class="text-sm font-medium text-foreground">{{ $user->wajibPajak->nama_lengkap }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">NIK</p>
                <p class="text-sm text-foreground font-mono">{{ $user->wajibPajak->nik }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Jenis Disabilitas</p>
                <p class="text-sm text-foreground">{{ ucfirst($user->wajibPajak->jenis_disabilitas) }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Status Verifikasi</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                    {{ str_replace('_', ' ', $user->wajibPajak->status_verifikasi) }}
                </span>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection
