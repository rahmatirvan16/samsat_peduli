@extends('layouts.app')

@section('title', 'Detail Role')

@section('content')
<div class="space-y-6 max-w-2xl">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('role.index') }}"
           class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-border hover:bg-accent transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h2 class="text-xl font-semibold text-foreground">Detail Role</h2>
            <p class="text-sm text-muted-foreground font-mono">{{ $role->name }}</p>
        </div>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('role.edit', $role) }}"
               class="h-9 px-4 inline-flex items-center gap-2 rounded-lg border border-border text-sm font-medium hover:bg-accent transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
        </div>
    </div>

    {{-- Info Role --}}
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Informasi Role</h3>
        </div>
        <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-xs text-muted-foreground mb-1">Nama Role</p>
                <p class="text-sm font-medium text-foreground font-mono">{{ $role->name }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Guard</p>
                <p class="text-sm text-foreground">{{ $role->guard_name }}</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Jumlah Permission</p>
                <p class="text-sm text-foreground">{{ $role->permissions->count() }} permission</p>
            </div>
            <div>
                <p class="text-xs text-muted-foreground mb-1">Dibuat</p>
                <p class="text-sm text-foreground">{{ $role->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Permissions --}}
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Daftar Permission</h3>
        </div>
        @if($role->permissions->isEmpty())
            <div class="px-6 py-10 text-center">
                <p class="text-sm text-muted-foreground">Belum ada permission yang ditetapkan untuk role ini.</p>
            </div>
        @else
            <div class="px-6 py-5">
                <div class="flex flex-wrap gap-2">
                    @foreach($role->permissions->sortBy('name') as $permission)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-muted text-muted-foreground border border-border font-mono">
                            {{ $permission->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
