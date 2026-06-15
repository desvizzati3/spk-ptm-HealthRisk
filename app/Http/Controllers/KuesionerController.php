<?php

namespace App\Http\Controllers;

use App\Models\Bobot;
use App\Models\Hasil;
use Illuminate\Http\Request;

class KuesionerController extends Controller
{
    public function create()
    {
        return view('kuesioner');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_responden'  => 'nullable|string|max:100',
            'pola_makan'      => 'required|integer|between:1,5',
            'aktivitas_fisik' => 'required|integer|between:1,5',
            'merokok'         => 'required|integer|between:1,5',
            'alkohol'         => 'required|integer|between:1,5',
        ]);

        // Skor user langsung dipakai (1=tidak berisiko, 5=paling berisiko).
        // Untuk AF, kuesioner sudah menampilkan skala terbalik (1=Selalu, 5=Tidak Pernah)
        // sehingga nilai yang dikirim sudah konsisten dan TIDAK perlu di-invert di sini.
        $skor = [
            'pola_makan'      => (string)(int)$request->pola_makan,
            'aktivitas_fisik' => (string)(int)$request->aktivitas_fisik,
            'merokok'         => (string)(int)$request->merokok,
            'alkohol'         => (string)(int)$request->alkohol,
        ];

        $bobots = Bobot::semuaBobot();

        $hasilData = [];
        foreach (['diabetes', 'hipertensi', 'jantung', 'stroke'] as $penyakit) {
            $w = $bobots[$penyakit] ?? [];

            // Vp = Σ (S_i × W_i) dengan W_i = bobot% / 100; pakai BCMath agar presisi.
            $vp = '0';
            foreach (['pola_makan', 'aktivitas_fisik', 'merokok', 'alkohol'] as $kriteria) {
                $bobot_pct = number_format((float)($w[$kriteria] ?? 0), 4, '.', '');
                $bobot_dec = bcdiv($bobot_pct, '100', 10);
                $vp        = bcadd($vp, bcmul($skor[$kriteria], $bobot_dec, 10), 10);
            }

            // % Risiko = (Vp - 1) / 4 × 100
            $persen = bcmul(bcdiv(bcsub($vp, '1', 10), '4', 10), '100', 10);
            $persen = max(0.0, min(100.0, (float)$persen));

            $hasilData["hasil_{$penyakit}"] = round($persen, 4);
        }

        $hasil = Hasil::create(array_merge([
            'nama_responden'  => $request->nama_responden ?: null,
            'pola_makan'      => $request->pola_makan,
            'aktivitas_fisik' => $request->aktivitas_fisik,
            'merokok'         => $request->merokok,
            'alkohol'         => $request->alkohol,
            'created_at'      => now(),
        ], $hasilData));

        return redirect()->route('hasil.show', $hasil->id);
    }

    public function show(int $id)
    {
        $hasil = Hasil::findOrFail($id);
        return view('hasil', compact('hasil'));
    }
}
