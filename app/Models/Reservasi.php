<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'user_id',
        'nailist_id',
        'jadwal_id',
        'total_harga',
        'total_durasi',
        'status',
        'status_pembayaran',
        'total_dibayar',

        // Kolom tambahan T2
        'dikonfirmasi_oleh',
        'waktu_konfirmasi',
        'alasan_penolakan',
        'status_diubah_oleh',
        'waktu_perubahan_status',
    ];

    protected function casts(): array
    {
        return [
            'waktu_konfirmasi' => 'datetime',
            'waktu_perubahan_status' => 'datetime',
        ];
    }

    // Relasi dengan Customer
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    // Relasi dengan Nailist
    public function nailist()
    {
        return $this->belongsTo(
            Nailist::class,
            'nailist_id'
        );
    }

    // Relasi dengan jadwal Nailist
    public function jadwal()
    {
        return $this->belongsTo(
            JadwalNailist::class,
            'jadwal_id'
        );
    }

    // Relasi detail reservasi (T1)
    public function detail()
    {
        return $this->hasMany(
            DetailReservasi::class,
            'reservasi_id'
        );
    }

    // Relasi pembayaran (T3)
    public function pembayaran()
    {
        return $this->hasMany(
            Pembayaran::class,
            'reservasi_id'
        );
    }

    // Relasi dengan Admin yang melakukan konfirmasi (T2)
    public function konfirmator()
    {
        return $this->belongsTo(
            User::class,
            'dikonfirmasi_oleh'
        );
    }

    // Relasi dengan pengguna yang mengubah status (T2)
    public function pengubahStatus()
    {
        return $this->belongsTo(
            User::class,
            'status_diubah_oleh'
        );
    }
}
