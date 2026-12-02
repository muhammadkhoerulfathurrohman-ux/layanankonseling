<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurnal_layanan_responsif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_bk_id')->nullable()->constrained('guru_bk')->nullOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jenis_layanan', 100);
            $table->text('catatan');
            $table->text('hasil')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurnal_layanan_responsif');
    }
};