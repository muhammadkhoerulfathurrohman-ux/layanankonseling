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

        if (!Schema::hasColumn('jadwal_layanan', 'hari')) {
            Schema::table('jadwal_layanan', function (Blueprint $table) {
                $table->string('hari')->nullable();
            });
        }

        if (!Schema::hasColumn('jadwal_layanan', 'jenis_layanan_ket')) {
            Schema::table('jadwal_layanan', function (Blueprint $table) {
                $table->text('jenis_layanan_ket')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('jadwal_layanan')) {
            return;
        }

        $columns = array_values(array_filter(['hari', 'jenis_layanan_ket'], fn ($column) => Schema::hasColumn('jadwal_layanan', $column)));
        if ($columns) {
            Schema::table('jadwal_layanan', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
