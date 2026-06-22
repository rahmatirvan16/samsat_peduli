@extends('layouts.app')

@section('title', 'Dashboard BPKA')

@section('content')
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-foreground">Dashboard BPKA</h2>
            <p class="text-sm text-muted-foreground mt-1">Ringkasan data Badan Pelayanan Kependudukan dan Administrasi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            {{-- WP Pending --}}
            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">WP Pending</p>
                        <p class="text-3xl font-bold text-foreground mt-1">{{ $stats['wp_pending'] }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('bpka.verifikasi') }}" class="text-sm text-primary hover:underline">Lihat detail &rarr;</a>
                </div>
            </div>

            {{-- WP Verifikasi Ulang --}}
            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">WP Verifikasi Ulang</p>
                        <p class="text-3xl font-bold text-foreground mt-1">{{ $stats['wp_pengajuan_ulang'] }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('bpka.verifikasi') }}" class="text-sm text-primary hover:underline">Lihat detail &rarr;</a>
                </div>
            </div>

            {{-- WP Belum SIREHSOS --}}
            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">WP Belum SIREHSOS</p>
                        <p class="text-3xl font-bold text-foreground mt-1">{{ $stats['wp_belum_sirehsos'] }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-red-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- WP Terverifikasi --}}
            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">WP Terverifikasi</p>
                        <p class="text-3xl font-bold text-foreground mt-1">{{ $stats['wp_terverifikasi'] }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Donasi Pending --}}
            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Donasi Pending</p>
                        <p class="text-3xl font-bold text-foreground mt-1">{{ $stats['donasi_pending'] }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('bpka.donasi') }}" class="text-sm text-primary hover:underline">Lihat detail &rarr;</a>
                </div>
            </div>

            {{-- Pajak Menunggu --}}
            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Pajak Menunggu</p>
                        <p class="text-3xl font-bold text-foreground mt-1">{{ $stats['pajak_menunggu'] }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Pajak Lunas --}}
            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Pajak Lunas</p>
                        <p class="text-3xl font-bold text-foreground mt-1">{{ $stats['pajak_lunas'] }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('bpka.pembayaran') }}" class="text-sm text-primary hover:underline">Lihat detail &rarr;</a>
                </div>
            </div>
        </div>
    </div>
@endsection
