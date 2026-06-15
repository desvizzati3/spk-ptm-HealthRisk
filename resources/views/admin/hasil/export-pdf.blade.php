<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1f2937; margin: 0; padding: 16px; }
    h1 { font-size: 14px; font-weight: bold; margin: 0 0 2px 0; color: #1e40af; }
    .subtitle { font-size: 9px; color: #6b7280; margin: 0 0 12px 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th { background: #1e40af; color: #fff; padding: 5px 6px; text-align: left; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
    td { padding: 4px 6px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
    tr:nth-child(even) td { background: #f9fafb; }
    .badge { display: inline-block; padding: 1px 6px; border-radius: 999px; font-weight: bold; }
    .badge-rendah { background: #d1fae5; color: #065f46; }
    .badge-sedang { background: #fef9c3; color: #854d0e; }
    .badge-tinggi { background: #fee2e2; color: #991b1b; }
    .footer { margin-top: 12px; font-size: 8px; color: #9ca3af; text-align: right; }
    .text-center { text-align: center; }
</style>
</head>
<body>

<h1>HealthRisk — Data Hasil Pemeriksaan</h1>
<p class="subtitle">Dicetak: {{ now()->format('d M Y, H:i') }} &nbsp;|&nbsp; Total: {{ $hasilList->count() }} data</p>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nama Responden</th>
            <th>Tanggal</th>
            <th class="text-center">Diabetes</th>
            <th class="text-center">Hipertensi</th>
            <th class="text-center">Jantung</th>
            <th class="text-center">Stroke</th>
            <th>Risiko Tertinggi</th>
            <th class="text-center">Kategori</th>
        </tr>
    </thead>
    <tbody>
        @foreach($hasilList as $i => $h)
        @php
            $top = $h->ranking[0];
            $badgeClass = ['Rendah' => 'badge-rendah', 'Sedang' => 'badge-sedang', 'Tinggi' => 'badge-tinggi'];
        @endphp
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $h->nama_responden ?: 'Anonim' }}</td>
            <td>{{ $h->created_at?->format('d/m/Y') }}</td>
            <td class="text-center">{{ number_format($h->hasil_diabetes, 1) }}%</td>
            <td class="text-center">{{ number_format($h->hasil_hipertensi, 1) }}%</td>
            <td class="text-center">{{ number_format($h->hasil_jantung, 1) }}%</td>
            <td class="text-center">{{ number_format($h->hasil_stroke, 1) }}%</td>
            <td><strong>{{ $top['nama'] }}</strong> ({{ number_format($top['persen'], 1) }}%)</td>
            <td class="text-center">
                <span class="badge {{ $badgeClass[$top['kategori']] }}">{{ $top['kategori'] }}</span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<p class="footer">HealthRisk &mdash; Sistem Pendukung Keputusan Deteksi Risiko PTM &mdash; Fuzzy AHP</p>

</body>
</html>
