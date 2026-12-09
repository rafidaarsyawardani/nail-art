<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasis';
    protected $fillable = [
        'user_id',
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
        'admin_id',
        'status',
        'responded_at'
    ];
    protected function casts(): array
    {
        return [
            'budget_min' => 'integer',
            'budget_max' => 'integer',
            'estimasi_harga' => 'integer',
            'estimasi_durasi' => 'integer',
            'responded_at' => 'datetime',
        ];
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function kategori()
    {
        return $this->belongsTo(KategoriLayanan::class, 'kategori_id');
    }
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
