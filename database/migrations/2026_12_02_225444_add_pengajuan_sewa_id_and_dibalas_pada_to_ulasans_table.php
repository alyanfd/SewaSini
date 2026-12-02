
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            $table->foreignId('pengajuan_sewa_id')
                ->unique()
                ->after('user_id')
                ->constrained('pengajuan_sewa')
                ->cascadeOnDelete();

            $table->timestamp('dibalas_pada')
                ->nullable()
                ->after('balasan');
        });
    }

    public function down(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            $table->dropForeign(['pengajuan_sewa_id']);
            $table->dropUnique(['pengajuan_sewa_id']);
            $table->dropColumn([
                'pengajuan_sewa_id',
                'dibalas_pada',
            ]);
        });
    }
};
