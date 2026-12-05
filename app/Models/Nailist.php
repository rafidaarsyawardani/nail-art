<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nailist extends Model
{
    protected $table = 'nailist';

    protected $fillable = [
        'nama_nailist',
        'spesialisasi',
        'deskripsi',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    public function jadwal()
    {
        return $this->hasMany(
            JadwalNailist::class,
            'nailist_id'
        );
    }

    public function reservasi()
    {
        return $this->hasMany(
            Reservasi::class,
            'nailist_id'
        );
    }
}
