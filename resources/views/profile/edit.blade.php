@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-2xl space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-foreground">Profil Saya</h2>
        <p class="text-sm text-muted-foreground mt-1">Kelola nama dan password akun Anda</p>
    </div>

    {{-- Flash success --}}
    @if(session('status') === 'profile-updated')
        <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
            Nama berhasil diperbarui.
        </div>
    @endif
    @if(session('status') === 'password-updated')
        <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
            Password berhasil diperbarui.
        </div>
    @endif

    {{-- ===================== UBAH NAMA ===================== --}}
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Ubah Nama</h3>
            <p class="text-xs text-muted-foreground mt-0.5">Nama yang ditampilkan di seluruh aplikasi</p>
        </div>
        <form method="POST" action="{{ route('profile.update') }}" class="px-6 py-5 space-y-4">
            @csrf
            @method('PATCH')

            {{-- Nama --}}
            <div>
                <label for="name" class="block text-sm font-medium text-foreground mb-1.5">Nama</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $user->name) }}"
                       class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring @error('name') border-red-400 @enderror"
                       required autocomplete="name">
                @error('name')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors">
                    Simpan Nama
                </button>
            </div>
        </form>
    </div>

    {{-- ===================== UBAH PASSWORD ===================== --}}
    <div class="rounded-lg border border-border bg-background shadow-sm">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-foreground">Ubah Password</h3>
            <p class="text-xs text-muted-foreground mt-0.5">Gunakan password yang panjang dan unik untuk keamanan akun</p>
        </div>
        <form method="POST" action="{{ route('password.update') }}" class="px-6 py-5 space-y-4">
            @csrf
            @method('PUT')

            {{-- Password Lama --}}
            <div>
                <label for="current_password" class="block text-sm font-medium text-foreground mb-1.5">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password"
                       class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring @if($errors->updatePassword->has('current_password')) border-red-400 @endif"
                       autocomplete="current-password">
                @if($errors->updatePassword->has('current_password'))
                    <p class="mt-1 text-xs text-red-500">{{ $errors->updatePassword->first('current_password') }}</p>
                @endif
            </div>

            {{-- Password Baru --}}
            <div>
                <label for="password" class="block text-sm font-medium text-foreground mb-1.5">Password Baru</label>
                <input type="password" id="password" name="password"
                       class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring @if($errors->updatePassword->has('password')) border-red-400 @endif"
                       autocomplete="new-password">
                @if($errors->updatePassword->has('password'))
                    <p class="mt-1 text-xs text-red-500">{{ $errors->updatePassword->first('password') }}</p>
                @endif
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-foreground mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm focus:outline-none focus:ring-1 focus:ring-ring @if($errors->updatePassword->has('password_confirmation')) border-red-400 @endif"
                       autocomplete="new-password">
                @if($errors->updatePassword->has('password_confirmation'))
                    <p class="mt-1 text-xs text-red-500">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                @endif
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
