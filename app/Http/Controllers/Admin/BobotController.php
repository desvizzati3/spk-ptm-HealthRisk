<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Bobot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BobotController extends Controller
{
    public function index()
    {
        $bobots = Bobot::orderBy('penyakit')->orderBy('kriteria')->get()
                       ->groupBy('penyakit');

        return view('admin.bobot.index', compact('bobots'));
    }

    public function update(Request $request, string $penyakit)
    {
        $penyakitValid = ['diabetes', 'hipertensi', 'jantung', 'stroke'];
        if (!in_array($penyakit, $penyakitValid)) {
            abort(404);
        }

        $request->validate([
            'pola_makan'      => 'required|numeric|min:0|max:100',
            'aktivitas_fisik' => 'required|numeric|min:0|max:100',
            'merokok'         => 'required|numeric|min:0|max:100',
            'alkohol'         => 'required|numeric|min:0|max:100',
        ]);

        $total = $request->pola_makan + $request->aktivitas_fisik
               + $request->merokok   + $request->alkohol;

        if (abs($total - 100) > 0.005) {
            return back()
                ->withInput()
                ->withErrors(['total' => "Total bobot harus 100%. Saat ini: " . number_format($total, 4) . "%"]);
        }

        $kriteriaList = ['pola_makan', 'aktivitas_fisik', 'merokok', 'alkohol'];
        $changes      = [];

        foreach ($kriteriaList as $kriteria) {
            $row = Bobot::where('penyakit', $penyakit)->where('kriteria', $kriteria)->first();
            if ($row) {
                $oldVal = (float) $row->bobot;
                $newVal = (float) $request->$kriteria;
                if (abs($oldVal - $newVal) > 0.0001) {
                    $changes[] = ucwords(str_replace('_', ' ', $kriteria))
                               . ': ' . number_format($oldVal, 4) . '% → ' . number_format($newVal, 4) . '%';
                }
                $row->update(['bobot' => $newVal, 'updated_at' => now()]);
            }
        }

        if (!empty($changes)) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'update_bobot',
                'detail'  => ucfirst($penyakit) . ' — ' . implode(', ', $changes),
            ]);
        }

        return redirect()
            ->route('admin.bobot.index', ['tab' => $penyakit])
            ->with('success', 'Bobot ' . ucfirst($penyakit) . ' berhasil diperbarui.');
    }
}
