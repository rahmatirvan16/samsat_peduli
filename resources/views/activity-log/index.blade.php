@extends('layouts.app')

@section('title', 'Activity Log')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold text-foreground">Activity Log</h2>
    </div>

    <div class="bg-background rounded-lg border border-border shadow-sm p-4">
        <form method="GET" action="{{ route('activity-log.index') }}" class="flex flex-wrap gap-3 items-center">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." class="pl-9 h-9 w-64 rounded-md border border-input bg-background text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-ring">
            </div>
            <select name="modul" class="h-9 rounded-md border border-input bg-background text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-ring">
                <option value="">Semua Modul</option>
                @foreach($modules as $modul)
                    <option value="{{ $modul }}" {{ request('modul') === $modul ? 'selected' : '' }}>{{ $modul }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="h-9 rounded-md border border-input bg-background text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-ring">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="h-9 rounded-md border border-input bg-background text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-ring">
            <button type="submit" class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium shadow hover:bg-primary/90 transition-colors">Filter</button>
            <a href="{{ route('activity-log.index') }}" class="h-9 px-4 inline-flex items-center rounded-md border border-input bg-background text-sm font-medium shadow-sm hover:bg-accent transition-colors">Reset</a>
        </form>
    </div>

    <div class="bg-background rounded-lg border border-border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground">User</th>
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground">Aksi</th>
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground">Modul</th>
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground">Waktu</th>
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground"></th>
                    </tr>
                </thead>
                @foreach($activities as $activity)
                    @php
                        $event = $activity->event ?? $activity->description;
                        $badgeStyles = [
                            'created' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                            'updated' => 'bg-blue-100 text-blue-700 border-blue-200',
                            'deleted' => 'bg-red-100 text-red-700 border-red-200',
                        ];
                        $badgeClass = $badgeStyles[$event] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                    @endphp
                    <tbody x-data="{ expanded: false }">
                        <tr class="border-b border-border hover:bg-muted/30">
                            <td class="px-4 py-3 text-foreground">{{ $activity->causer?->name ?? 'System' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    {{ strtoupper($event) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">{{ $activity->log_name }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <button @click="expanded = !expanded" class="text-muted-foreground hover:text-foreground transition-colors">
                                    <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                </button>
                            </td>
                        </tr>
                        <template x-if="expanded">
                            <tr>
                                <td colspan="5" class="px-0 py-0">
                                    <div x-show="expanded"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 -translate-y-1"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         class="px-6 py-4 bg-muted/30 border-t border-b border-border">
                                        @if($event === 'updated' && $activity->properties->has('old'))
                                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                                <div class="rounded-lg overflow-hidden border border-zinc-800 bg-zinc-950">
                                                    <div class="flex items-center gap-2 px-4 py-2.5 border-b border-zinc-800 bg-zinc-900">
                                                        <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                                                        <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                                                        <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                                                        <span class="text-xs font-semibold text-red-400 ml-2">Data Sebelum</span>
                                                    </div>
                                                    <pre class="p-4 text-sm font-mono text-red-300/90 overflow-x-auto whitespace-pre-wrap"><code>{{ json_encode($activity->properties->get('old'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                </div>
                                                <div class="rounded-lg overflow-hidden border border-zinc-800 bg-zinc-950">
                                                    <div class="flex items-center gap-2 px-4 py-2.5 border-b border-zinc-800 bg-zinc-900">
                                                        <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                                                        <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                                                        <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                                                        <span class="text-xs font-semibold text-green-400 ml-2">Data Sesudah</span>
                                                    </div>
                                                    <pre class="p-4 text-sm font-mono text-green-300/90 overflow-x-auto whitespace-pre-wrap"><code>{{ json_encode($activity->properties->get('attributes'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                </div>
                                            </div>
                                        @else
                                            <div class="rounded-lg overflow-hidden border border-zinc-800 bg-zinc-950">
                                                <div class="flex items-center justify-between px-4 py-2.5 border-b border-zinc-800 bg-zinc-900">
                                                    <div class="flex items-center gap-2">
                                                        <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                                                        <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                                                        <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                                                        <span class="text-xs font-medium text-zinc-400 ml-2">Data</span>
                                                    </div>
                                                </div>
                                                <pre class="p-4 text-sm leading-relaxed font-mono"><code class="text-zinc-300">{{ json_encode($activity->properties->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                @endforeach
            </table>
        </div>

        @if($activities->hasPages())
            <div class="px-4 py-3 border-t border-border">
                {{ $activities->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
