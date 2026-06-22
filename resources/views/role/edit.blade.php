@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center gap-4">
            <a href="{{ route('role.index') }}" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-2 text-sm hover:bg-accent transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="text-lg font-semibold text-foreground">Edit Role</h2>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('role.update', $role) }}" id="roleForm">
            @csrf
            @method('PUT')

            {{-- Card: Nama Role --}}
            <div class="rounded-lg border border-border bg-background shadow-sm p-6 mb-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-foreground mb-1.5">Nama Role</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}"
                        class="w-full max-w-sm rounded-lg border border-input bg-background px-3 py-2 text-sm h-9 shadow-sm focus:outline-none focus:ring-2 focus:ring-ring @error('name') border-red-300 @enderror"
                        placeholder="contoh: admin, operator">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Card: Permissions --}}
            <div class="rounded-lg border border-border bg-background shadow-sm">
                <div class="px-6 py-4 border-b border-border">
                    <h3 class="text-sm font-semibold text-foreground">Permissions</h3>
                    <p class="text-xs text-muted-foreground mt-1">Pilih aksi yang diizinkan per modul.</p>
                </div>

                <div class="p-4">
                    <x-role._permissions-table :groups="$groups" :checked-ids="$rolePermissionIds" />
                </div>

                @error('permissions')
                    <div class="px-6 pb-4">
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    </div>
                @enderror

                {{-- Sticky Actions --}}
                <div class="sticky bottom-0 px-6 py-4 border-t border-border bg-muted/30 backdrop-blur-sm flex justify-end gap-3">
                    <a href="{{ route('role.index') }}" class="rounded-lg border border-border bg-background px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors inline-flex items-center shadow-sm">Batal</a>
                    <button type="submit" class="rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium h-9 hover:bg-primary/90 transition-colors shadow-sm">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
@endsection
