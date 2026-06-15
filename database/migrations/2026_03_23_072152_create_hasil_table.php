<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil', function (Blueprint $table) {
            $table->id();
            $table->string('nama_responden')->nullable();

            // Jawaban kuesioner (skala Likert 1–5)
            $table->tinyInteger('pola_makan');
            $table->tinyInteger('aktivitas_fisik');
            $table->tinyInteger('merokok');
            $table->tinyInteger('alkohol');

            // Persentase risiko per penyakit (hasil normalisasi min-max)
            $table->decimal('hasil_diabetes',   5, 2);
            $table->decimal('hasil_hipertensi', 5, 2);
            $table->decimal('hasil_jantung',    5, 2);
            $table->decimal('hasil_stroke',     5, 2);

            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil');
    }
};
