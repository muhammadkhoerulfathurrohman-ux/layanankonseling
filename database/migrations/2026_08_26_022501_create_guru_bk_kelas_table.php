<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('guru_bk_kelas')) {
            Schema::create('guru_bk_kelas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('guru_bk_id')->constrained('guru_bk')->onDelete('cascade');
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
                $table->timestamps();
                $table->unique(['guru_bk_id', 'kelas_id']);
            });
        }
    }
    public function down(): void { Schema::dropIfExists('guru_bk_kelas'); }
};