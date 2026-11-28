
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kos', function (Blueprint $table) {

            // Deskripsi singkat untuk halaman Daftar Kos
            $table->text('deskripsi_singkat')->nullable();

            // Informasi tambahan untuk halaman Detail Kos
            $table->json('fasilitas')->nullable();
            $table->json('aturan')->nullable();

            // Informasi kamar
            $table->string('kamar_mandi')->nullable();
            $table->string('periode_sewa')->default('bulanan');
            $table->unsignedInteger('kamar_tersedia')->default(0);

        });
    }

    public function down(): void
    {
        Schema::table('kos', function (Blueprint $table) {

            $table->dropColumn([
                'deskripsi_singkat',
                'fasilitas',
                'aturan',
                'kamar_mandi',
                'periode_sewa',
                'kamar_tersedia',
            ]);

        });
    }
};
