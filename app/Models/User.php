<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function wajibPajak()
    {
        return $this->hasOne(WajibPajak::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_has_roles');
    }

    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }

    public function hasPermission(string $permission): bool
    {
        return $this->roles()
            ->whereHas('permissions', fn($q) => $q->where('name', $permission))
            ->exists();
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin') || $this->isSuperAdmin();
    }

    public function isBpka(): bool
    {
        // Admin/BPKA sudah di-merge ke satu role 'admin'
        return $this->hasRole('admin') || $this->isSuperAdmin();
    }

    public function isCsr(): bool
    {
        return $this->hasRole('csr');
    }

    public function isWajibPajak(): bool
    {
        return $this->hasRole('wajib-pajak');
    }

    public function pegawai()
    {
        return $this->hasOne(Pegawai::class);
    }

    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function unreadNotifications()
    {
        return $this->notifikasis()->where('dibaca', false);
    }
}
