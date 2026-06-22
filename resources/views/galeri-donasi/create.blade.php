@extends('layouts.app')

@section('title', 'Tambah Galeri Donasi')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('galeri-donasi.index') }}" class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-2 text-sm hover:bg-accent transition-colors h-9">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="text-lg font-semibold text-foreground">Tambah Galeri Donasi</h2>
        </div>

        <div class="rounded-lg border border-border bg-background shadow-sm p-6">
            <form method="POST" action="{{ route('galeri-donasi.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="judul" class="block text-sm font-medium text-foreground mb-1.5">Judul</label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring @error('judul') border-red-300 @enderror" placeholder="Contoh: PT. Aceh Mulia Sejahtera">
                        @error('judul')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="sub_judul" class="block text-sm font-medium text-foreground mb-1.5">Sub Judul</label>
                        <input type="text" id="sub_judul" name="sub_judul" value="{{ old('sub_judul') }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring" placeholder="Contoh: Donasi CSR Q1 2026">
                        @error('sub_judul')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="gradient" class="block text-sm font-medium text-foreground mb-1.5">Warna Gradient</label>
                        <select id="gradient" name="gradient_from" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring">
                            @foreach($gradients as $class => $label)
                                @php $parts = explode(' to-', $class); @endphp
                                <option value="{{ $parts[0] }}" data-to="{{ $parts[1] ?? 'blue-700' }}" {{ old('gradient_from') === $parts[0] ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" id="gradient_to" name="gradient_to" value="to-blue-700">
                    </div>

                    <div>
                        <label for="icon_name" class="block text-sm font-medium text-foreground mb-1.5">Ikon</label>
                        <select id="icon_name" name="icon_name" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring">
                            @foreach($icons as $value => $label)
                                <option value="{{ $value }}" {{ old('icon_name') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="urutan" class="block text-sm font-medium text-foreground mb-1.5">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" value="{{ old('urutan', 0) }}" min="0" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring">
                        @error('urutan')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="gambar" class="block text-sm font-medium text-foreground mb-1.5">Gambar (opsional)</label>
                        <input type="file" id="gambar" name="gambar" accept="image/*" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm h-9 focus:outline-none focus:ring-2 focus:ring-ring">
                        <p class="mt-1 text-xs text-muted-foreground">Maks 2MB, format JPG/PNG/WebP</p>
                        @error('gambar')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-foreground mb-1.5">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ring @error('deskripsi') border-red-300 @enderror" placeholder="Deskripsi galeri donasi...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="aktif" name="aktif" value="1" {{ old('aktif', true) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <label for="aktif" class="text-sm text-foreground">Tampilkan di landing page</label>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-border">
                    <a href="{{ route('galeri-donasi.index') }}" class="rounded-lg border border-border px-4 py-2 text-sm font-medium h-9 hover:bg-accent transition-colors inline-flex items-center">Batal</a>
                    <button type="submit" class="rounded-lg bg-primary text-primary-foreground px-4 py-2 text-sm font-medium h-9 hover:bg-primary/90 transition-colors">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('gradient').addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            document.getElementById('gradient_to').value = 'to-' + opt.dataset.to;
        });
        document.getElementById('gradient').dispatchEvent(new Event('change'));
    </script>
    @endpush
@endsection
