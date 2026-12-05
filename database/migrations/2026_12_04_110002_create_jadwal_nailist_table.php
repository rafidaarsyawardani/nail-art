<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_nailist', function (Blueprint $table) {
            $table->id();

            $table->foreignId('nailist_id')
                ->constrained('nailist')
                ->restrictOnDelete();

            $table->dateTime('mulai');
            $table->dateTime('selesai');

            $table->string('status', 20)
                ->default('tersedia');

            $table->unique(['nailist_id', 'mulai']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_nailist');
    }
};
