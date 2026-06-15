<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bobots', function (Blueprint $table) {
            $table->id();
            $table->enum('penyakit', ['diabetes', 'hipertensi', 'jantung', 'stroke']);
            $table->enum('kriteria', ['pola_makan', 'aktivitas_fisik', 'merokok', 'alkohol']);
            $table->decimal('bobot', 5, 2);
            $table->timestamp('updated_at')->nullable();
            // buat kombinasiin penyakit & kriteria biar ga ada duplikat
            $table->unique(['penyakit', 'kriteria']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bobots');
    }
};
