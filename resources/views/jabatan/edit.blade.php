@extends('layouts.app')

@section('title', 'Edit Jabatan')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center gap-4">
            <a href="{{ route('jabatan.index') }}" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-2 text-sm hover:bg-accent transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="text-lg font-semibold text-foreground">Edit Jabatan</h2>
        </div>

        {{-- Form --}}
        <div class="rounded-lg border border-border bg-background shadow-sm p-6">
            <form method="POST" action="{{ route('jabatan.update', $jabatan) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Kode Jabatan --}}
                    <div>
                        <label for="kode_jabatan" class="block text-sm font-medium text-foreground mb-1.5">Kode Jabatan</label>
                        <input type="text" id="kode_jabatan" name="kode_jabatan" value="{{ old('kode_jabatan', $jabatan->kode_jabatan) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('kode_jabatan') border-red-300 @enderror">
                        @error('kode_jabatan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Jabatan --}}
                    <div>
                        <label for="nama_jabatan" class="block text-sm font-medium text-foreground mb-1.5">Nama Jabatan</label>
                        <input type="text" id="nama_jabatan" name="nama_jabatan" value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('nama_jabatan') border-red-300 @enderror">
                        @error('nama_jabatan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-foreground mb-1.5">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ring @error('deskripsi') border-red-300 @enderror">{{ old('deskripsi', $jabatan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-border">
                    <a href="{{ route('jabatan.index') }}" class="rounded-lg border border-border px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors inline-flex items-center">Batal</a>
                    <button type="submit" class="rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium h-9 hover:bg-primary/90 transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
