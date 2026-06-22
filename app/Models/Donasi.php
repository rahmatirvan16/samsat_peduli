<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Donasi extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'pajak_kendaraan_id',
        'wajib_pajak_id',
        'csr_user_id',
        'perusahaan_id',
        'nominal_pajak',
        'nominal_donasi',
        'persentase',
        'bukti_transfer_path',
        'status',
        'confirmed_by',
        'confirmed_at',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nominal_pajak' => 'decimal:2',
            'nominal_donasi' => 'decimal:2',
            'persentase' => 'decimal:2',
            'confirmed_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nominal_pajak', 'nominal_donasi', 'persentase', 'status', 'confirmed_by', 'catatan'])
            ->logOnlyDirty()
            ->useLogName('donasi');
    }

    public function pajakKendaraan()
    {
        return $this->belongsTo(PajakKendaraan::class);
    }

    public function wajibPajak()
    {
        return $this->belongsTo(WajibPajak::class);
    }

    public function csrUser()
    {
        return $this->belongsTo(User::class, 'csr_user_id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
