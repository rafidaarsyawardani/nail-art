<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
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

    public function userRole()
    {
        return $this->hasOne(UserRole::class);
    }

    // Relasi T5: konsultasi yang dibuat user
    public function konsultasis()
    {
        return $this->hasMany(Konsultasi::class, 'user_id');
    }

    // Relasi T5: konsultasi yang ditangani
    public function konsultasiDitangani()
    {
        return $this->hasMany(Konsultasi::class, 'admin_id');
    }

    // Riwayat pembayaran customer
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'user_id');
    }

    // Riwayat pembayaran yang diverifikasi admin
    public function pembayaranDiverifikasi()
    {
        return $this->hasMany(Pembayaran::class, 'diverifikasi_oleh');
    }
}
