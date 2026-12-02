<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jurnals')) {
            Schema::create('jurnals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('guru_bk_id')->constrained('guru_bk')->cascadeOnDelete();
                $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
                $table->date('tanggal');
                $table->string('jenis_layanan');
                $table->string('jenis_layanan_ket')->nullable();
                $table->text('permasalahan')->nullable();
                $table->text('kegiatan')->nullable();
                $table->text('hasil')->nullable();
                $table->text('tindak_lanjut')->nullable();
                $table->timestamps();
                $table->index(['guru_bk_id', 'tanggal']);
                $table->index(['siswa_id', 'tanggal']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('jurnals');
    }
};
