
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_sewa_id')
                ->constrained('pengajuan_sewa')
                ->cascadeOnDelete();

            $table->unsignedInteger('periode_ke');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->date('tanggal_jatuh_tempo');

            $table->decimal('nominal', 12, 2);

            $table->string('status')->default('belum_dibayar');

            $table->string('bukti_transfer')->nullable();
            $table->timestamp('tanggal_transfer')->nullable();
            $table->timestamp('dikonfirmasi_pada')->nullable();

            $table->text('catatan_pemilik')->nullable();

            $table->timestamps();

            $table->unique([
                'pengajuan_sewa_id',
                'periode_ke'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
