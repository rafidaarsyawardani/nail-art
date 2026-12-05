<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('nailist_id')
                ->constrained('nailist')
                ->restrictOnDelete();

            $table->foreignId('jadwal_id')
                ->constrained('jadwal_nailist')
                ->restrictOnDelete();

            $table->integer('total_harga');
            $table->integer('total_durasi');

            $table->string('status', 20)
                ->default('pending');

            $table->string('status_pembayaran', 20)
                ->default('belum_bayar');

            $table->integer('total_dibayar')
                ->default(0);

            $table->timestamps();
        });

        DB::statement("
            CREATE UNIQUE INDEX reservasi_jadwal_aktif_unique
            ON reservasi (jadwal_id)
            WHERE status NOT IN ('rejected', 'cancelled')
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
