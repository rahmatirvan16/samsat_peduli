@extends('layouts.app')

@section('title', 'Jemput/Antar')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-foreground">Jemput/Antar Notice</h1>
    <p class="text-sm text-muted-foreground mt-1">Ajukan layanan jemput notice lama atau antar notice baru</p>
</div>

{{-- Form --}}
@if($pajaks->count() > 0)
<div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-border">
        <h2 class="text-lg font-semibold">Form Pengajuan</h2>
    </div>
    <form action="{{ route('wp.jemput-antar.store') }}" method="POST" class="p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="pajak_kendaraan_id" class="block text-sm font-medium text-foreground mb-1">Pajak Kendaraan <span class="text-red-500">*</span></label>
                <select name="pajak_kendaraan_id" id="pajak_kendaraan_id"
                        class="w-full h-9 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                    <option value="">-- Pilih Pajak --</option>
                    @foreach($pajaks as $pajak)
                        <option value="{{ $pajak->id }}" {{ old('pajak_kendaraan_id') == $pajak->id ? 'selected' : '' }}>
                            {{ $pajak->kendaraan?->nomor_polisi }} - {{ $pajak->kendaraan?->merek }} {{ $pajak->kendaraan?->tipe }} ({{ $pajak->tahun_pajak }})
                        </option>
                    @endforeach
                </select>
                @error('pajak_kendaraan_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tipe" class="block text-sm font-medium text-foreground mb-1">Tipe Layanan <span class="text-red-500">*</span></label>
                <select name="tipe" id="tipe"
                        class="w-full h-9 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="jemput_notice_lama" {{ old('tipe') === 'jemput_notice_lama' ? 'selected' : '' }}>Jemput Notice Lama</option>
                    <option value="antar_notice_baru" {{ old('tipe') === 'antar_notice_baru' ? 'selected' : '' }}>Antar Notice Baru</option>
                </select>
                @error('tipe') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="alamat" class="block text-sm font-medium text-foreground mb-1">Alamat Penjemputan/Pengantaran <span class="text-red-500">*</span></label>
                <textarea name="alamat" id="alamat" rows="2"
                          class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tanggal_request" class="block text-sm font-medium text-foreground mb-1">Tanggal Request <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_request" id="tanggal_request" value="{{ old('tanggal_request') }}" min="{{ now()->format('Y-m-d') }}"
                       class="w-full h-9 rounded-lg border border-border bg-background px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50">
                @error('tanggal_request') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end mt-4">
            <button type="submit"
                    class="inline-flex items-center px-6 py-2.5 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
                Kirim Permintaan
            </button>
        </div>
    </form>
</div>
@else
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 text-sm text-yellow-700">
        Anda belum memiliki pajak berstatus lunas. Ajukan jemput/antar hanya tersedia untuk pajak yang sudah lunas.
    </div>
@endif

{{-- List --}}
@if($jemputAntars->count() > 0)
<div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-border">
        <h2 class="text-lg font-semibold">Riwayat Jemput/Antar</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-muted/50">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tipe</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Kendaraan</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Alamat</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tanggal Request</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Jadwal</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Petugas</th>
                    <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($jemputAntars as $ja)
                <tr class="hover:bg-muted/30">
                    <td class="px-4 py-3">{{ $ja->tipe === 'jemput_notice_lama' ? 'Jemput Notice Lama' : 'Antar Notice Baru' }}</td>
                    <td class="px-4 py-3">{{ $ja->pajakKendaraan?->kendaraan?->nomor_polisi ?? '-' }}</td>
                    <td class="px-4 py-3 max-w-xs truncate">{{ Str::limit($ja->alamat, 50) }}</td>
                    <td class="px-4 py-3">{{ $ja->tanggal_request?->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $ja->tanggal_jadwal?->format('d M Y') ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $ja->petugas?->name ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @switch($ja->status)
                            @case('pending')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Pending</span>
                                @break
                            @case('dijadwalkan')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Dijadwalkan</span>
                                @break
                            @case('dalam_perjalanan')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">Dalam Perjalanan</span>
                                @break
                            @case('selesai')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Selesai</span>
                                @break
                            @case('dibatalkan')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Dibatalkan</span>
                                @break
                            @default
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">{{ ucfirst($ja->status) }}</span>
                        @endswitch
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-4 py-3 border-t border-border">
        {{ $jemputAntars->links() }}
    </div>
</div>
@endif
@endsection
