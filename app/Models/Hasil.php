<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hasil extends Model
{
    public $timestamps  = false;
    const CREATED_AT    = 'created_at';
    protected $table    = 'hasil';
    protected $fillable = [
        'nama_responden',
        'pola_makan',
        'aktivitas_fisik',
        'merokok',
        'alkohol',
        'hasil_diabetes',
        'hasil_hipertensi',
        'hasil_jantung',
        'hasil_stroke',
        'created_at',
    ];

    protected $casts = ['created_at' => 'datetime'];

    /**
     *
     * kembalikan 4 penyakit diurutkan persentase tertinggi → terendah.
     * Setiap item: ['nama', 'persen', 'kategori']
     */
    public function getRankingAttribute(): array
    {
        $data = [
            ['nama' => 'Diabetes',         'persen' => (float) $this->hasil_diabetes],
            ['nama' => 'Hipertensi',       'persen' => (float) $this->hasil_hipertensi],
            ['nama' => 'Penyakit Jantung', 'persen' => (float) $this->hasil_jantung],
            ['nama' => 'Stroke',           'persen' => (float) $this->hasil_stroke],
        ];
    // Urutkan berdasarkan persen tertinggi → terendah
        usort($data, fn($a, $b) => $b['persen'] <=> $a['persen']);

        // untk kategori risiko: ≤40% = Rendah, ≤70% = Sedang, >70% = Tinggi
        return array_map(fn($item) => array_merge($item, [
            'kategori' => static::kategori($item['persen']),
        ]), $data);
    }

    public static function kategori(float $persen): string
    {
        if ($persen <= 40) return 'Rendah';
        if ($persen <= 70) return 'Sedang';
        return 'Tinggi';
    }
}
