<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Verifikasi perhitungan % risiko Fuzzy AHP.
 * Rumus: Vp = Σ(S_i × W_i), % = (Vp - 1) / 4 × 100
 * Bobot disimpan sebagai persen (0-100); dibagi 100 sebelum dipakai.
 * Toleransi: ±0.0001%.
 */
class RisikoTest extends TestCase
{
    // Bobot referensi (persen, 4 desimal) — sama persis dengan seeder
    private static array $bobots = [
        'diabetes'   => ['pola_makan' => 58.5253, 'aktivitas_fisik' => 26.3345, 'merokok' =>  9.7975, 'alkohol' =>  5.3427],
        'hipertensi' => ['pola_makan' => 58.2271, 'aktivitas_fisik' => 13.2580, 'merokok' =>  7.8824, 'alkohol' => 20.6325],
        'jantung'    => ['pola_makan' => 24.9842, 'aktivitas_fisik' => 10.9450, 'merokok' => 59.2249, 'alkohol' =>  4.8459],
        'stroke'     => ['pola_makan' => 34.4465, 'aktivitas_fisik' => 11.9180, 'merokok' => 47.5869, 'alkohol' =>  6.0486],
    ];

    private function hitungRisiko(int $pm, int $af, int $m, int $a): array
    {
        $skor = [
            'pola_makan'      => (string) $pm,
            'aktivitas_fisik' => (string) $af,
            'merokok'         => (string) $m,
            'alkohol'         => (string) $a,
        ];

        $hasil = [];
        foreach (self::$bobots as $penyakit => $w) {
            $vp = '0';
            foreach (['pola_makan', 'aktivitas_fisik', 'merokok', 'alkohol'] as $k) {
                $bobot_pct = number_format((float) $w[$k], 4, '.', '');
                $bobot_dec = bcdiv($bobot_pct, '100', 10);
                $vp        = bcadd($vp, bcmul($skor[$k], $bobot_dec, 10), 10);
            }
            $persen          = bcmul(bcdiv(bcsub($vp, '1', 10), '4', 10), '100', 10);
            $hasil[$penyakit] = max(0.0, min(100.0, round((float) $persen, 4)));
        }
        return $hasil;
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('scenarioProvider')]
    public function testHitungRisiko(int $pm, int $af, int $m, int $a, array $expected): void
    {
        $hasil = $this->hitungRisiko($pm, $af, $m, $a);
        foreach ($expected as $penyakit => $exp) {
            $this->assertEqualsWithDelta(
                $exp,
                $hasil[$penyakit],
                0.0001,
                "[$penyakit] skor ({$pm},{$af},{$m},{$a}): expected {$exp}%, got {$hasil[$penyakit]}%"
            );
        }
    }

    public static function scenarioProvider(): array
    {
        return [
            'semua_min_(1,1,1,1)' => [
                1, 1, 1, 1,
                ['diabetes' => 0.0, 'hipertensi' => 0.0, 'jantung' => 0.0, 'stroke' => 0.0],
            ],
            'semua_max_(5,5,5,5)' => [
                5, 5, 5, 5,
                ['diabetes' => 100.0, 'hipertensi' => 100.0, 'jantung' => 100.0, 'stroke' => 100.0],
            ],
            'semua_tengah_(3,3,3,3)' => [
                3, 3, 3, 3,
                ['diabetes' => 50.0, 'hipertensi' => 50.0, 'jantung' => 50.0, 'stroke' => 50.0],
            ],
            'campuran_A_(4,2,3,1)' => [
                4, 2, 3, 1,
                // Jantung: 4×0.249842+2×0.109450+3×0.592249+1×0.048459 = 3.043474 → 51.08685% → rounds to 51.0869
                ['diabetes' => 55.3764, 'hipertensi' => 50.9260, 'jantung' => 51.0869, 'stroke' => 52.6078],
            ],
            'campuran_B_(1,1,5,4)' => [
                1, 1, 5, 4,
                ['diabetes' => 13.8045, 'hipertensi' => 23.3568, 'jantung' => 62.8593, 'stroke' => 52.1234],
            ],
        ];
    }
}
