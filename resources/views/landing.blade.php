<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthRisk — Deteksi Dini Risiko Penyakit Tidak Menular</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-gray-800">

{{-- ══ NAVBAR ══════════════════════════════════════════════════════════ --}}
<nav class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-100 shadow-sm">
    <div class="max-w-6xl mx-auto px-6 py-3 flex items-center justify-between">
        <span class="font-bold text-blue-600 text-lg tracking-tight">HealthRisk</span>
        <a href="{{ route('kuesioner') }}"
           class="bg-blue-600 text-white text-sm px-5 py-2 rounded-full
                  hover:bg-blue-700 transition font-medium">
            Mulai Pemeriksaan
        </a>
    </div>
</nav>

{{-- ══ SECTION 1: HERO ═════════════════════════════════════════════════ --}}
<section class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-700 text-white py-24 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <div class="inline-block bg-white/20 text-white text-xs font-semibold px-4 py-1.5 rounded-full mb-6 tracking-wider uppercase">
            Sistem Pendukung Keputusan
        </div>
        <h1 class="text-5xl md:text-6xl font-extrabold mb-5 leading-tight">
            Health<span class="text-blue-200">Risk</span>
        </h1>
        <p class="text-xl md:text-2xl text-blue-100 max-w-2xl mx-auto mb-10 leading-relaxed">
            Deteksi Dini Risiko Penyakit Tidak Menular Berdasarkan Pola Hidupmu
        </p>
        <a href="{{ route('kuesioner') }}"
           class="inline-block bg-white text-blue-700 font-bold text-base px-10 py-4 rounded-2xl
                  hover:bg-blue-50 transition shadow-lg shadow-blue-900/30">
            Mulai Pemeriksaan Sekarang &rarr;
        </a>
        <p class="mt-5 text-blue-200 text-sm">Gratis &bull; Tanpa registrasi &bull; Hanya 4 pertanyaan</p>
    </div>
</section>

{{-- ══ SECTION 2: TENTANG SISTEM ══════════════════════════════════════ --}}
<section class="py-20 px-6 bg-gray-50">
    <div class="max-w-3xl mx-auto text-center">
        <p class="text-xs font-semibold text-blue-600 uppercase tracking-widest mb-3">Tentang Sistem</p>
        <h2 class="text-3xl font-bold text-gray-800 mb-5">Apa itu HealthRisk?</h2>
        <p class="text-gray-600 text-lg leading-relaxed">
            HealthRisk adalah alat bantu <strong>deteksi dini risiko Penyakit Tidak Menular (PTM)</strong>
            berbasis gaya hidup. Sistem ini menggunakan metode <strong>Fuzzy AHP</strong> (Analytic Hierarchy
            Process) untuk menghitung dan meranking risiko empat penyakit utama berdasarkan jawaban
            kuesioner singkat Anda.
        </p>
        <p class="text-gray-500 text-base mt-4">
            HealthRisk <strong>bukan</strong> alat diagnosis medis. Hasil yang ditampilkan merupakan
            estimasi risiko berdasarkan pola hidup dan dimaksudkan sebagai panduan awal untuk
            meningkatkan kesadaran kesehatan.
        </p>
    </div>
</section>

{{-- ══ SECTION 3: PENYAKIT YANG DIDETEKSI ════════════════════════════ --}}
<section class="py-20 px-6 bg-white">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-xs font-semibold text-blue-600 uppercase tracking-widest mb-3">Deteksi Risiko</p>
            <h2 class="text-3xl font-bold text-gray-800">Penyakit yang Dideteksi</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Diabetes Melitus</h3>
                <p class="text-gray-500 text-sm">
                    Gangguan metabolisme yang menyebabkan kadar gula darah tinggi akibat pola makan
                    dan kurangnya aktivitas fisik.
                </p>
            </div>

            <div class="bg-red-50 border border-red-100 rounded-2xl p-6 hover:shadow-md transition">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Hipertensi</h3>
                <p class="text-gray-500 text-sm">
                    Tekanan darah tinggi yang dapat merusak pembuluh darah, sering dipicu oleh
                    pola makan tinggi garam dan stres.
                </p>
            </div>

            <div class="bg-orange-50 border border-orange-100 rounded-2xl p-6 hover:shadow-md transition">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Penyakit Jantung Koroner</h3>
                <p class="text-gray-500 text-sm">
                    Penyempitan pembuluh darah jantung akibat penumpukan plak, diperburuk oleh
                    merokok dan pola hidup tidak sehat.
                </p>
            </div>

            <div class="bg-purple-50 border border-purple-100 rounded-2xl p-6 hover:shadow-md transition">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Stroke</h3>
                <p class="text-gray-500 text-sm">
                    Gangguan pasokan darah ke otak yang dapat menyebabkan kelumpuhan, terkait erat
                    dengan hipertensi dan gaya hidup.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- ══ SECTION 4: CARA PENGGUNAAN ════════════════════════════════════ --}}
