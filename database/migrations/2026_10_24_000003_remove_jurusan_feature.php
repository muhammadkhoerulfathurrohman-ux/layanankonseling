<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kelas') && Schema::hasColumn('kelas', 'jurusan_id')) {
            Schema::table('kelas', function (Blueprint $table): void {
                $table->dropForeign(['jurusan_id']);
                $table->dropColumn('jurusan_id');
            });
        }

        Schema::dropIfExists('jurusan');
    }

    public function down(): void
    {
        if (!Schema::hasTable('jurusan')) {
            Schema::create('jurusan', function (Blueprint $table): void {
                $table->id();
                $table->string('nama');
                $table->string('kode')->unique();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('kelas') && !Schema::hasColumn('kelas', 'jurusan_id')) {
            Schema::table('kelas', function (Blueprint $table): void {
                $table->foreignId('jurusan_id')->nullable()->constrained('jurusan')->nullOnDelete();
            });
        }
    }
};
