<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('siswa') && Schema::hasColumn('siswa', 'nisn')) {
            Schema::table('siswa', function (Blueprint $table): void {
                $table->string('nisn')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // NISN tetap nullable agar registrasi mandiri tidak diwajibkan mengisinya.
    }
};
