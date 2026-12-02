<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurnal_layanan_responsif', function (Blueprint $table) {
            $table->string('hari', 15)->nullable()->after('tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('jurnal_layanan_responsif', function (Blueprint $table) {
            $table->dropColumn('hari');
        });
    }
};