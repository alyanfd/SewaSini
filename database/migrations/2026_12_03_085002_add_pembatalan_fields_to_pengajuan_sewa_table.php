
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_sewa', function (Blueprint $table) {
            $table->string('status_pembatalan')
                ->default('tidak_ada');

            $table->text('alasan_pembatalan')->nullable();

            $table->timestamp('diajukan_pembatalan_pada')->nullable();

            $table->timestamp('diproses_pembatalan_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_sewa', function (Blueprint $table) {
            $table->dropColumn([
                'status_pembatalan',
                'alasan_pembatalan',
                'diajukan_pembatalan_pada',
                'diproses_pembatalan_pada',
            ]);
        });
    }
};
