<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('kasus');

        Schema::create('kasus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('guru_bk_id')->nullable()->constrained('guru_bk')->onDelete('set null');
            $table->string('jenis_kasus');      // Kedisiplinan, Akademik, Sosial, dll
            $table->text('deskripsi');          // kronologi kasus
            $table->date('tanggal');
            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending');
            $table->text('tindak_lanjut')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kasus');
    }
};