@extends('layouts.app')

@section('title', 'Sampah')

@section('content')
<div class="space-y-6">
    <h2 class="text-xl font-semibold text-foreground">Sampah</h2>

    <div class="bg-background rounded-lg border border-border shadow-sm">
        <div class="border-b border-border px-4 pt-3">
            <nav class="flex gap-1 overflow-x-auto" x-data="{ tab: '{{ $tab }}' }">
                @foreach(['wp' => 'Wajib Pajak', 'kendaraan' => 'Kendaraan', 'pajak' => 'Pajak', 'donasi' => 'Donasi', 'perusahaan' => 'Perusahaan', 'user' => 'User', 'role' => 'Role'] as $key => $label)
                    <a href="{{ route('trash.index', ['tab' => $key]) }}"
                       class="px-4 py-2.5 text-sm font-medium rounded-t-lg transition-colors {{ $tab === $key ? 'bg-background text-foreground border-b-2 border-primary' : 'text-muted-foreground hover:text-foreground' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground">Data</th>
                        <th class="h-10 px-4 text-left font-medium text-muted-foreground">Dihapus</th>
                        <th class="h-10 px-4 text-right font-medium text-muted-foreground">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr class="border-b border-border">
                            <td class="px-4 py-3">
                                @switch($tab)
                                    @case('wp')
                                        {{ $item->nama_lengkap }} - {{ $item->nik }}
                                        @break
                                    @case('kendaraan')
                                        {{ $item->nomor_polisi }} - {{ $item->merek }}
                                        @break
                                    @case('pajak')
                                        {{ $item->kendaraan?->nomor_polisi }} - {{ $item->tahun_pajak }}
                                        @break
                                    @case('donasi')
                                        {{ $item->perusahaan?->nama_perusahaan }} - Rp {{ number_format($item->nominal_donasi, 0, ',', '.') }}
                                        @break
                                    @case('perusahaan')
                                        {{ $item->nama_perusahaan }}
                                        @break
                                    @case('user')
                                        {{ $item->name }} ({{ $item->email }})
                                        @break
                                    @case('role')
                                        {{ $item->name }}
                                        @break
                                @endswitch
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">{{ $item->deleted_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('trash.restore') }}">
                                        @csrf
                                        <input type="hidden" name="model" value="{{ match($tab) { 'wp' => 'WajibPajak', 'kendaraan' => 'Kendaraan', 'pajak' => 'PajakKendaraan', 'donasi' => 'Donasi', 'perusahaan' => 'Perusahaan', 'user' => 'User', 'role' => 'Role', default => '' } }}">
                                        <input type="hidden" name="id" value="{{ $item->id }}">
                                        <button type="submit" class="px-3 py-1.5 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent transition-colors">Restore</button>
                                    </form>
                                    <form method="POST" action="{{ route('trash.force-delete') }}" x-data="{ confirming: false }">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="model" value="{{ match($tab) { 'wp' => 'WajibPajak', 'kendaraan' => 'Kendaraan', 'pajak' => 'PajakKendaraan', 'donasi' => 'Donasi', 'perusahaan' => 'Perusahaan', 'user' => 'User', 'role' => 'Role', default => '' } }}">
                                        <input type="hidden" name="id" value="{{ $item->id }}">
                                        <button type="button" @click="confirming = true" class="px-3 py-1.5 rounded-md bg-destructive text-destructive-foreground text-sm font-medium hover:bg-destructive/90 transition-colors">Hapus Permanen</button>
                                        <template x-if="confirming">
                                            <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="confirming = false">
                                                <div class="bg-background rounded-lg p-6 max-w-sm mx-4 shadow-lg">
                                                    <p class="text-foreground font-medium mb-2">Hapus Permanen?</p>
                                                    <p class="text-muted-foreground text-sm mb-4">Data tidak dapat dikembalikan setelah dihapus permanen.</p>
                                                    <div class="flex justify-end gap-2">
                                                        <button type="button" @click="confirming = false" class="px-4 py-2 rounded-md border border-input text-sm">Batal</button>
                                                        <button type="submit" class="px-4 py-2 rounded-md bg-destructive text-destructive-foreground text-sm font-medium">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data di sampah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($data, 'hasPages') && $data->hasPages())
            <div class="px-4 py-3 border-t border-border">
                {{ $data->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
