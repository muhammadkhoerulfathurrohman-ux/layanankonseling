<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jadwal_layanan') || !Schema::hasColumn('jadwal_layanan', 'status')) {
            return;
        }

        if (!Schema::hasTable('jurnals') || !Schema::hasColumn('jurnals', 'jadwal_id')) {
            return;
        }

        DB::table('jadwal_layanan')
            ->whereIn('status', ['terjadwal', 'ditunda'])
            ->whereIn('id', DB::table('jurnals')->select('jadwal_id')->whereNotNull('jadwal_id'))
            ->update(['status' => 'selesai', 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Status hasil backfill tidak dibalik agar perubahan manual tetap terjaga.
    }
};
