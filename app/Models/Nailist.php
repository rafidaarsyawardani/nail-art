<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nailist extends Model
{
    protected $table = 'nailist';

    protected $fillable = [
        'user_id',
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

    // Relasi dengan akun pengguna Nailist
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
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
