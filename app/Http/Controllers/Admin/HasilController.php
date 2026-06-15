<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Hasil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HasilController extends Controller
{
    public function index()
    {
        $hasilList = Hasil::latest('created_at')->paginate(10);
        return view('admin.hasil.index', compact('hasilList'));
    }

    public function show(int $id)
    {
        $hasil = Hasil::findOrFail($id);
        return view('admin.hasil.show', compact('hasil'));
    }

    public function destroyAll()
    {
        $count = Hasil::count();
        Hasil::truncate();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'hapus_data',
            'detail'  => "Menghapus semua data hasil ({$count} data)",
        ]);

        return back()->with('success', "Semua {$count} data berhasil dihapus.");
    }

    public function destroySelected(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer|exists:hasil,id',
        ]);

        $count = count($request->ids);
        Hasil::whereIn('id', $request->ids)->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'hapus_data',
            'detail'  => "Menghapus {$count} data hasil (ID: " . implode(', ', $request->ids) . ")",
        ]);

        return back()->with('success', "{$count} data berhasil dihapus.");
    }

    public function exportCsv()
    {
        $hasilList = Hasil::latest('created_at')->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="data-hasil-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($hasilList) {
            $handle = fopen('php://output', 'w');
            // BOM untuk Excel UTF-8
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID', 'Nama Responden', 'Tanggal',
                'Pola Makan', 'Aktivitas Fisik', 'Merokok', 'Alkohol',
                'Diabetes (%)', 'Hipertensi (%)', 'Jantung (%)', 'Stroke (%)',
                'Risiko Tertinggi', 'Kategori',
            ]);

            $label = [1 => 'Tidak Pernah', 2 => 'Jarang', 3 => 'Kadang-kadang', 4 => 'Sering', 5 => 'Selalu'];

            foreach ($hasilList as $h) {
                $top = $h->ranking[0];
                fputcsv($handle, [
                    $h->id,
                    $h->nama_responden ?: 'Anonim',
                    $h->created_at?->format('d/m/Y H:i'),
                    ($h->pola_makan . ' - ' . ($label[$h->pola_makan] ?? '')),
                    ($h->aktivitas_fisik . ' - ' . ($label[$h->aktivitas_fisik] ?? '')),
                    ($h->merokok . ' - ' . ($label[$h->merokok] ?? '')),
                    ($h->alkohol . ' - ' . ($label[$h->alkohol] ?? '')),
                    number_format($h->hasil_diabetes, 2),
                    number_format($h->hasil_hipertensi, 2),
                    number_format($h->hasil_jantung, 2),
                    number_format($h->hasil_stroke, 2),
                    $top['nama'],
                    $top['kategori'],
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $hasilList = Hasil::latest('created_at')->get();
        $label = [1 => 'Tidak Pernah', 2 => 'Jarang', 3 => 'Kadang-kadang', 4 => 'Sering', 5 => 'Selalu'];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.hasil.export-pdf', compact('hasilList', 'label'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('data-hasil-' . now()->format('Y-m-d') . '.pdf');
    }
}
