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

    // Relasi role pengguna
    public function userRole()
    {
        return $this->hasOne(UserRole::class);
    }

    // Relasi dengan data master Nailist
    public function nailist()
    {
        return $this->hasOne(
            Nailist::class,
            'user_id'
        );
    }

    // Konsultasi yang diajukan Customer
    public function konsultasis()
    {
        return $this->hasMany(
            Konsultasi::class,
            'user_id'
        );
    }

    // Konsultasi yang direspons oleh Nailist
    public function konsultasiDitangani()
    {
        return $this->hasMany(
            Konsultasi::class,
            'responded_by'
        );
    }

    // Riwayat pembayaran Customer
    public function pembayaran()
    {
        return $this->hasMany(
            Pembayaran::class,
            'user_id'
        );
    }

    // Pembayaran yang diverifikasi Admin
    public function pembayaranDiverifikasi()
    {
        return $this->hasMany(
            Pembayaran::class,
            'diverifikasi_oleh'
        );
    }
}
