
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            // Relasi ke reservasi
            $table->foreignId('reservasi_id')
                ->constrained('reservasi')
                ->restrictOnDelete();

            // Customer yang melakukan pembayaran
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Nominal pembayaran
            $table->integer('nominal');

            // Jenis pembayaran: dp atau pelunasan
            $table->string('jenis_pembayaran', 20);

            // Lokasi file bukti pembayaran
            $table->string('bukti_pembayaran');

            // Status verifikasi pembayaran
            $table->string('status', 20)
                ->default('menunggu');

            // Admin yang melakukan verifikasi
            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Waktu verifikasi
            $table->timestamp('waktu_verifikasi')
                ->nullable();

            // Catatan dari admin
            $table->text('catatan_admin')
                ->nullable();

            $table->timestamps();

            $table->index(['reservasi_id', 'status']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
