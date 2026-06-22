<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class JemputAntar extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'wajib_pajak_id',
        'pajak_kendaraan_id',
        'tipe',
        'alamat',
        'latitude',
        'longitude',
        'tanggal_request',
        'tanggal_jadwal',
        'status',
        'petugas_id',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_request' => 'date',
            'tanggal_jadwal' => 'date',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['tipe', 'alamat', 'status', 'petugas_id', 'tanggal_jadwal'])
            ->logOnlyDirty()
            ->useLogName('jemput-antar');
    }

    public function wajibPajak()
    {
        return $this->belongsTo(WajibPajak::class);
    }

    public function pajakKendaraan()
    {
        return $this->belongsTo(PajakKendaraan::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
