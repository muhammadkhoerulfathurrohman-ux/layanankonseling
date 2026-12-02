<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jadwal_layanan')) {
            return;
        }

        if (!Schema::hasColumn('jadwal_layanan', 'revisi_dari_id')) {
            Schema::table('jadwal_layanan', function (Blueprint $table) {
                $table->foreignId('revisi_dari_id')->nullable()->unique()
                    ->constrained('jadwal_layanan')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('jadwal_layanan', 'tanggal_awal')) {
            Schema::table('jadwal_layanan', function (Blueprint $table) {
                $table->date('tanggal_awal')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('jadwal_layanan')) {
            return;
        }

        if (Schema::hasColumn('jadwal_layanan', 'revisi_dari_id')) {
            Schema::table('jadwal_layanan', function (Blueprint $table) {
                $table->dropForeign(['revisi_dari_id']);
                $table->dropUnique(['revisi_dari_id']);
                $table->dropColumn('revisi_dari_id');
            });
        }

        if (Schema::hasColumn('jadwal_layanan', 'tanggal_awal')) {
            Schema::table('jadwal_layanan', fn (Blueprint $table) => $table->dropColumn('tanggal_awal'));
        }
    }
};
