@extends('layouts.admin')

@section('title', 'Data Hasil Pemeriksaan')

@section('content')

{{-- Toolbar: Hapus Semua + Hapus Terpilih + Export --}}
<div class="flex items-center justify-between mb-4">
    <div class="flex items-center gap-3">

        {{-- Hapus Terpilih --}}
        <form id="formSelected" method="POST" action="{{ route('admin.hasil.destroy-selected') }}">
            @csrf
            @method('DELETE')
            <div id="selectedIds"></div>
            <button type="button" id="btnHapusTerpilih" onclick="hapusTerpilih()"
                    disabled
                    class="px-4 py-2 text-sm rounded-lg border border-red-300 text-red-600
                           hover:bg-red-50 transition disabled:opacity-40 disabled:cursor-not-allowed">
                Hapus Terpilih
                <span id="selectedCount" class="ml-1 font-semibold"></span>
            </button>
        </form>

        {{-- Hapus Semua --}}
        <form id="formAll" method="POST" action="{{ route('admin.hasil.destroy-all') }}">
            @csrf
            @method('DELETE')
            <button type="button" onclick="hapusSemua()"
                    @if($hasilList->total() === 0) disabled @endif
                    class="px-4 py-2 text-sm rounded-lg bg-red-600 text-white
                           hover:bg-red-700 transition disabled:opacity-40 disabled:cursor-not-allowed">
                Hapus Semua Data
            </button>
        </form>

    </div>
    {{-- Export buttons --}}
    <div class="flex items-center gap-2">
        <span class="text-xs text-gray-400 mr-2">{{ $hasilList->total() }} total data</span>
        <a href="{{ route('admin.hasil.export-csv') }}"
           class="px-4 py-2 text-sm rounded-lg border border-green-300 text-green-700
                  hover:bg-green-50 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Export CSV
        </a>
        <a href="{{ route('admin.hasil.export-pdf') }}"
           class="px-4 py-2 text-sm rounded-lg border border-red-300 text-red-600
                  hover:bg-red-50 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            Export PDF
        </a>
    </div>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

    @if($hasilList->isEmpty())
        <p class="text-center text-gray-400 text-sm py-12">Belum ada data pemeriksaan.</p>
    @else
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3 w-10">
                        <input type="checkbox" id="checkAll" onchange="toggleAll(this)"
                               class="rounded border-gray-300 cursor-pointer">
                    </th>
                    <th class="text-left px-4 py-3">Nama Responden</th>
                    <th class="text-left px-4 py-3">Tanggal</th>
                    <th class="text-center px-3 py-3">Diabetes</th>
                    <th class="text-center px-3 py-3">Hipertensi</th>
                    <th class="text-center px-3 py-3">Jantung</th>
                    <th class="text-center px-3 py-3">Stroke</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($hasilList as $h)
                @php
                    $badge = [
                        'Rendah' => 'bg-green-100 text-green-700',
                        'Sedang' => 'bg-yellow-100 text-yellow-700',
                        'Tinggi' => 'bg-red-100 text-red-700',
                    ];
                    $kat = fn($p) => \App\Models\Hasil::kategori($p);
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-center">
                        <input type="checkbox" name="ids[]" value="{{ $h->id }}"
                               class="row-check rounded border-gray-300 cursor-pointer"
                               onchange="updateSelected()">
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $h->nama_responden ?: '—' }}
                    </td>
                    <td class="px-4 py-3 text-gray-400 text-xs whitespace-nowrap">
                        {{ $h->created_at?->format('d M Y, H:i') }}
                    </td>
                    @foreach(['hasil_diabetes','hasil_hipertensi','hasil_jantung','hasil_stroke'] as $col)
                    <td class="px-3 py-3 text-center">
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $badge[$kat($h->$col)] }}">
                            {{ number_format($h->$col, 1) }}%
                        </span>
                    </td>
                    @endforeach
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.hasil.show', $h->id) }}"
                           class="text-blue-600 hover:underline text-xs whitespace-nowrap">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $hasilList->links() }}
        </div>
    @endif
</div>

<script>
function toggleAll(master) {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = master.checked);
    updateSelected();
}

function updateSelected() {
    const checked = document.querySelectorAll('.row-check:checked');
    const btn     = document.getElementById('btnHapusTerpilih');
    const countEl = document.getElementById('selectedCount');

    btn.disabled      = checked.length === 0;
    countEl.textContent = checked.length > 0 ? `(${checked.length})` : '';

    // Sinkronkan checkAll
    const all = document.querySelectorAll('.row-check');
    document.getElementById('checkAll').indeterminate = checked.length > 0 && checked.length < all.length;
    document.getElementById('checkAll').checked = checked.length === all.length && all.length > 0;
}

function hapusTerpilih() {
    const checked = document.querySelectorAll('.row-check:checked');
    if (checked.length === 0) return;

    if (!confirm(`Hapus ${checked.length} data terpilih? Tindakan ini tidak dapat dibatalkan.`)) return;

    const container = document.getElementById('selectedIds');
    container.innerHTML = '';
    checked.forEach(cb => {
        const input = document.createElement('input');
        input.type  = 'hidden';
        input.name  = 'ids[]';
        input.value = cb.value;
        container.appendChild(input);
    });

    document.getElementById('formSelected').submit();
}

function hapusSemua() {
    const total = {{ $hasilList->total() }};
    if (!confirm(`Hapus SEMUA ${total} data hasil pemeriksaan? Tindakan ini tidak dapat dibatalkan.`)) return;
    document.getElementById('formAll').submit();
}
</script>

@endsection
