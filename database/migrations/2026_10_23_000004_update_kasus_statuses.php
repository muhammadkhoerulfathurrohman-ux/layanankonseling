<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kasus') || !Schema::hasColumn('kasus', 'status')) {
            return;
        }

        Schema::table('kasus', function (Blueprint $table) {
            $table->enum('status', ['pending', 'menunggu', 'diproses', 'selesai'])->default('menunggu')->change();
        });
        DB::table('kasus')->where('status', 'pending')->update(['status' => 'menunggu']);
        Schema::table('kasus', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu')->change();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('kasus') || !Schema::hasColumn('kasus', 'status')) {
            return;
        }

        Schema::table('kasus', function (Blueprint $table) {
            $table->enum('status', ['pending', 'menunggu', 'diproses', 'selesai'])->default('pending')->change();
        });
        DB::table('kasus')->where('status', 'menunggu')->update(['status' => 'pending']);
        Schema::table('kasus', function (Blueprint $table) {
            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending')->change();
        });
    }
};
