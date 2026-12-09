
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {

            // Metode pembayaran
            $table->string('metode_pembayaran', 30)
                ->nullable();

            // Admin yang mencatat pelunasan
            $table->foreignId('dicatat_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Bukti tidak wajib untuk pelunasan di tempat
            $table->string('bukti_pembayaran')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {

            $table->dropForeign(['dicatat_oleh']);
            $table->dropColumn([
                'dicatat_oleh',
                'metode_pembayaran'
            ]);

            $table->string('bukti_pembayaran')
                ->nullable(false)
                ->change();
        });
    }
};