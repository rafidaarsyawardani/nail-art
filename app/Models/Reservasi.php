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
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function nailist()
    {
        return $this->belongsTo(
            Nailist::class,
            'nailist_id'
        );
    }

    public function jadwal()
    {
        return $this->belongsTo(
            JadwalNailist::class,
            'jadwal_id'
        );
    }

    public function detail()
    {
        return $this->hasMany(
            DetailReservasi::class,
            'reservasi_id'
        );
    }

    public function pembayaran()
    {
        return $this->hasMany(
            Pembayaran::class,
            'reservasi_id'
        );
    }
}
