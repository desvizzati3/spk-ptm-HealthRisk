@extends('layouts.admin')

@section('title', 'Manajemen Bobot')

@section('content')

@php
    $penyakitList = [
        'diabetes'   => 'Diabetes',
        'hipertensi' => 'Hipertensi',
        'jantung'    => 'Penyakit Jantung',
        'stroke'     => 'Stroke',
    ];
    $kriteriaList = [
        'pola_makan'      => 'Pola Makan',
        'aktivitas_fisik' => 'Aktivitas Fisik',
        'merokok'         => 'Merokok',
        'alkohol'         => 'Alkohol',
    ];
    // Tab aktif dari query string (setelah save) atau default 'diabetes'
    $activeTab = request('tab', 'diabetes');
    if (!array_key_exists($activeTab, $penyakitList)) $activeTab = 'diabetes';
@endphp

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

    {{-- Tab header --}}
    <div class="border-b border-gray-100 px-6 pt-5">
        <p class="text-xs text-gray-400 mb-3">Pilih penyakit untuk melihat dan mengedit bobotnya.
           Total bobot tiap penyakit harus = <strong>100%</strong>. Gunakan hingga 4 angka desimal (contoh: 58.5253).</p>

        <div class="flex gap-1" id="tabList">
            @foreach($penyakitList as $slug => $nama)
            <button type="button"
                    onclick="switchTab('{{ $slug }}')"
                    id="tab-btn-{{ $slug }}"
                    class="px-4 py-2 text-sm font-medium rounded-t-lg border border-b-0 transition
                           {{ $activeTab === $slug
                              ? 'bg-white border-gray-200 text-blue-600'
                              : 'bg-gray-50 border-transparent text-gray-500 hover:text-gray-700' }}">
                {{ $nama }}
            </button>
            @endforeach
        </div>
    </div>

    {{-- Tab content --}}
    @foreach($penyakitList as $slug => $namaPenyakit)
    @php
        $rows         = $bobots[$slug] ?? collect();
        $bobotByKrit  = $rows->keyBy('kriteria');
        $total        = $rows->sum('bobot');
        $valid        = abs($total - 100) <= 0.005;
    @endphp

    <div id="tab-{{ $slug }}" class="{{ $activeTab !== $slug ? 'hidden' : '' }}">

        {{-- Info error validasi backend --}}
        @if($errors->any() && old('_tab') === $slug)
            <div class="mx-6 mt-5 bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.bobot.update', $slug) }}"
              id="form-{{ $slug }}" class="p-6">
            @csrf
            @method('PUT')
            {{-- Dipakai untuk mengembalikan ke tab yang benar jika ada error backend --}}
            <input type="hidden" name="_tab" value="{{ $slug }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                @foreach($kriteriaList as $kriteriaSlug => $kriteriaLabel)
                @php
                    $nilaiBobot = old($kriteriaSlug, $bobotByKrit[$kriteriaSlug]->bobot ?? 0);
                @endphp
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ $kriteriaLabel }} (%)
                    </label>
                    <input type="number" name="{{ $kriteriaSlug }}"
                           value="{{ $nilaiBobot }}"
                           step="0.0001" min="0" max="100" required
                           oninput="hitungTotal('{{ $slug }}')"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                @endforeach
            </div>

            {{-- Indikator total realtime --}}
            <div id="totalBox-{{ $slug }}"
                 class="mb-5 px-4 py-3 rounded-lg border
                        {{ $valid ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50' }}">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">Total Bobot</span>
                    <span id="totalVal-{{ $slug }}"
                          class="font-bold {{ $valid ? 'text-green-700' : 'text-red-600' }}">
                        {{ number_format($total, 4) }}%
                    </span>
                </div>
                <p id="totalMsg-{{ $slug }}"
                   class="text-xs mt-0.5 {{ $valid ? 'text-green-600' : 'text-red-500' }}">
                    {{ $valid ? 'Total sudah tepat 100%.' : 'Sesuaikan bobot hingga totalnya 100%.' }}
                </p>
            </div>

            <div class="flex items-center justify-between">
                @if($rows->isNotEmpty() && $bobotByKrit->first()?->updated_at)
                    <p class="text-xs text-gray-400">
                        Terakhir diperbarui:
                        {{ \Carbon\Carbon::parse($bobotByKrit->first()->updated_at)->format('d M Y, H:i') }}
                    </p>
                @else
                    <span></span>
                @endif

                <button type="submit" id="submitBtn-{{ $slug }}"
                        class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-medium text-sm
                               hover:bg-blue-700 transition disabled:opacity-40 disabled:cursor-not-allowed"
                        {{ $valid ? '' : 'disabled' }}>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
    @endforeach

</div>

<script>
// Switch tab
function switchTab(slug) {
    const penyakit = ['diabetes', 'hipertensi', 'jantung', 'stroke'];
    penyakit.forEach(s => {
        document.getElementById('tab-' + s)?.classList.add('hidden');
        const btn = document.getElementById('tab-btn-' + s);
        if (btn) {
            btn.className = 'px-4 py-2 text-sm font-medium rounded-t-lg border border-b-0 transition ' +
                            'bg-gray-50 border-transparent text-gray-500 hover:text-gray-700';
        }
    });
    document.getElementById('tab-' + slug)?.classList.remove('hidden');
    const activeBtn = document.getElementById('tab-btn-' + slug);
    if (activeBtn) {
        activeBtn.className = 'px-4 py-2 text-sm font-medium rounded-t-lg border border-b-0 transition ' +
                              'bg-white border-gray-200 text-blue-600';
    }
}

// Hitung total bobot realtime
function hitungTotal(slug) {
    const fields = ['pola_makan', 'aktivitas_fisik', 'merokok', 'alkohol'];
    const form   = document.getElementById('form-' + slug);
    if (!form) return;

    const total = fields.reduce((sum, f) => {
        const el = form.querySelector(`[name="${f}"]`);
        return sum + (parseFloat(el?.value) || 0);
    }, 0);

    const box = document.getElementById('totalBox-' + slug);
    const val = document.getElementById('totalVal-' + slug);
    const msg = document.getElementById('totalMsg-' + slug);
    const btn = document.getElementById('submitBtn-' + slug);

    val.textContent = total.toFixed(4) + '%';

    if (Math.abs(total - 100) <= 0.005) {
        box.className = box.className.replace('border-red-200 bg-red-50', 'border-green-200 bg-green-50');
        val.className = val.className.replace('text-red-600', 'text-green-700');
        msg.className = msg.className.replace('text-red-500', 'text-green-600');
        msg.textContent = 'Total sudah tepat 100%.';
        if (btn) btn.disabled = false;
    } else {
        box.className = box.className.replace('border-green-200 bg-green-50', 'border-red-200 bg-red-50');
        val.className = val.className.replace('text-green-700', 'text-red-600');
        msg.className = msg.className.replace('text-green-600', 'text-red-500');
        const sisa = 100 - total;
        msg.textContent = sisa > 0
            ? `Kurang ${sisa.toFixed(2)}% lagi.`
            : `Kelebihan ${(-sisa).toFixed(2)}%. Kurangi salah satu nilai.`;
        if (btn) btn.disabled = true;
    }
}

// Init: hitung total untuk semua tab saat halaman dimuat
['diabetes', 'hipertensi', 'jantung', 'stroke'].forEach(hitungTotal);
</script>

@endsection
