@extends('layouts.guest')

@section('title', 'Hasil Analisis Risiko')

@section('content')

@php
    $ranking = $hasil->ranking;
    $top     = $ranking[0];

    $badgeClass = [
        'Rendah' => 'bg-green-100 text-green-700 border-green-200',
        'Sedang' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
        'Tinggi' => 'bg-red-100 text-red-700 border-red-200',
    ];
    $barClass = [
        'Rendah' => 'bg-green-500',
        'Sedang' => 'bg-yellow-400',
        'Tinggi' => 'bg-red-500',
    ];
@endphp

<div class="max-w-xl mx-auto space-y-5">

    {{-- Warning box --}}
    <div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4 text-sm text-amber-800">
        ⚠️ <strong>Perhatian:</strong> Hasil ini hanya merupakan prediksi risiko berdasarkan pola hidup
        dan <strong>BUKAN diagnosis medis</strong>. Untuk pemeriksaan dan diagnosis resmi, tetap
        konsultasikan ke dokter atau tenaga kesehatan terdekat.
    </div>

    {{-- Sambutan --}}
    @if($hasil->nama_responden)
        <p class="text-center text-gray-500 text-sm">
            Hasil pemeriksaan untuk <strong class="text-gray-700">{{ $hasil->nama_responden }}</strong>
        </p>
    @endif

    {{-- Card: risiko tertinggi --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center">
        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Risiko Tertinggi</p>
        <h2 class="text-3xl font-bold text-gray-800 mb-3">{{ $top['nama'] }}</h2>

        <span class="inline-flex items-center px-4 py-1.5 rounded-full border text-sm font-semibold
                     {{ $badgeClass[$top['kategori']] }}">
            Risiko {{ $top['kategori'] }}
        </span>

        <div class="mt-5">
            <span class="text-5xl font-bold
                {{ $top['kategori'] === 'Tinggi' ? 'text-red-500' :
                   ($top['kategori'] === 'Sedang' ? 'text-yellow-500' : 'text-green-500') }}">
                {{ number_format($top['persen'], 1) }}%
            </span>
            <p class="text-xs text-gray-400 mt-1">persentase risiko</p>
        </div>
    </div>

    {{-- Card: ranking semua penyakit --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-5">Ranking Risiko Semua Penyakit</h3>

        <div class="space-y-5">
            @foreach($ranking as $i => $item)
            <div>
                <div class="flex justify-between items-center mb-1.5 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-xs font-bold
                                     text-gray-500 flex items-center justify-center shrink-0">
                            {{ $i + 1 }}
                        </span>
                        <span class="font-medium text-gray-700">{{ $item['nama'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-gray-800">
                            {{ number_format($item['persen'], 1) }}%
                        </span>
                        <span class="text-xs px-2 py-0.5 rounded-full border
                                     {{ $badgeClass[$item['kategori']] }}">
                            {{ $item['kategori'] }}
                        </span>
                    </div>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="h-2 rounded-full {{ $barClass[$item['kategori']] }}"
                         style="width: {{ $item['persen'] }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Card: jawaban kuesioner --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-3">Jawaban Anda</h3>
        @php
            $label   = [1=>'Tidak pernah',2=>'Jarang',3=>'Kadang-kadang',4=>'Sering',5=>'Selalu'];
            // AF memakai skala terbalik: 1=Selalu olahraga (tidak berisiko), 5=Tidak Pernah
            $labelAF = [1=>'Selalu',2=>'Sering',3=>'Kadang-kadang',4=>'Jarang',5=>'Tidak pernah'];
            $jawaban = [
                'Pola Makan'      => [$hasil->pola_makan,      $label[$hasil->pola_makan]],
                'Aktivitas Fisik' => [$hasil->aktivitas_fisik, $labelAF[$hasil->aktivitas_fisik]],
                'Merokok'         => [$hasil->merokok,         $label[$hasil->merokok]],
                'Alkohol'         => [$hasil->alkohol,         $label[$hasil->alkohol]],
            ];
        @endphp
        <div class="grid grid-cols-2 gap-3 text-sm">
            @foreach($jawaban as $k => [$v, $l])
            <div class="bg-gray-50 rounded-lg px-4 py-3">
                <p class="text-xs text-gray-400 mb-0.5">{{ $k }}</p>
                <p class="font-medium text-gray-700">{{ $v }} — {{ $l }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Aksi --}}
    <div class="pb-4">
        <a href="{{ route('kuesioner') }}"
           class="block text-center bg-blue-600 text-white py-3 rounded-xl
                  font-medium hover:bg-blue-700 transition text-sm">
            Periksa Ulang
        </a>
    </div>

</div>

@endsection
