<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jurnals')) {
            return;
        }

        if (!Schema::hasColumn('jurnals', 'jadwal_id')) {
            Schema::table('jurnals', function (Blueprint $table) {
                $table->foreignId('jadwal_id')->nullable()->unique()->constrained('jadwal_layanan')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('jurnals', 'jam')) {
            Schema::table('jurnals', function (Blueprint $table) {
                $table->string('jam')->nullable();
            });
        }

        if (!Schema::hasColumn('jurnals', 'tempat')) {
            Schema::table('jurnals', function (Blueprint $table) {
                $table->string('tempat')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('jurnals')) {
            return;
        }

        if (Schema::hasColumn('jurnals', 'jadwal_id')) {
            Schema::table('jurnals', function (Blueprint $table) {
                $table->dropForeign(['jadwal_id']);
                $table->dropUnique(['jadwal_id']);
                $table->dropColumn('jadwal_id');
            });
        }

        foreach (['jam', 'tempat'] as $column) {
            if (Schema::hasColumn('jurnals', $column)) {
                Schema::table('jurnals', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
