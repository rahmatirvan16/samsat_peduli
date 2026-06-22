<?php

namespace App\Http\Controllers;

use App\Models\GaleriDonasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriDonasiController extends Controller
{
    public function index(Request $request)
    {
        $query = GaleriDonasi::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($request->filled('aktif')) {
            $query->where('aktif', $request->input('aktif') === 'ya');
        }

        $galeris = $query->terurut()->paginate(10)->withQueryString();

        return view('galeri-donasi.index', compact('galeris'));
    }

    public function create()
    {
        $gradients = [
            'from-blue-500 to-blue-700' => 'Biru',
            'from-amber-400 to-amber-600' => 'Kuning/Amber',
            'from-blue-600 to-indigo-700' => 'Biru-Indigo',
            'from-emerald-500 to-teal-600' => 'Hijau',
            'from-violet-500 to-purple-700' => 'Ungu',
            'from-rose-500 to-pink-600' => 'Merah Muda',
            'from-cyan-500 to-blue-600' => 'Cyan',
            'from-orange-400 to-red-500' => 'Oranye',
        ];

        $icons = [
            'building' => 'Gedung Kantor',
            'heart' => 'Hati/Donasi',
            'money' => 'Uang/Pembayaran',
            'check-circle' => 'Checklist/Verifikasi',
            'users' => 'Orang/Sosialisasi',
            'calendar' => 'Kalender/Lunas',
            'truck' => 'Truck/Antar',
            'document' => 'Dokumen/Notice',
        ];

        return view('galeri-donasi.create', compact('gradients', 'icons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'sub_judul' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gradient_from' => 'required|string|max:50',
            'gradient_to' => 'required|string|max:50',
            'icon_name' => 'required|string|max:50',
            'urutan' => 'nullable|integer|min:0',
            'aktif' => 'boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar_path'] = $request->file('gambar')->store('galeri', 'public');
        }

        $validated['aktif'] = $request->boolean('aktif', true);
        $validated['urutan'] = $validated['urutan'] ?? 0;

        GaleriDonasi::create($validated);

        return redirect()->route('galeri-donasi.index')
            ->with('success', 'Galeri donasi berhasil ditambahkan.');
    }

    public function edit(GaleriDonasi $galeriDonasi)
    {
        $gradients = [
            'from-blue-500 to-blue-700' => 'Biru',
            'from-amber-400 to-amber-600' => 'Kuning/Amber',
            'from-blue-600 to-indigo-700' => 'Biru-Indigo',
            'from-emerald-500 to-teal-600' => 'Hijau',
            'from-violet-500 to-purple-700' => 'Ungu',
            'from-rose-500 to-pink-600' => 'Merah Muda',
            'from-cyan-500 to-blue-600' => 'Cyan',
            'from-orange-400 to-red-500' => 'Oranye',
        ];

        $icons = [
            'building' => 'Gedung Kantor',
            'heart' => 'Hati/Donasi',
            'money' => 'Uang/Pembayaran',
            'check-circle' => 'Checklist/Verifikasi',
            'users' => 'Orang/Sosialisasi',
            'calendar' => 'Kalender/Lunas',
            'truck' => 'Truck/Antar',
            'document' => 'Dokumen/Notice',
        ];

        return view('galeri-donasi.edit', compact('galeriDonasi', 'gradients', 'icons'));
    }

    public function update(Request $request, GaleriDonasi $galeriDonasi)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'sub_judul' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gradient_from' => 'required|string|max:50',
            'gradient_to' => 'required|string|max:50',
            'icon_name' => 'required|string|max:50',
            'urutan' => 'nullable|integer|min:0',
            'aktif' => 'boolean',
        ]);

        if ($request->hasFile('gambar')) {
            if ($galeriDonasi->gambar_path) {
                Storage::disk('public')->delete($galeriDonasi->gambar_path);
            }
            $validated['gambar_path'] = $request->file('gambar')->store('galeri', 'public');
        }

        $validated['aktif'] = $request->boolean('aktif', true);
        $validated['urutan'] = $validated['urutan'] ?? 0;

        $galeriDonasi->update($validated);

        return redirect()->route('galeri-donasi.index')
            ->with('success', 'Galeri donasi berhasil diperbarui.');
    }

    public function destroy(GaleriDonasi $galeriDonasi)
    {
        if ($galeriDonasi->gambar_path) {
            Storage::disk('public')->delete($galeriDonasi->gambar_path);
        }

        $galeriDonasi->delete();

        return redirect()->route('galeri-donasi.index')
            ->with('success', 'Galeri donasi berhasil dihapus.');
    }
}
