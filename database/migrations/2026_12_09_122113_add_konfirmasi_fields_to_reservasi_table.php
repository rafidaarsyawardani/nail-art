<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {

            $table->foreignId('dikonfirmasi_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('waktu_konfirmasi')
                ->nullable();

            $table->text('alasan_penolakan')
                ->nullable();

            $table->foreignId('status_diubah_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('waktu_perubahan_status')
                ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {

            $table->dropConstrainedForeignId('dikonfirmasi_oleh');

            $table->dropConstrainedForeignId('status_diubah_oleh');

            $table->dropColumn([
                'waktu_konfirmasi',
                'alasan_penolakan',
                'waktu_perubahan_status',
            ]);

        });
    }
};
