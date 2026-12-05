<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalNailist extends Model
{
    protected $table = 'jadwal_nailist';

    protected $fillable = [
        'nailist_id',
        'mulai',
        'selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'mulai' => 'datetime',
            'selesai' => 'datetime',
        ];
    }

    public function nailist()
    {
        return $this->belongsTo(
            Nailist::class,
            'nailist_id'
        );
    }

    public function reservasi()
    {
        return $this->hasMany(
            Reservasi::class,
            'jadwal_id'
        );
    }
}
