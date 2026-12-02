<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['siswa', 'guru_bk'] as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'foto_profil')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('foto_profil')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        // Kolom foto profil mungkin sudah dipakai migrasi terdahulu, jadi tidak dihapus.
    }
};
