@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- ── 4 Cards Statistik ───────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    {{-- Total Responden --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs text-gray-400 mb-2 uppercase tracking-wider">Total Responden</p>
        <p class="text-4xl font-extrabold text-blue-600">{{ $totalResponden }}</p>
        <p class="text-xs text-gray-400 mt-1">semua waktu</p>
    </div>

    {{-- Responden Hari Ini --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs text-gray-400 mb-2 uppercase tracking-wider">Hari Ini</p>
        <p class="text-4xl font-extrabold text-indigo-600">{{ $respondenHariIni }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ now()->format('d M Y') }}</p>
    </div>

    {{-- Penyakit Risiko Tertinggi --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs text-gray-400 mb-2 uppercase tracking-wider">Risiko Tertinggi</p>
        <p class="text-xl font-extrabold text-red-500 leading-tight mt-1">{{ $topPenyakit }}</p>
        <p class="text-xs text-gray-400 mt-1">paling sering di ranking 1</p>
    </div>

    {{-- Rata-rata Persentase Risiko --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs text-gray-400 mb-2 uppercase tracking-wider">Rata-rata Risiko</p>
        <p class="text-4xl font-extrabold text-amber-500">{{ number_format($avgRisiko, 1) }}%</p>
        <p class="text-xs text-gray-400 mt-1">keseluruhan responden</p>
    </div>

</div>

{{-- ── Charts ──────────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-8">

    {{-- Bar Chart: Distribusi Kategori per Penyakit --}}
    <div class="xl:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4 text-sm">Distribusi Kategori Risiko per Penyakit</h3>
        <canvas id="chartBar" height="200"></canvas>
    </div>

    {{-- Donut Chart: Distribusi Penyakit Ranking 1 --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4 text-sm">Distribusi Penyakit Ranking 1</h3>
        <div class="flex items-center justify-center" style="height:220px">
            <canvas id="chartDonut"></canvas>
        </div>
    </div>

</div>

{{-- Line Chart: Tren Responden --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-8">
    <h3 class="font-semibold text-gray-700 mb-4 text-sm">Tren Responden 7 Hari Terakhir</h3>
    <canvas id="chartLine" height="80"></canvas>
</div>

{{-- ── Tabel 10 Hasil Terbaru ──────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-700">10 Hasil Terbaru</h3>
        <a href="{{ route('admin.hasil.index') }}"
           class="text-xs text-blue-600 hover:underline">Lihat semua &rarr;</a>
    </div>

    @if($hasilTerbaru->isEmpty())
        <p class="text-center text-gray-400 text-sm py-10">Belum ada data.</p>
    @else
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="text-left px-6 py-3">Nama Responden</th>
                    <th class="text-left px-6 py-3">Tanggal</th>
                    <th class="text-center px-4 py-3">Risiko Tertinggi</th>
                    <th class="text-center px-4 py-3">Persentase</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($hasilTerbaru as $h)
                @php
                    $top   = $h->ranking[0];
                    $badge = ['Rendah'=>'bg-green-100 text-green-700',
                              'Sedang'=>'bg-yellow-100 text-yellow-700',
                              'Tinggi'=>'bg-red-100 text-red-700'];
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3 font-medium text-gray-800">
                        {{ $h->nama_responden ?: '—' }}
                    </td>
                    <td class="px-6 py-3 text-gray-500 text-xs">
                        {{ $h->created_at?->format('d M Y, H:i') }}
                    </td>
                    <td class="px-4 py-3 text-center text-gray-700">{{ $top['nama'] }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                     {{ $badge[$top['kategori']] }}">
                            {{ number_format($top['persen'], 1) }}% — {{ $top['kategori'] }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.hasil.show', $h->id) }}"
                           class="text-blue-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const distribusi = @json($distribusiKategori);
const ranking1   = @json($distribusiRanking1);
const tren       = @json($trenResponden);

// ── Bar Chart ────────────────────────────────────────────────────────────
new Chart(document.getElementById('chartBar'), {
    type: 'bar',
    data: {
        labels: distribusi.labels,
        datasets: [
            {
                label: 'Rendah',
                data: distribusi.rendah,
                backgroundColor: 'rgba(34,197,94,0.7)',
                borderRadius: 5,
            },
            {
                label: 'Sedang',
                data: distribusi.sedang,
                backgroundColor: 'rgba(234,179,8,0.7)',
                borderRadius: 5,
            },
            {
                label: 'Tinggi',
                data: distribusi.tinggi,
                backgroundColor: 'rgba(239,68,68,0.7)',
                borderRadius: 5,
            },
        ],
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { stepSize: 1 } },
        },
    },
});

// ── Donut Chart ──────────────────────────────────────────────────────────
new Chart(document.getElementById('chartDonut'), {
    type: 'doughnut',
    data: {
        labels: ranking1.labels,
        datasets: [{
            data: ranking1.data,
            backgroundColor: [
                'rgba(59,130,246,0.8)',
                'rgba(239,68,68,0.8)',
                'rgba(249,115,22,0.8)',
                'rgba(139,92,246,0.8)',
            ],
            borderWidth: 2,
            borderColor: '#fff',
        }],
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 } } },
        },
    },
});

// ── Line Chart ───────────────────────────────────────────────────────────
new Chart(document.getElementById('chartLine'), {
    type: 'line',
    data: {
        labels: tren.labels,
        datasets: [{
            label: 'Jumlah Responden',
            data: tren.data,
            borderColor: 'rgba(59,130,246,1)',
            backgroundColor: 'rgba(59,130,246,0.08)',
            borderWidth: 2,
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: 'rgba(59,130,246,1)',
        }],
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { stepSize: 1 } },
        },
    },
});
</script>

@endsection
