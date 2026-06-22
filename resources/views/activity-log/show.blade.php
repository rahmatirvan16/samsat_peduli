@extends('layouts.app')

@section('title', 'Detail Activity Log')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('activity-log.index') }}" class="text-muted-foreground hover:text-foreground transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-xl font-semibold text-foreground">Detail Log</h2>
    </div>

    <div class="bg-background rounded-lg border border-border shadow-sm p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-muted-foreground">User</label>
                <p class="text-foreground">{{ $activityLog->causer?->name ?? 'System' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-muted-foreground">Modul</label>
                <p class="text-foreground">{{ $activityLog->log_name }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-muted-foreground">Event</label>
                @php
                    $event = $activityLog->event ?? $activityLog->description;
                    $badgeStyles = [
                        'created' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        'updated' => 'bg-blue-100 text-blue-700 border-blue-200',
                        'deleted' => 'bg-red-100 text-red-700 border-red-200',
                    ];
                    $badgeClass = $badgeStyles[$event] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">{{ strtoupper($event) }}</span>
            </div>
            <div>
                <label class="text-sm font-medium text-muted-foreground">Waktu</label>
                <p class="text-foreground">{{ $activityLog->created_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>

        <div class="pt-4 border-t border-border">
            @if($event === 'updated' && $activityLog->properties->has('old'))
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="rounded-lg overflow-hidden border border-zinc-800 bg-zinc-950">
                        <div class="flex items-center gap-2 px-4 py-2.5 border-b border-zinc-800 bg-zinc-900">
                            <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                            <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                            <span class="text-xs font-semibold text-red-400 ml-2">Data Sebelum</span>
                        </div>
                        <pre class="p-4 text-sm font-mono text-red-300/90 overflow-x-auto whitespace-pre-wrap leading-relaxed"><code>{{ json_encode($activityLog->properties->get('old'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                    </div>
                    <div class="rounded-lg overflow-hidden border border-zinc-800 bg-zinc-950">
                        <div class="flex items-center gap-2 px-4 py-2.5 border-b border-zinc-800 bg-zinc-900">
                            <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                            <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                            <span class="text-xs font-semibold text-green-400 ml-2">Data Sesudah</span>
                        </div>
                        <pre class="p-4 text-sm font-mono text-green-300/90 overflow-x-auto whitespace-pre-wrap leading-relaxed"><code>{{ json_encode($activityLog->properties->get('attributes'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                    </div>
                </div>
            @else
                <div class="rounded-lg overflow-hidden border border-zinc-800 bg-zinc-950">
                    <div class="flex items-center justify-between px-4 py-2.5 border-b border-zinc-800 bg-zinc-900">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                            <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                            <span class="text-xs font-medium text-zinc-400 ml-2">Properties</span>
                        </div>
                        <button x-data="{ copied: false }" @click="navigator.clipboard.writeText({{ json_encode(json_encode($activityLog->properties->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}); copied = true; setTimeout(() => copied = false, 2000)" class="text-zinc-500 hover:text-zinc-300 transition-colors p-1 rounded hover:bg-zinc-800">
                            <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <svg x-show="copied" class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </button>
                    </div>
                    <pre class="p-4 text-sm leading-relaxed font-mono"><code class="text-zinc-300">{{ json_encode($activityLog->properties->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
