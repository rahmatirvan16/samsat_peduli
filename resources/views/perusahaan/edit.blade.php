@extends('layouts.app')

@section('title', 'Edit Perusahaan')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center gap-4">
            <a href="{{ route('perusahaan.index') }}" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-2 text-sm hover:bg-accent transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="text-lg font-semibold text-foreground">Edit Perusahaan</h2>
        </div>

        {{-- Form --}}
        <div class="rounded-lg border border-border bg-background shadow-sm p-6">
            <form method="POST" action="{{ route('perusahaan.update', $perusahaan) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Nama Perusahaan --}}
                    <div>
                        <label for="nama_perusahaan" class="block text-sm font-medium text-foreground mb-1.5">Nama Perusahaan</label>
                        <input type="text" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('nama_perusahaan') border-red-300 @enderror">
                        @error('nama_perusahaan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-foreground mb-1.5">Telepon</label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $perusahaan->telepon) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('telepon') border-red-300 @enderror">
                        @error('telepon')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-foreground mb-1.5">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $perusahaan->email) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('email') border-red-300 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Penanggung Jawab --}}
                    <div>
                        <label for="penanggung_jawab" class="block text-sm font-medium text-foreground mb-1.5">Penanggung Jawab</label>
                        <input type="text" id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab', $perusahaan->penanggung_jawab) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('penanggung_jawab') border-red-300 @enderror">
                        @error('penanggung_jawab')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="block text-sm font-medium text-foreground mb-1.5">Status</label>
                        <select id="status" name="status" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('status') border-red-300 @enderror">
                            <option value="aktif" {{ old('status', $perusahaan->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $perusahaan->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="alamat" class="block text-sm font-medium text-foreground mb-1.5">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ring @error('alamat') border-red-300 @enderror">{{ old('alamat', $perusahaan->alamat) }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-border">
                    <a href="{{ route('perusahaan.index') }}" class="rounded-lg border border-border px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors inline-flex items-center">Batal</a>
                    <button type="submit" class="rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium h-9 hover:bg-primary/90 transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
