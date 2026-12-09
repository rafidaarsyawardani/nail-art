<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'reservasi_id',
        'user_id',
        'nominal',
        'jenis_pembayaran',
        'bukti_pembayaran',
        'status',
        'diverifikasi_oleh',
        'waktu_verifikasi',
        'catatan_admin',
        'metode_pembayaran',
        'dicatat_oleh'
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'waktu_verifikasi' => 'datetime',
        ];
    }

    // Relasi ke reservasi
    public function reservasi()
    {
        return $this->belongsTo(
            Reservasi::class,
            'reservasi_id'
        );
    }

    // Relasi ke customer yang melakukan pembayaran
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    // Relasi ke admin yang memverifikasi
    public function verifikator()
    {
        return $this->belongsTo(
            User::class,
            'diverifikasi_oleh'
        );
    }

    // Admin yang mencatat pelunasan
    public function pencatat()
    {
        return $this->belongsTo(
            User::class,
            'dicatat_oleh'
        );
    }
}
