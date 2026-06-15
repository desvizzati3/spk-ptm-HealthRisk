<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hasil;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalResponden  = Hasil::count();
        $respondenHariIni = Hasil::whereDate('created_at', today())->count();
        $hasilTerbaru    = Hasil::orderByDesc('id')->take(10)->get();

        // Rata-rata persentase risiko keseluruhan (semua penyakit, semua responden)
        $avgRisiko = Hasil::count() > 0
            ? Hasil::selectRaw('AVG((hasil_diabetes + hasil_hipertensi + hasil_jantung + hasil_stroke) / 4) as avg_all')
                    ->value('avg_all')
            : 0;

        // Penyakit risiko tertinggi (paling sering muncul di peringkat 1)
        $topPenyakit = $this->getPenyakitTertinggi();

        // Bar chart: distribusi kategori (Rendah/Sedang/Tinggi) per penyakit
        $distribusiKategori = $this->getDistribusiKategori();

        // Donut chart: distribusi penyakit ranking 1
        $distribusiRanking1 = $this->getDistribusiRanking1();

        // Line chart: tren responden 7 hari terakhir
        $trenResponden = $this->getTrenResponden();

        return view('admin.dashboard', compact(
            'totalResponden',
            'respondenHariIni',
            'hasilTerbaru',
            'avgRisiko',
            'topPenyakit',
            'distribusiKategori',
            'distribusiRanking1',
            'trenResponden'
        ));
    }

    private function getPenyakitTertinggi(): string
    {
        if (Hasil::count() === 0) return '—';

        $all = Hasil::select('hasil_diabetes', 'hasil_hipertensi', 'hasil_jantung', 'hasil_stroke')->get();
        $counts = ['Diabetes' => 0, 'Hipertensi' => 0, 'Penyakit Jantung' => 0, 'Stroke' => 0];

        foreach ($all as $h) {
            $scores = [
                'Diabetes'        => (float) $h->hasil_diabetes,
                'Hipertensi'      => (float) $h->hasil_hipertensi,
                'Penyakit Jantung'=> (float) $h->hasil_jantung,
                'Stroke'          => (float) $h->hasil_stroke,
            ];
            $top = array_key_first(array_filter($scores, fn($v) => $v === max($scores)));
            if ($top) $counts[$top]++;
        }

        arsort($counts);
        return array_key_first($counts) ?? '—';
    }

    private function getDistribusiKategori(): array
    {
        $all = Hasil::select('hasil_diabetes', 'hasil_hipertensi', 'hasil_jantung', 'hasil_stroke')->get();

        $result = [
            'labels'  => ['Diabetes', 'Hipertensi', 'Penyakit Jantung', 'Stroke'],
            'rendah'  => [0, 0, 0, 0],
            'sedang'  => [0, 0, 0, 0],
            'tinggi'  => [0, 0, 0, 0],
        ];

        foreach ($all as $h) {
            $vals = [
                (float) $h->hasil_diabetes,
                (float) $h->hasil_hipertensi,
                (float) $h->hasil_jantung,
                (float) $h->hasil_stroke,
            ];
            foreach ($vals as $i => $v) {
                if ($v <= 40)      $result['rendah'][$i]++;
                elseif ($v <= 70)  $result['sedang'][$i]++;
                else               $result['tinggi'][$i]++;
            }
        }

        return $result;
    }

    private function getDistribusiRanking1(): array
    {
        if (Hasil::count() === 0) {
            return ['labels' => [], 'data' => []];
        }

        $all = Hasil::select('hasil_diabetes', 'hasil_hipertensi', 'hasil_jantung', 'hasil_stroke')->get();
        $counts = ['Diabetes' => 0, 'Hipertensi' => 0, 'Penyakit Jantung' => 0, 'Stroke' => 0];

        foreach ($all as $h) {
            $scores = [
                'Diabetes'         => (float) $h->hasil_diabetes,
                'Hipertensi'       => (float) $h->hasil_hipertensi,
                'Penyakit Jantung' => (float) $h->hasil_jantung,
                'Stroke'           => (float) $h->hasil_stroke,
            ];
            $top = array_key_first(array_filter($scores, fn($v) => $v === max($scores)));
            if ($top) $counts[$top]++;
        }

        return [
            'labels' => array_keys($counts),
            'data'   => array_values($counts),
        ];
    }

    private function getTrenResponden(): array
    {
        $days = [];
        $counts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $days[]   = $date->format('d M');
            $counts[] = Hasil::whereDate('created_at', $date->toDateString())->count();
        }

        return ['labels' => $days, 'data' => $counts];
    }
}
