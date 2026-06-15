<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — HealthRisk</title>
    @vite('resources/css/app.css')
    <style>
        /* Sidebar fixed — tidak ikut scroll */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            width: 224px;          /* w-56 */
            transition: width 0.25s ease;
            overflow: hidden;
            z-index: 30;
            display: flex;
            flex-direction: column;
        }
        #sidebar.collapsed { width: 56px; }   /* w-14 */

        /* Main area geser mengikuti lebar sidebar */
        #mainWrapper {
            margin-left: 224px;
            transition: margin-left 0.25s ease;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        #mainWrapper.expanded { margin-left: 56px; }

        /* Konten halaman bisa di-scroll */
        #pageContent {
            flex: 1;
            overflow-y: auto;
            min-height: 0;         /* kunci agar overflow-y bekerja di flexbox */
        }

        /* Sembunyikan teks saat collapsed */
        #sidebar.collapsed .nav-label    { display: none; }
        #sidebar.collapsed .brand-text   { display: none; }
        #sidebar.collapsed .section-sep  { display: none; }
        #sidebar.collapsed .footer-text  { display: none; }

        /* Tengahkan icon saat collapsed */
        #sidebar.collapsed .nav-link { justify-content: center; padding-left: 0; padding-right: 0; }
        #sidebar.collapsed .footer-actions { justify-content: center; gap: 4px; }
        #sidebar.collapsed .toggle-btn { transform: rotate(180deg); }
    </style>
</head>
<body class="bg-gray-100">

{{-- ── Sidebar ────────────────────────────────────────────────────────── --}}
<aside id="sidebar" class="bg-blue-700 text-white">

    {{-- Logo + toggle button --}}
    <div class="flex items-center justify-between px-4 py-4 border-b border-blue-600 shrink-0">
        <div class="brand-text overflow-hidden">
            <p class="font-bold text-sm whitespace-nowrap">HealthRisk</p>
            <p class="text-blue-300 text-xs whitespace-nowrap">Panel Admin</p>
        </div>
        {{-- Tombol collapse — panah ← --}}
        <button onclick="toggleSidebar()" title="Sembunyikan/tampilkan sidebar"
                class="toggle-btn w-6 h-6 flex items-center justify-center rounded-md
                       text-blue-300 hover:text-white hover:bg-blue-600 shrink-0
                       transition-all duration-250">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-2 py-3 space-y-0.5 text-sm overflow-y-auto">

        <a href="{{ route('admin.dashboard') }}" title="Dashboard"
           class="nav-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition
                  {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-600/60' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="nav-label whitespace-nowrap">Dashboard</span>
        </a>

        <a href="{{ route('admin.bobot.index') }}" title="Manajemen Bobot"
           class="nav-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition
                  {{ request()->routeIs('admin.bobot.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-600/60' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
            <span class="nav-label whitespace-nowrap">Manajemen Bobot</span>
        </a>

        <a href="{{ route('admin.hasil.index') }}" title="Data Hasil"
           class="nav-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition
                  {{ request()->routeIs('admin.hasil.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-600/60' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span class="nav-label whitespace-nowrap">Data Hasil</span>
        </a>

        <a href="{{ route('admin.activity.index') }}" title="Activity Log"
           class="nav-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition
                  {{ request()->routeIs('admin.activity.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-600/60' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="nav-label whitespace-nowrap">Activity Log</span>
        </a>

        @if(Auth::user()->role === 'superadmin')
        <div class="section-sep pt-3 pb-0.5 px-3">
            <p class="text-blue-400 text-xs uppercase tracking-wider whitespace-nowrap">Super Admin</p>
        </div>
        <a href="{{ route('admin.users.index') }}" title="Kelola Admin"
           class="nav-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition
                  {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 font-medium' : 'hover:bg-blue-600/60' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span class="nav-label whitespace-nowrap">Kelola Admin</span>
        </a>
        @endif

    </nav>

    {{-- Footer: avatar + nama + ganti pw + keluar --}}
    <div class="shrink-0 border-t border-blue-600 px-3 py-3">
        {{-- Info user --}}
        <div class="flex items-center gap-2 mb-2">
            <span class="w-7 h-7 bg-blue-500 rounded-full flex items-center justify-center
                         shrink-0 text-xs font-bold uppercase select-none">
                {{ mb_substr(Auth::user()->name, 0, 1) }}
            </span>
            <div class="footer-text min-w-0">
                <p class="text-blue-200 text-xs font-medium truncate whitespace-nowrap">{{ Auth::user()->name }}</p>
                <p class="text-blue-400 text-[10px] uppercase whitespace-nowrap">
                    {{ Auth::user()->role === 'superadmin' ? 'Super Admin' : 'Admin' }}
                </p>
            </div>
        </div>
        {{-- Aksi --}}
        <div class="footer-actions flex items-center gap-2 text-xs">
            <a href="{{ route('admin.profile.password') }}"
               class="footer-text text-blue-300 hover:text-white transition whitespace-nowrap">
                Ganti Password
            </a>
            <span class="footer-text text-blue-600 select-none">·</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="footer-text text-blue-300 hover:text-white transition whitespace-nowrap">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- ── Main wrapper ────────────────────────────────────────────────────── --}}
<div id="mainWrapper">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200 px-8 py-4 shrink-0">
        <h1 class="text-base font-semibold text-gray-700">@yield('title', 'Dashboard')</h1>
    </header>

    {{-- Konten — sini yang bisa di-scroll --}}
    <div id="pageContent" class="p-8">
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

</div>

{{-- ── Script toggle sidebar ──────────────────────────────────────────── --}}
<script>
const sidebar     = document.getElementById('sidebar');
const mainWrapper = document.getElementById('mainWrapper');
const STORE_KEY   = 'hrSidebarCollapsed';

function applySidebarState(collapsed) {
    if (collapsed) {
        sidebar.classList.add('collapsed');
        mainWrapper.classList.add('expanded');
    } else {
        sidebar.classList.remove('collapsed');
        mainWrapper.classList.remove('expanded');
    }
    localStorage.setItem(STORE_KEY, collapsed ? '1' : '0');
}

function toggleSidebar() {
    applySidebarState(!sidebar.classList.contains('collapsed'));
}

// Terapkan state tersimpan tanpa animasi saat load
sidebar.style.transition     = 'none';
mainWrapper.style.transition = 'none';
applySidebarState(localStorage.getItem(STORE_KEY) === '1');
requestAnimationFrame(() => {
    sidebar.style.transition     = '';
    mainWrapper.style.transition = '';
});
</script>

</body>
</html>
