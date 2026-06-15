@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
<div class="text-center py-10">
    <h1 class="text-4xl font-bold text-gray-800 mb-3">Deteksi Risiko Penyakit Tidak Menular</h1>
    <p class="text-gray-500 max-w-xl mx-auto mb-8">
        Isi kuesioner gaya hidup singkat dan sistem akan menganalisis risiko penyakit
        menggunakan metode Fuzzy AHP.
    </p>
    <a href="{{ route('kuesioner') }}"
       class="inline-block bg-blue-600 text-white px-8 py-3 rounded-xl
              font-medium hover:bg-blue-700 transition shadow">
        Mulai Pemeriksaan
    </a>
</div>
@endsection
