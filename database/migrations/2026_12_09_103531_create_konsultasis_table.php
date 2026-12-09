
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasis', function (Blueprint $table) {
            $table->id();

            // Customer yang mengajukan konsultasi
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Nailist yang dipilih Customer
            $table->foreignId('nailist_id')
                ->constrained('nailist')
                ->restrictOnDelete();

            // Kebutuhan konsultasi
            $table->foreignId('kategori_id')
                ->constrained('kategori_layanan')
                ->restrictOnDelete();

            $table->string('foto_kondisi');
            $table->string('foto_referensi')->nullable();

            $table->integer('budget_min');
            $table->integer('budget_max');

            $table->text('permintaan_khusus')->nullable();

            // Respons Nailist
            $table->foreignId('layanan_id')
                ->nullable()
                ->constrained('layanan')
                ->restrictOnDelete();

            $table->text('rekomendasi_desain')->nullable();
            $table->integer('estimasi_harga')->nullable();
            $table->integer('estimasi_durasi')->nullable();

            $table->string('status', 20)->default('pending');

            $table->timestamp('responded_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasis');
    }
};
