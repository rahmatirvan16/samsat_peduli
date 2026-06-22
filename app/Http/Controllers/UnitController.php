<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_unit', 'like', "%{$search}%")
                    ->orWhere('kode_unit', 'like', "%{$search}%");
            });
        }

        $units = $query->latest()->paginate(10)->withQueryString();

        return view('unit.index', compact('units'));
    }

    public function create()
    {
        return view('unit.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_unit' => 'required|string|max:255',
            'kode_unit' => 'required|string|max:50|unique:units,kode_unit',
            'deskripsi' => 'nullable|string',
        ]);

        Unit::create($validated);

        return redirect()->route('unit.index')
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        return view('unit.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'nama_unit' => 'required|string|max:255',
            'kode_unit' => 'required|string|max:50|unique:units,kode_unit,' . $unit->id,
            'deskripsi' => 'nullable|string',
        ]);

        $unit->update($validated);

        return redirect()->route('unit.index')
            ->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->pegawais()->exists()) {
            return back()->with('error', 'Unit tidak dapat dihapus karena masih digunakan oleh pegawai.');
        }

        $unit->delete();

        return redirect()->route('unit.index')
            ->with('success', 'Unit berhasil dihapus.');
    }
}
