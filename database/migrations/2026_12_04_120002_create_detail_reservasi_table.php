<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_reservasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reservasi_id')
                ->constrained('reservasi')
                ->restrictOnDelete();

            $table->foreignId('layanan_id')
                ->constrained('layanan')
                ->restrictOnDelete();

            $table->integer('harga');
            $table->integer('durasi');
            $table->integer('jumlah')->default(1);
            $table->integer('subtotal');

            $table->unique([
                'reservasi_id',
                'layanan_id'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_reservasi');
    }
};
