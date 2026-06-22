<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class GaleriDonasi extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'judul',
        'sub_judul',
        'deskripsi',
        'gambar_path',
        'gradient_from',
        'gradient_to',
        'icon_name',
        'urutan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['judul', 'sub_judul', 'aktif', 'urutan'])
            ->logOnlyDirty()
            ->useLogName('galeri-donasi');
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function scopeTerurut($query)
    {
        return $query->orderBy('urutan')->orderBy('created_at', 'desc');
    }
}
