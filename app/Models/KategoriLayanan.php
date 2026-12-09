<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriLayanan extends Model
{
    protected $table = 'kategori_layanan';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
    ];

    public function layanan()
    {
        return $this->hasMany(
            Layanan::class,
            'kategori_id'
        );
    }
    
    public function konsultasis()
    {
        return $this->hasMany(Konsultasi::class, 'kategori_id');
    }
}
