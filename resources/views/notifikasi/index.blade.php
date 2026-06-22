@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-foreground">Notifikasi</h2>
                @if($unreadCount > 0)
                    <p class="text-sm text-muted-foreground mt-0.5">{{ $unreadCount }} notifikasi belum dibaca</p>
                @endif
            </div>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifikasi.read-all') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-border bg-background px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        {{-- Notifications List --}}
        <div class="space-y-2">
            @forelse($notifikasis as $notifikasi)
                <div class="rounded-lg border bg-background shadow-sm p-4 {{ $notifikasi->dibaca ? 'border-border' : 'bg-blue-50 border-l-4 border-l-blue-400 border-t-border border-r-border border-b-border' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                @if(!$notifikasi->dibaca)
                                    <span class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></span>
                                @endif
                                <h3 class="text-sm font-medium text-foreground truncate">{{ $notifikasi->judul }}</h3>
                            </div>
                            <p class="text-sm text-muted-foreground mt-1">{{ $notifikasi->pesan }}</p>
                            <div class="flex items-center gap-3 mt-2">
                                <span class="text-xs text-muted-foreground">{{ $notifikasi->created_at->diffForHumans() }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-muted text-muted-foreground">
                                    {{ $notifikasi->tipe }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            @if(!$notifikasi->dibaca)
                                <form method="POST" action="{{ route('notifikasi.read', $notifikasi) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-1.5 text-xs font-medium h-8 hover:bg-accent transition-colors">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-muted-foreground">Dibaca {{ $notifikasi->dibaca_at?->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-border bg-background shadow-sm p-8 text-center">
                    <svg class="w-12 h-12 text-muted-foreground/50 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <p class="text-sm text-muted-foreground">Tidak ada notifikasi.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="flex justify-center">
            {{ $notifikasis->withQueryString()->links() }}
        </div>
    </div>
@endsection
