@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center gap-4">
            <a href="{{ route('user.index') }}" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-2 text-sm hover:bg-accent transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="text-lg font-semibold text-foreground">Edit User</h2>
        </div>

        {{-- Form --}}
        <div class="rounded-lg border border-border bg-background shadow-sm p-6">
            <form method="POST" action="{{ route('user.update', $user) }}" class="space-y-4" x-data="{ selectedRole: '{{ old("role", $userRole) }}' }">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-foreground mb-1.5">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('name') border-red-300 @enderror">
                        @error('name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-foreground mb-1.5">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('email') border-red-300 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="block text-sm font-medium text-foreground mb-1.5">Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('phone') border-red-300 @enderror">
                        @error('phone')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password (optional for edit) --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-foreground mb-1.5">Password <span class="text-muted-foreground font-normal">(Kosongkan jika tidak diubah)</span></label>
                        <input type="password" id="password" name="password" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('password') border-red-300 @enderror" placeholder="Password baru (opsional)">
                        @error('password')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Confirmation --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-foreground mb-1.5">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring" placeholder="Konfirmasi password baru">
                    </div>

                    {{-- Role --}}
                    <div>
                        <label for="role" class="block text-sm font-medium text-foreground mb-1.5">Role</label>
                        <select id="role" name="role" x-model="selectedRole" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('role') border-red-300 @enderror">
                            <option value="">Pilih Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ old('role', $userRole) === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('role')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Perusahaan (shown for CSR role) --}}
                    <div x-show="selectedRole === 'csr'" x-transition>
                        <label for="perusahaan_id" class="block text-sm font-medium text-foreground mb-1.5">Perusahaan</label>
                        <select id="perusahaan_id" name="perusahaan_id" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('perusahaan_id') border-red-300 @enderror">
                            <option value="">Pilih Perusahaan</option>
                            @foreach($perusahaans as $perusahaan)
                                <option value="{{ $perusahaan->id }}" {{ old('perusahaan_id', $user->perusahaan_id) == $perusahaan->id ? 'selected' : '' }}>{{ $perusahaan->nama_perusahaan }}</option>
                            @endforeach
                        </select>
                        @error('perusahaan_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-border">
                    <a href="{{ route('user.index') }}" class="rounded-lg border border-border px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors inline-flex items-center">Batal</a>
                    <button type="submit" class="rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium h-9 hover:bg-primary/90 transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
