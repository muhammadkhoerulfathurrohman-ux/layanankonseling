<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['form_jawabans', 'form_layanan_siswas', 'form_pertanyaans', 'form_layanans', 'notifikasis'] as $table) {
            if (Schema::hasTable($table)) {
                Schema::drop($table);
            }
        }
    }

    public function down(): void
    {
        // Fitur ini sudah dihentikan dan tabelnya tidak dibuat kembali.
    }
};
