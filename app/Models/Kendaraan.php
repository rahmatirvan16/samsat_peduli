<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Kendaraan extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'wajib_pajak_id',
        'nomor_polisi',
        'jenis_kendaraan',
        'merek',
        'tipe',
        'tahun_pembuatan',
        'cc',
        'bahan_bakar',
        'foto_stnk_path',
    ];

    protected function casts(): array
    {
        return [
            'tahun_pembuatan' => 'integer',
            'cc' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nomor_polisi', 'merek', 'tipe', 'tahun_pembuatan'])
            ->logOnlyDirty()
            ->useLogName('kendaraan');
    }

    public function wajibPajak()
    {
        return $this->belongsTo(WajibPajak::class);
    }

    public function pajakKendaraans()
    {
        return $this->hasMany(PajakKendaraan::class);
    }
}
