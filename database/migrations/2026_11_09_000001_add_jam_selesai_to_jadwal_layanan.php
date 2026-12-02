<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('jadwal_layanan', 'jam_selesai')) {
            Schema::table('jadwal_layanan', function (Blueprint $table) {
                $table->time('jam_selesai')->nullable()->after('jam');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('jadwal_layanan', 'jam_selesai')) {
            Schema::table('jadwal_layanan', fn (Blueprint $table) => $table->dropColumn('jam_selesai'));
        }
    }
};
