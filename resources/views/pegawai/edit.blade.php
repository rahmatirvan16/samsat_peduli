@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center gap-4">
            <a href="{{ route('pegawai.index') }}" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-2 text-sm hover:bg-accent transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="text-lg font-semibold text-foreground">Edit Pegawai</h2>
        </div>

        {{-- Form --}}
        <div class="rounded-lg border border-border bg-background shadow-sm p-6">
            <form method="POST" action="{{ route('pegawai.update', $pegawai) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- NIP --}}
                    <div>
                        <label for="nip" class="block text-sm font-medium text-foreground mb-1.5">NIP</label>
                        <input type="text" id="nip" name="nip" value="{{ old('nip', $pegawai->nip) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('nip') border-red-300 @enderror">
                        @error('nip')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-foreground mb-1.5">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $pegawai->nama_lengkap) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('nama_lengkap') border-red-300 @enderror">
                        @error('nama_lengkap')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Unit --}}
                    <div>
                        <label for="unit_id" class="block text-sm font-medium text-foreground mb-1.5">Unit</label>
                        <select id="unit_id" name="unit_id" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('unit_id') border-red-300 @enderror">
                            <option value="">Pilih Unit</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id', $pegawai->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                        @error('unit_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jabatan --}}
                    <div>
                        <label for="jabatan_id" class="block text-sm font-medium text-foreground mb-1.5">Jabatan</label>
                        <select id="jabatan_id" name="jabatan_id" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('jabatan_id') border-red-300 @enderror">
                            <option value="">Pilih Jabatan</option>
                            @foreach($jabatans as $jabatan)
                                <option value="{{ $jabatan->id }}" {{ old('jabatan_id', $pegawai->jabatan_id) == $jabatan->id ? 'selected' : '' }}>{{ $jabatan->nama_jabatan }}</option>
                            @endforeach
                        </select>
                        @error('jabatan_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-foreground mb-1.5">Telepon</label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $pegawai->telepon) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('telepon') border-red-300 @enderror">
                        @error('telepon')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Akun User (opsional) --}}
                    <div>
                        <label for="user_id" class="block text-sm font-medium text-foreground mb-1.5">Akun User <span class="text-muted-foreground font-normal">(opsional)</span></label>
                        <select id="user_id" name="user_id" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('user_id') border-red-300 @enderror">
                            <option value="">Tidak terhubung</option>
                            @foreach($users as $userItem)
                                <option value="{{ $userItem->id }}" {{ old('user_id', $pegawai->user_id) == $userItem->id ? 'selected' : '' }}>{{ $userItem->name }} ({{ $userItem->email }})</option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="alamat" class="block text-sm font-medium text-foreground mb-1.5">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ring @error('alamat') border-red-300 @enderror">{{ old('alamat', $pegawai->alamat) }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-border">
                    <a href="{{ route('pegawai.index') }}" class="rounded-lg border border-border px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors inline-flex items-center">Batal</a>
                    <button type="submit" class="rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium h-9 hover:bg-primary/90 transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
