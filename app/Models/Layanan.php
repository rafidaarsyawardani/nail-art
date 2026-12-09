<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'kategori_id',
        'nama_layanan',
        'model',
        'harga',
        'durasi',
        'deskripsi',
        'status_aktif',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'durasi' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function kategori()
    {
        return $this->belongsTo(
            KategoriLayanan::class,
            'kategori_id'
        );
    }

    public function detailReservasi()
    {
        return $this->hasMany(
            DetailReservasi::class,
            'layanan_id'
        );
    }
    
    public function konsultasis()
    {
        return $this->hasMany(Konsultasi::class, 'layanan_id');
    }
}
