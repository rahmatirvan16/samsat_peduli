<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kendaraan;
use App\Models\Perusahaan;
use App\Models\PajakKendaraan;
use App\Models\Role;
use App\Models\User;
use App\Models\WajibPajak;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'wp');

        $data = match ($tab) {
            'wp' => WajibPajak::onlyTrashed()->with('user')->latest('deleted_at')->paginate(15),
            'kendaraan' => Kendaraan::onlyTrashed()->with('wajibPajak')->latest('deleted_at')->paginate(15),
            'pajak' => PajakKendaraan::onlyTrashed()->with(['wajibPajak', 'kendaraan'])->latest('deleted_at')->paginate(15),
            'donasi' => Donasi::onlyTrashed()->with(['wajibPajak', 'perusahaan'])->latest('deleted_at')->paginate(15),
            'perusahaan' => Perusahaan::onlyTrashed()->latest('deleted_at')->paginate(15),
            'user' => User::onlyTrashed()->with('roles')->latest('deleted_at')->paginate(15),
            'role' => Role::onlyTrashed()->latest('deleted_at')->paginate(15),
            default => collect(),
        };

        return view('trash.index', compact('tab', 'data'));
    }

    public function restore(Request $request)
    {
        $request->validate([
            'model' => 'required|in:WajibPajak,Kendaraan,PajakKendaraan,Donasi,Perusahaan,User,Role',
            'id' => 'required|integer',
        ]);

        $modelClass = 'App\\Models\\' . $request->model;
        $item = $modelClass::onlyTrashed()->findOrFail($request->id);
        $item->restore();

        return redirect()->back()->with('success', 'Data berhasil direstore.');
    }

    public function forceDelete(Request $request)
    {
        $request->validate([
            'model' => 'required|in:WajibPajak,Kendaraan,PajakKendaraan,Donasi,Perusahaan,User,Role',
            'id' => 'required|integer',
        ]);

        $modelClass = 'App\\Models\\' . $request->model;

        // Data protection check
        if ($request->model === 'Perusahaan') {
            $item = $modelClass::onlyTrashed()->withCount(['users', 'donasis'])->findOrFail($request->id);
            if ($item->users_count > 0 || $item->donasis_count > 0) {
                return redirect()->back()->with('error', 'Perusahaan tidak dapat dihapus permanen karena masih memiliki data terkait.');
            }
        }

        $item = $modelClass::onlyTrashed()->findOrFail($request->id);
        $item->forceDelete();

        return redirect()->back()->with('success', 'Data berhasil dihapus permanen.');
    }
}
