<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_layanan', function (Blueprint $table) {

            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->onDelete('cascade');

            $table->foreignId('guru_bk_id')
                ->nullable()
                ->constrained('guru_bk')
                ->onDelete('set null');

            $table->date('tanggal');

            $table->time('jam');

            $table->string('jenis_layanan');

            $table->string('tempat')
                ->nullable();

            $table->enum(
                'status',
                [
                    'terjadwal',
                    'selesai',
                    'ditunda',
                    'dibatalkan',
                ]
            )
                ->default('terjadwal');

            $table->text('keterangan')
                ->nullable();

            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists(
            'jadwal_layanan'
        );
    }
};