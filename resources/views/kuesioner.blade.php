@extends('layouts.guest')

@section('title', 'Kuesioner Pola Hidup')

@section('content')

<style>
.slide-wrapper {
    position: relative;
    overflow: hidden;
    min-height: 340px;
}
.slide-panel {
    transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.35s ease;
    will-change: transform, opacity;
}
.slide-panel.enter-from-right {
    transform: translateX(100%);
    opacity: 0;
}
.slide-panel.enter-from-left {
    transform: translateX(-100%);
    opacity: 0;
}
.slide-panel.active {
    transform: translateX(0);
    opacity: 1;
}
.slide-panel.exit-to-left {
    transform: translateX(-100%);
    opacity: 0;
    position: absolute;
    top: 0; left: 0; right: 0;
}
.slide-panel.exit-to-right {
    transform: translateX(100%);
    opacity: 0;
    position: absolute;
    top: 0; left: 0; right: 0;
}
</style>

<div class="max-w-xl mx-auto">

    {{-- Header --}}
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Kuesioner Pola Hidup</h2>
        <p class="text-sm text-gray-400 mt-1">Jawab sesuai kebiasaan Anda dalam satu minggu terakhir.</p>
    </div>

    {{-- Card kuesioner --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

        {{-- Step: nama --}}
        <div id="step-nama">
            <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">Langkah awal</p>
            <h3 class="text-lg font-semibold text-gray-800 mb-5">
                Siapa nama Anda? <span class="text-gray-400 font-normal text-sm">(opsional)</span>
            </h3>
            <input type="text" id="namaInput" placeholder="Kosongkan jika tidak ingin mencantumkan"
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button onclick="startKuesioner()"
                    class="mt-5 w-full bg-blue-600 text-white py-3 rounded-xl font-medium
                           hover:bg-blue-700 transition text-sm">
                Lanjutkan
            </button>
        </div>

        {{-- Step: pertanyaan (tersembunyi awalnya) --}}
        <div id="step-soal" class="hidden">

            {{-- Progress bar --}}
            <div class="mb-6">
                <div class="flex justify-between text-xs text-gray-400 mb-1.5">
                    <span id="stepLabel">Pertanyaan 1 dari 4</span>
                    <span id="stepPct">25%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-1.5">
                    <div id="progressBar" class="bg-blue-500 h-1.5 rounded-full transition-all duration-500"
                         style="width:25%"></div>
                </div>
            </div>

            {{-- Slide wrapper --}}
            <div class="slide-wrapper">
                <div id="slidePanel" class="slide-panel active">
                    {{-- Soal --}}
                    <h3 id="soalText" class="text-base font-semibold text-gray-800 mb-5 min-h-12"></h3>
                    {{-- Pilihan (Likert 1–5) --}}
                    <div id="opsiContainer" class="space-y-2.5"></div>
                </div>
            </div>

            {{-- Navigasi --}}
            <div id="navButtons" class="mt-6 flex items-center justify-between gap-3">
                <button id="btnKembali" onclick="kembali()"
                        class="flex-1 py-3 rounded-xl border border-gray-200 text-sm font-medium
                               text-gray-600 hover:bg-gray-50 transition hidden">
                    &larr; Kembali
                </button>
                <button id="btnSelanjutnya" onclick="selanjutnya()"
                        disabled
                        class="flex-1 py-3 rounded-xl bg-blue-600 text-white text-sm font-medium
                               hover:bg-blue-700 transition disabled:opacity-40 disabled:cursor-not-allowed">
                    Selanjutnya &rarr;
                </button>
                <button id="btnLihatHasil" onclick="submitForm()"
                        class="flex-1 py-3 rounded-xl bg-green-600 text-white text-sm font-medium
                               hover:bg-green-700 transition hidden">
                    Lihat Hasil
                </button>
            </div>
        </div>

    </div>

    {{-- Keterangan skala (diperbarui dinamis via JS sesuai pertanyaan aktif) --}}
    <div id="keteranganBox" class="mt-4 bg-white/60 rounded-xl border border-gray-100 px-5 py-3 hidden">
        <p class="text-xs text-gray-500 font-medium mb-2 text-center">Keterangan Skala Likert</p>
        <div id="keteranganList" class="grid grid-cols-1 gap-1 text-xs text-gray-500"></div>
    </div>

</div>

{{-- Hidden form untuk submit --}}
<form id="finalForm" method="POST" action="{{ route('kuesioner.store') }}">
    @csrf
    <input type="hidden" name="nama_responden">
    <input type="hidden" name="pola_makan">
    <input type="hidden" name="aktivitas_fisik">
    <input type="hidden" name="merokok">
    <input type="hidden" name="alkohol">
</form>

<script>
// Skala default: 1 = paling tidak berisiko, 5 = paling berisiko
const pilihanDefault = [
    { value: 1, label: 'Tidak Pernah',  desc: 'Hampir tidak pernah melakukan' },
    { value: 2, label: 'Jarang',         desc: 'Sesekali, tidak rutin' },
    { value: 3, label: 'Kadang-kadang',  desc: 'Beberapa kali dalam seminggu' },
    { value: 4, label: 'Sering',         desc: 'Hampir setiap hari' },
    { value: 5, label: 'Selalu',         desc: 'Setiap hari tanpa terkecuali' },
];

// Untuk Aktivitas Fisik: 1 = Selalu olahraga (paling tidak berisiko), 5 = Tidak Pernah (paling berisiko)
const pilihanAF = [
    { value: 1, label: 'Selalu',        desc: 'Setiap hari tanpa terkecuali' },
    { value: 2, label: 'Sering',        desc: 'Hampir setiap hari' },
    { value: 3, label: 'Kadang-kadang', desc: 'Beberapa kali dalam seminggu' },
    { value: 4, label: 'Jarang',        desc: 'Sesekali, tidak rutin' },
    { value: 5, label: 'Tidak Pernah',  desc: 'Hampir tidak pernah melakukan' },
];

const pertanyaan = [
    { name: 'pola_makan',      text: 'Seberapa sering Anda mengonsumsi makanan tinggi gula, garam, atau lemak?' },
    { name: 'aktivitas_fisik', text: 'Seberapa sering Anda melakukan aktivitas fisik (olahraga, jalan kaki, dll)?', pilihan: pilihanAF },
    { name: 'merokok',         text: 'Seberapa sering Anda merokok?' },
    { name: 'alkohol',         text: 'Seberapa sering Anda mengonsumsi minuman beralkohol?' },
];

let soalKe  = 0;
let jawaban = {};
let nama    = '';

function startKuesioner() {
    nama = document.getElementById('namaInput').value.trim();
    document.getElementById('step-nama').classList.add('hidden');
    document.getElementById('step-soal').classList.remove('hidden');
    tampilSoal();
}

function tampilSoal() {
    const soal          = pertanyaan[soalKe];
    const currentPilihan = soal.pilihan || pilihanDefault;
    const pct           = Math.round(((soalKe + 1) / pertanyaan.length) * 100);

    document.getElementById('soalText').textContent  = soal.text;
    document.getElementById('stepLabel').textContent = `Pertanyaan ${soalKe + 1} dari ${pertanyaan.length}`;
    document.getElementById('stepPct').textContent   = pct + '%';
    document.getElementById('progressBar').style.width = pct + '%';

    const container = document.getElementById('opsiContainer');
    container.innerHTML = '';

    currentPilihan.forEach(p => {
        const isSelected = jawaban[soal.name] === p.value;
        const btn = document.createElement('button');
        btn.type  = 'button';
        btn.className =
            'w-full text-left px-4 py-3 rounded-xl border text-sm flex items-center gap-3 transition ' +
            (isSelected
                ? 'border-blue-500 bg-blue-50'
                : 'border-gray-200 hover:border-blue-400 hover:bg-blue-50');

        btn.innerHTML =
            `<span class="w-7 h-7 shrink-0 rounded-full border-2 flex items-center justify-center text-xs font-bold
                          ${isSelected ? 'border-blue-500 bg-blue-500 text-white' : 'border-gray-300 text-gray-500'}">${p.value}</span>
             <span class="flex flex-col">
                 <span class="font-medium text-gray-800">${p.label}</span>
                 <span class="text-xs text-gray-400 font-normal">${p.desc}</span>
             </span>`;

        btn.addEventListener('click', () => pilihJawaban(soal.name, p.value, currentPilihan));
        container.appendChild(btn);
    });

    updateKeterangan(currentPilihan);
    updateNavButtons();
}

function updateKeterangan(currentPilihan) {
    const box  = document.getElementById('keteranganBox');
    const list = document.getElementById('keteranganList');
    if (!box || !list) return;
    box.classList.remove('hidden');
    list.innerHTML = '';
    currentPilihan.forEach(p => {
        const div = document.createElement('div');
        div.className = 'flex gap-2';
        div.innerHTML = `<span class="font-semibold text-gray-700 w-28 shrink-0">${p.value} — ${p.label}</span><span>${p.desc}</span>`;
        list.appendChild(div);
    });
}

function pilihJawaban(name, value, currentPilihan) {
    jawaban[name] = value;

    // Update visual
    const container = document.getElementById('opsiContainer');
    const buttons   = container.querySelectorAll('button');
    buttons.forEach((btn, idx) => {
        const p = currentPilihan[idx];
        const isSelected = p.value === value;
        btn.className =
            'w-full text-left px-4 py-3 rounded-xl border text-sm flex items-center gap-3 transition ' +
            (isSelected ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-400 hover:bg-blue-50');
        const circle = btn.querySelector('span:first-child');
        circle.className = `w-7 h-7 shrink-0 rounded-full border-2 flex items-center justify-center text-xs font-bold
            ${isSelected ? 'border-blue-500 bg-blue-500 text-white' : 'border-gray-300 text-gray-500'}`;
    });

    updateNavButtons();
}

function updateNavButtons() {
    const soal        = pertanyaan[soalKe];
    const hasAnswer   = jawaban[soal.name] !== undefined;
    const isFirst     = soalKe === 0;
    const isLast      = soalKe === pertanyaan.length - 1;

    const btnKembali     = document.getElementById('btnKembali');
    const btnSelanjutnya = document.getElementById('btnSelanjutnya');
    const btnLihatHasil  = document.getElementById('btnLihatHasil');

    // Kembali: tampil jika bukan pertanyaan pertama
    btnKembali.classList.toggle('hidden', isFirst);

    if (isLast) {
        btnSelanjutnya.classList.add('hidden');
        btnLihatHasil.classList.remove('hidden');
        // Disable Lihat Hasil jika belum jawab
        btnLihatHasil.disabled = !hasAnswer;
        btnLihatHasil.classList.toggle('opacity-40', !hasAnswer);
        btnLihatHasil.classList.toggle('cursor-not-allowed', !hasAnswer);
    } else {
        btnSelanjutnya.classList.remove('hidden');
        btnLihatHasil.classList.add('hidden');
        btnSelanjutnya.disabled = !hasAnswer;
    }
}

function animate(direction, callback) {
    const panel = document.getElementById('slidePanel');
    const exitClass  = direction === 'next' ? 'exit-to-left'    : 'exit-to-right';
    const enterClass = direction === 'next' ? 'enter-from-right' : 'enter-from-left';

    panel.classList.remove('active');
    panel.classList.add(exitClass);

    setTimeout(() => {
        panel.classList.remove(exitClass);
        panel.classList.add(enterClass);
        callback();
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                panel.classList.remove(enterClass);
                panel.classList.add('active');
            });
        });
    }, 180);
}

function selanjutnya() {
    const soal = pertanyaan[soalKe];
    if (jawaban[soal.name] === undefined) return;
    if (soalKe >= pertanyaan.length - 1) return;

    animate('next', () => {
        soalKe++;
        tampilSoal();
    });
}

function kembali() {
    if (soalKe <= 0) return;

    animate('back', () => {
        soalKe--;
        tampilSoal();
    });
}

function submitForm() {
    const soal = pertanyaan[soalKe];
    if (jawaban[soal.name] === undefined) return;

    const form = document.getElementById('finalForm');
    form.querySelector('[name="nama_responden"]').value = nama;
    for (const key in jawaban) {
        form.querySelector(`[name="${key}"]`).value = jawaban[key];
    }
    form.submit();
}
</script>

@endsection
