<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailReservasi extends Model
{
    protected $table = 'detail_reservasi';

    protected $fillable = [
        'reservasi_id',
        'layanan_id',
        'harga',
        'durasi',
        'jumlah',
        'subtotal',
    ];

    public function reservasi()
    {
        return $this->belongsTo(
            Reservasi::class,
            'reservasi_id'
        );
    }

    public function layanan()
    {
        return $this->belongsTo(
            Layanan::class,
            'layanan_id'
        );
    }
}
