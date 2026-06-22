<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jabatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_jabatan',
        'kode_jabatan',
        'deskripsi',
    ];

    public function pegawais()
    {
        return $this->hasMany(Pegawai::class);
    }
}
