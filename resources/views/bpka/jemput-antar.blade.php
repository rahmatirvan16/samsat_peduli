@extends('layouts.app')

@section('title', 'Jemput / Antar')

@section('content')
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-foreground">Jemput / Antar</h2>
            <p class="text-sm text-muted-foreground mt-1">Kelola permintaan jemput dan antar dokumen</p>
        </div>

        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">No</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Wajib Pajak</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tipe</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Alamat</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Tanggal Jadwal</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Status</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jemputAntars as $index => $ja)
                            <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3">{{ $jemputAntars->firstItem() + $index }}</td>
                                <td class="px-4 py-3 font-medium">{{ $ja->wajibPajak->nama_lengkap ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $ja->tipe === 'jemput' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                        {{ ucfirst($ja->tipe) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 max-w-xs truncate">{{ $ja->alamat }}</td>
                                <td class="px-4 py-3">{{ $ja->tanggal_jadwal ? $ja->tanggal_jadwal->format('d M Y') : '-' }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $jaStatusConfig = [
                                            'pending'          => ['label' => 'Menunggu',        'class' => 'bg-yellow-100 text-yellow-800'],
                                            'dijadwalkan'      => ['label' => 'Dijadwalkan',      'class' => 'bg-blue-100 text-blue-800'],
                                            'dalam_perjalanan' => ['label' => 'Dalam Perjalanan', 'class' => 'bg-indigo-100 text-indigo-800'],
                                            'selesai'          => ['label' => 'Selesai',          'class' => 'bg-green-100 text-green-800'],
                                            'dibatalkan'       => ['label' => 'Dibatalkan',       'class' => 'bg-red-100 text-red-800'],
                                        ];
                                        $jaConfig = $jaStatusConfig[$ja->status] ?? ['label' => $ja->status, 'class' => 'bg-gray-100 text-gray-800'];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $jaConfig['class'] }}">
                                        {{ $jaConfig['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('bpka.jemput-antar.update', $ja) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')

                                        <select name="status" class="h-8 rounded-md border border-input bg-background px-2 text-xs focus:outline-none focus:ring-1 focus:ring-ring">
                                            <option value="pending"          {{ $ja->status === 'pending'          ? 'selected' : '' }}>Menunggu</option>
                                            <option value="dijadwalkan"      {{ $ja->status === 'dijadwalkan'      ? 'selected' : '' }}>Dijadwalkan</option>
                                            <option value="dalam_perjalanan" {{ $ja->status === 'dalam_perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                                            <option value="selesai"          {{ $ja->status === 'selesai'          ? 'selected' : '' }}>Selesai</option>
                                            <option value="dibatalkan"       {{ $ja->status === 'dibatalkan'       ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>

                                        <button type="submit" class="h-8 px-3 rounded-md bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 transition-colors">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data jemput/antar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($jemputAntars->hasPages())
                <div class="px-4 py-3 border-t border-border">
                    {{ $jemputAntars->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