<section class="py-20 px-6 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-xs font-semibold text-blue-600 uppercase tracking-widest mb-3">Cara Kerja</p>
            <h2 class="text-3xl font-bold text-gray-800">3 Langkah Mudah</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="text-center">
                <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center
                            text-2xl font-extrabold mx-auto mb-5 shadow-lg shadow-blue-200">1</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">Isi Kuesioner</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Jawab 4 pertanyaan singkat tentang pola makan, aktivitas fisik, kebiasaan merokok,
                    dan konsumsi alkohol Anda.
                </p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-indigo-600 text-white rounded-2xl flex items-center justify-center
                            text-2xl font-extrabold mx-auto mb-5 shadow-lg shadow-indigo-200">2</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">Sistem Analisis</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Algoritma Fuzzy AHP menghitung dan membobot setiap faktor risiko secara otomatis
                    untuk menghasilkan skor risiko per penyakit.
                </p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-purple-600 text-white rounded-2xl flex items-center justify-center
                            text-2xl font-extrabold mx-auto mb-5 shadow-lg shadow-purple-200">3</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">Lihat Hasil</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Dapatkan hasil ranking risiko lengkap untuk 4 penyakit dengan kategori Rendah,
                    Sedang, atau Tinggi beserta persentasenya.
                </p>
            </div>

        </div>

        <div class="text-center mt-12">
            <a href="{{ route('kuesioner') }}"
               class="inline-block bg-blue-600 text-white font-bold text-base px-10 py-4 rounded-2xl
                      hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                Coba Sekarang — Gratis
            </a>
        </div>
    </div>
</section>

{{-- ══ SECTION 5: DISCLAIMER ══════════════════════════════════════════ --}}
<section class="py-16 px-6 bg-amber-50 border-t border-amber-100">
    <div class="max-w-3xl mx-auto text-center">
        <div class="text-3xl mb-4">⚠️</div>
        <h3 class="font-bold text-amber-800 text-lg mb-3">Perhatian Penting</h3>
        <p class="text-amber-700 leading-relaxed">
            Sistem ini <strong>tidak menggantikan diagnosis medis profesional</strong>. Hasil yang
            ditampilkan hanya bersifat estimasi risiko berdasarkan pola hidup dan dirancang untuk
            meningkatkan kesadaran terhadap faktor risiko PTM. Untuk pemeriksaan dan diagnosis resmi,
            selalu konsultasikan ke dokter atau tenaga kesehatan terdekat.
        </p>
    </div>
</section>

{{-- ══ SECTION 6: FOOTER ══════════════════════════════════════════════ --}}
<footer class="bg-gray-900 text-gray-400 py-10 px-6">
    <div class="max-w-4xl mx-auto text-center space-y-2">
        <p class="text-white font-bold text-lg">HealthRisk</p>
        <p class="text-sm">Sistem Pendukung Keputusan Deteksi Risiko Penyakit Tidak Menular</p>
        <p class="text-sm">Berbasis Metode Fuzzy AHP</p>
        <div class="pt-4 border-t border-gray-700 mt-4">
            <p class="text-xs text-gray-500">
                &copy; {{ date('Y') }} &mdash; Universitas &mdash; Semua hak dilindungi
            </p>
        </div>
    </div>
</footer>

</body>
</html>
