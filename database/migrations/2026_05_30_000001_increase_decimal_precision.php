<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // bobots.bobot: DECIMAL(5,2) → DECIMAL(8,4) untuk presisi 4 angka desimal
        Schema::table('bobots', function (Blueprint $table) {
            $table->decimal('bobot', 8, 4)->change();
        });

        // hasil.*: DECIMAL(5,2) → DECIMAL(8,4) agar % risiko presisi 4 desimal
        Schema::table('hasil', function (Blueprint $table) {
            $table->decimal('hasil_diabetes',   8, 4)->change();
            $table->decimal('hasil_hipertensi', 8, 4)->change();
            $table->decimal('hasil_jantung',    8, 4)->change();
            $table->decimal('hasil_stroke',     8, 4)->change();
        });
    }

    public function down(): void
    {
        Schema::table('bobots', function (Blueprint $table) {
            $table->decimal('bobot', 5, 2)->change();
        });

        Schema::table('hasil', function (Blueprint $table) {
            $table->decimal('hasil_diabetes',   5, 2)->change();
            $table->decimal('hasil_hipertensi', 5, 2)->change();
            $table->decimal('hasil_jantung',    5, 2)->change();
            $table->decimal('hasil_stroke',     5, 2)->change();
        });
    }
};
