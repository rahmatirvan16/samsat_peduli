<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class WajibPajak extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'user_id',
        'nik',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_disabilitas',
        'alamat',
        'telepon',
        'foto_ktp_path',
        'status_verifikasi',
        'bpka_id',
        'verified_at',
        'catatan_verifikasi',
        'latitude',
        'longitude',
        'alamat_lokasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'verified_at' => 'datetime',
            'telepon' => 'encrypted',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    // NIK tidak dienkripsi karena ada unique constraint

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nik', 'nama_lengkap', 'jenis_disabilitas', 'alamat', 'status_verifikasi'])
            ->logOnlyDirty()
            ->useLogName('wajib-pajak');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bpka()
    {
        return $this->belongsTo(User::class, 'bpka_id');
    }

    public function kendaraans()
    {
        return $this->hasMany(Kendaraan::class);
    }

    public function pajakKendaraans()
    {
        return $this->hasMany(PajakKendaraan::class);
    }

    public function donasis()
    {
        return $this->hasMany(Donasi::class);
    }

    public function jemputAntars()
    {
        return $this->hasMany(JemputAntar::class);
    }

    public function getStatusVerifikasiLabelAttribute(): string
    {
        return match ($this->status_verifikasi) {
            'pending' => 'Menunggu Verifikasi',
            'belum_tersirehsos' => 'Belum Terdaftar SIREHSOS',
            'terdaftar_sirehsos' => 'Terdaftar SIREHSOS',
            'ditolak' => 'Ditolak',
            'pengajuan_ulang' => 'Pengajuan Verifikasi Kembali',
            default => '-',
        };
    }
}
