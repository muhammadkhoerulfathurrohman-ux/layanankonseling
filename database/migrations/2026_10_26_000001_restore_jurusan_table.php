<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jurusan')) {
            Schema::create('jurusan', function (Blueprint $table): void {
                $table->id();
                $table->string('nama');
                $table->string('kode')->nullable()->unique();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Data jurusan dibiarkan tetap ada saat rollback agar tidak hilang.
    }
};
