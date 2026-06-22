<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pegawai::with(['unit', 'jabatan', 'user']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->input('unit_id'));
        }

        if ($request->filled('jabatan_id')) {
            $query->where('jabatan_id', $request->input('jabatan_id'));
        }

        $pegawais = $query->latest()->paginate(10)->withQueryString();

        return view('pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        $units = Unit::orderBy('nama_unit')->get();
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        $users = User::doesntHave('pegawai')->orderBy('name')->get();

        return view('pegawai.create', compact('units', 'jabatans', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'unit_id' => 'required|exists:units,id',
            'jabatan_id' => 'required|exists:jabatans,id',
            'nip' => 'required|string|max:50|unique:pegawais,nip',
            'nama_lengkap' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Pegawai::create($validated);

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function edit(Pegawai $pegawai)
    {
        $units = Unit::orderBy('nama_unit')->get();
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        $users = User::doesntHave('pegawai')
            ->orWhere('id', $pegawai->user_id)
            ->orderBy('name')
            ->get();

        return view('pegawai.edit', compact('pegawai', 'units', 'jabatans', 'users'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'unit_id' => 'required|exists:units,id',
            'jabatan_id' => 'required|exists:jabatans,id',
            'nip' => 'required|string|max:50|unique:pegawais,nip,' . $pegawai->id,
            'nama_lengkap' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $pegawai->update($validated);

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil dihapus.');
    }
}
