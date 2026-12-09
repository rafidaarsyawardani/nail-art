<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasis';

    protected $fillable = [
        'user_id',
        'nailist_id',
        'kategori_id',
        'layanan_id',
        'foto_kondisi',
        'foto_referensi',
        'budget_min',
        'budget_max',
        'permintaan_khusus',
        'rekomendasi_desain',
        'estimasi_harga',
        'estimasi_durasi',
        'status',
        'responded_by',
        'responded_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'budget_min' => 'integer',
            'budget_max' => 'integer',
            'estimasi_harga' => 'integer',
            'estimasi_durasi' => 'integer',
            'responded_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // Customer yang mengajukan konsultasi
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Nailist yang menerima konsultasi
    public function nailist()
    {
        return $this->belongsTo(Nailist::class, 'nailist_id');
    }

    // Kategori kebutuhan konsultasi
    public function kategori()
    {
        return $this->belongsTo(
            KategoriLayanan::class,
            'kategori_id'
        );
    }

    // Layanan yang direkomendasikan Nailist
    public function layanan()
    {
        return $this->belongsTo(
            Layanan::class,
            'layanan_id'
        );
    }

    // Akun Nailist yang memberikan respons
    public function pemberiRespons()
    {
        return $this->belongsTo(
            User::class,
            'responded_by'
        );
    }
}
