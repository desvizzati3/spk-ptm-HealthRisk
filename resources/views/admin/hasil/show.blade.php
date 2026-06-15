@extends('layouts.admin')

@section('title', 'Detail Hasil Pemeriksaan')

@section('content')

<a href="{{ route('admin.hasil.index') }}"
   class="text-sm text-blue-600 hover:underline mb-6 inline-block">&larr; Kembali ke Data Hasil</a>

@php
    $ranking = $hasil->ranking;
    $badge = [
        'Rendah' => 'bg-green-100 text-green-700 border-green-200',
        'Sedang' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
        'Tinggi' => 'bg-red-100 text-red-700 border-red-200',
    ];
    $barClass = ['Rendah'=>'bg-green-500','Sedang'=>'bg-yellow-400','Tinggi'=>'bg-red-500'];
    $label   = [1=>'Tidak pernah',2=>'Jarang',3=>'Kadang-kadang',4=>'Sering',5=>'Selalu'];
    $labelAF = [1=>'Selalu',2=>'Sering',3=>'Kadang-kadang',4=>'Jarang',5=>'Tidak pernah'];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Info responden --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Informasi Responden</h3>
        <dl class="space-y-3 text-sm">
            <div>
                <dt class="text-gray-400 text-xs mb-0.5">Nama Responden</dt>
                <dd class="font-medium text-gray-800">{{ $hasil->nama_responden ?: '(Anonim)' }}</dd>
            </div>
        </dl>
    </div>

    {{-- Jawaban kuesioner --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Jawaban Kuesioner</h3>
        <div class="space-y-2.5 text-sm">
            @php
                $jawabanAdmin = [
                    'Pola Makan'      => [$hasil->pola_makan,      $label[$hasil->pola_makan]],
                    'Aktivitas Fisik' => [$hasil->aktivitas_fisik, $labelAF[$hasil->aktivitas_fisik]],
                    'Merokok'         => [$hasil->merokok,         $label[$hasil->merokok]],
                    'Alkohol'         => [$hasil->alkohol,         $label[$hasil->alkohol]],
                ];
            @endphp
            @foreach($jawabanAdmin as $k => [$v, $l])
            <div class="flex justify-between py-2 border-b border-gray-50 last:border-0">
                <span class="text-gray-500">{{ $k }}</span>
                <span class="font-medium text-gray-800">{{ $v }} — {{ $l }}</span>
            </div>
            @endforeach
        </div>
    </div>

</div>

{{-- Ranking risiko --}}
<div class="mt-6 bg-white rounded-xl border border-gray-100 shadow-sm p-6">
    <h3 class="font-semibold text-gray-700 mb-5">Ranking Risiko Penyakit</h3>

    <div class="space-y-4">
        @foreach($ranking as $i => $item)
        <div>
            <div class="flex justify-between items-center mb-1.5 text-sm">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-gray-100 text-xs font-bold
                                 text-gray-500 flex items-center justify-center shrink-0">
                        {{ $i + 1 }}
                    </span>
                    <span class="font-medium text-gray-800">{{ $item['nama'] }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-semibold text-gray-800">
                        {{ number_format($item['persen'], 2) }}%
                    </span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full border {{ $badge[$item['kategori']] }}">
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

@endsection
