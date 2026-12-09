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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function nailist()
    {
        return $this->belongsTo(Nailist::class, 'nailist_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalNailist::class, 'jadwal_id');
    }

    public function detail()
    {
        return $this->hasMany(DetailReservasi::class, 'reservasi_id');
    }

    // Relasi T4: pembatalan reservasi
    public function pembatalan()
    {
        return $this->hasMany(Pembatalan::class, 'reservasi_id');
    }

    // Relasi pembayaran
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'reservasi_id');
    }

    // Admin yang melakukan konfirmasi
    public function konfirmator()
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    // Pengguna yang mengubah status
    public function pengubahStatus()
    {
        return $this->belongsTo(User::class, 'status_diubah_oleh');
    }
}
