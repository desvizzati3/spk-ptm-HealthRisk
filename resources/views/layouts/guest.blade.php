<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HealthRisk')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-linear-to-br from-blue-50 via-white to-indigo-50 min-h-screen">

    <nav class="bg-white/80 backdrop-blur border-b border-gray-100 sticky top-0 z-10">
        <div class="max-w-4xl mx-auto px-6 py-3 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-bold text-blue-600 text-base tracking-tight">
                HealthRisk
            </a>
            <span class="text-xs text-gray-400">Sistem Pendukung Keputusan</span>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    <footer class="text-center text-xs text-gray-400 py-8">
        HealthRisk &mdash; Deteksi Risiko Penyakit Tidak Menular Berbasis Fuzzy AHP
    </footer>

</body>
</html>
