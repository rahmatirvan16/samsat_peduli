<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PajakKendaraan extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'wajib_pajak_id',
        'kendaraan_id',
        'tahun_pajak',
        'pkb_pokok',
        'pkb_sanksi',
        'opsen_pkb_pokok',
        'opsen_pkb_sanksi',
        'swdkllj_pokok',
        'swdkllj_sanksi',
        'nominal_pokok',
        'nominal_sanksi',
        'nominal_total',
        'status',
        'metode_pembayaran',
        'jenis_pembayaran',
        'bukti_pembayaran_path',
        'catatan_pembayaran',
        'tanggal_pembayaran',
        'keterangan',
        'latitude',
        'longitude',
        'alamat_lokasi',
        'masa_berlaku_pembayaran',
        'riwayat_nominal',
        'notice_path',
        'processed_by',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'pkb_pokok' => 'decimal:2',
            'pkb_sanksi' => 'decimal:2',
            'opsen_pkb_pokok' => 'decimal:2',
            'opsen_pkb_sanksi' => 'decimal:2',
            'swdkllj_pokok' => 'decimal:2',
            'swdkllj_sanksi' => 'decimal:2',
            'nominal_pokok' => 'decimal:2',
            'nominal_sanksi' => 'decimal:2',
            'nominal_total' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'masa_berlaku_pembayaran' => 'date',
            'riwayat_nominal' => 'array',
            'processed_at' => 'datetime',
            'tanggal_pembayaran' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['tahun_pajak', 'nominal_pokok', 'nominal_sanksi', 'nominal_total', 'status', 'processed_by'])
            ->logOnlyDirty()
            ->useLogName('pajak');
    }

    public function wajibPajak()
    {
        return $this->belongsTo(WajibPajak::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function donasis()
    {
        return $this->hasMany(Donasi::class);
    }

    public function jemputAntars()
    {
        return $this->hasMany(JemputAntar::class);
    }

    public function scopeMenungguDonasi($query)
    {
        return $query->where('status', 'menunggu_donasi');
    }

    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }

    public function scopeMenungguKonfirmasi($query)
    {
        return $query->where('status', 'menunggu_konfirmasi');
    }

    public function isExpired(): bool
    {
        return $this->masa_berlaku_pembayaran !== null
            && now()->startOfDay()->isAfter($this->masa_berlaku_pembayaran);
    }

    public function sisaHari(): ?int
    {
        if (! $this->masa_berlaku_pembayaran) {
            return null;
        }
        return (int) now()->startOfDay()->diffInDays($this->masa_berlaku_pembayaran, false);
    }

    public function canUploadBuktiBayar(): bool
    {
        if ($this->status === 'menunggu_donasi' && ! $this->bukti_pembayaran_path && ! $this->jenis_pembayaran) {
            return true;
        }
        // Izinkan ganti bukti selama admin belum memproses (processed_by kosong)
        if ($this->status === 'menunggu_konfirmasi' && ! $this->processed_by) {
            return true;
        }
        return false;
    }
}
