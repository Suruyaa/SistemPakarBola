@extends('layouts.app')

@section('title', 'Tutorial & Teori Sistem Pakar — FootballExpert Pro')

@section('content')
<div class="min-h-screen bg-slate-50 text-slate-900 p-4 sm:p-8">
    <div class="max-w-5xl mx-auto space-y-10">

        <div class="border-b border-slate-200 pb-8 text-center sm:text-left">
            <div class="inline-flex items-center gap-2 bg-emerald-100 border border-emerald-300 text-emerald-800 px-3 py-1 rounded-full text-xs font-bold mb-3">
                <span>📖</span> Panduan &amp; Teori Sistem Pakar
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight">
                Bagaimana Sistem Pakar Menilai Posisi &amp; Menghitung Poin Anda?
            </h1>
            <p class="text-slate-600 text-sm sm:text-base mt-3 max-w-3xl leading-relaxed">
                Halaman ini menjelaskan secara transparan alur kerja sistem pakar sepak bola, dari mengapa tes fisik/teknik diubah ke skala 1–99, bagaimana aturan Certainty Factor digabungkan, hingga terbentuknya kartu OVR ala EA Sports FC.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200/90 shadow-xs p-5 rounded-2xl hover:border-emerald-400 hover:shadow-md transition-all">
                <span class="text-xs font-mono font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded border border-emerald-200">LANGKAH 1</span>
                <h3 class="text-base font-bold text-slate-900 mt-3">Tes Nyata Atlet</h3>
                <p class="text-xs text-slate-600 mt-1">17 indikator tes fisik (detik/meter) &amp; penilaian pelatih (1–10).</p>
            </div>
            <div class="bg-white border border-slate-200/90 shadow-xs p-5 rounded-2xl hover:border-sky-400 hover:shadow-md transition-all">
                <span class="text-xs font-mono font-bold text-sky-800 bg-sky-100 px-2 py-0.5 rounded border border-sky-200">LANGKAH 2</span>
                <h3 class="text-base font-bold text-slate-900 mt-3">Konversi Skor 1–99</h3>
                <p class="text-xs text-slate-600 mt-1">Normalisasi nilai mentah ke skala 1–99 dengan half-up rounding.</p>
            </div>
            <div class="bg-white border border-slate-200/90 shadow-xs p-5 rounded-2xl hover:border-amber-400 hover:shadow-md transition-all">
                <span class="text-xs font-mono font-bold text-amber-800 bg-amber-100 px-2 py-0.5 rounded border border-amber-200">LANGKAH 3</span>
                <h3 class="text-base font-bold text-slate-900 mt-3">Mesin Inferensi CF</h3>
                <p class="text-xs text-slate-600 mt-1">Evaluasi 36 aturan pakar untuk rekomendasi persentase kecocokan 7 posisi.</p>
            </div>
            <div class="bg-white border border-slate-200/90 shadow-xs p-5 rounded-2xl hover:border-purple-400 hover:shadow-md transition-all">
                <span class="text-xs font-mono font-bold text-purple-800 bg-purple-100 px-2 py-0.5 rounded border border-purple-200">LANGKAH 4</span>
                <h3 class="text-base font-bold text-slate-900 mt-3">Kartu OVR &amp; Formasi</h3>
                <p class="text-xs text-slate-600 mt-1">Pembobotan 6 stat kartu dan penempatan otomatis 11 slot lapangan.</p>
            </div>
        </div>

        <section class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-sky-100 border border-sky-200 flex items-center justify-center text-sky-700 font-black">A</div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Konversi Nilai Tes Nyata ke Skor 1–99</h2>
                    <p class="text-xs text-slate-500">Menyeragamkan satuan meter, detik, dan skala angka</p>
                </div>
            </div>
            <div class="space-y-3 text-slate-600 text-xs sm:text-sm leading-relaxed">
                <p>Agar dapat dievaluasi bersama, sistem menggunakan rumus <strong>Linear Normalization</strong>:</p>
                <div class="bg-slate-900 p-4 rounded-xl border border-slate-800 font-mono text-emerald-400 text-xs sm:text-sm shadow-inner">
                    skor_float = 1 + 98 × (nilai - nilai_skor_1) / (nilai_skor_99 - nilai_skor_1)<br>
                    skor = floor(skor_float + 0.5)  /* Round Half-Up */
                </div>
                <p class="text-slate-500 text-xs">• <em>Contoh:</em> Sprint 30m dengan waktu 4.1 detik menghasilkan skor <strong>87/99</strong>, sedangkan tes Cooper 3000 meter menghasilkan skor <strong>75/99</strong>.</p>
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 border border-amber-200 flex items-center justify-center text-amber-700 font-black">B</div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Mesin Inferensi Certainty Factor (CF)</h2>
                    <p class="text-xs text-slate-500">Forward Chaining berbasis 36 aturan pakar sepak bola</p>
                </div>
            </div>
            <div class="space-y-3 text-slate-600 text-xs sm:text-sm leading-relaxed">
                <p>Format rule: <code>IF skor(ATRIBUT) ≥ 60 THEN posisi, CF pakar</code>. Derajat kepastian dihitung dan digabungkan secara sekuensial:</p>
                <div class="bg-slate-900 p-4 rounded-xl border border-slate-800 font-mono text-amber-300 text-xs sm:text-sm shadow-inner">
                    cf_rule = (skor / 100) × cf_pakar<br>
                    CF_gabungan = CF_old + cf_rule × (1 - CF_old)
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2 text-center text-xs">
                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl"><p class="font-bold text-emerald-800">≥ 80%</p><p class="text-emerald-700 text-[11px]">Sangat Cocok</p></div>
                    <div class="p-3 bg-sky-50 border border-sky-200 rounded-xl"><p class="font-bold text-sky-800">60% – 79.9%</p><p class="text-sky-700 text-[11px]">Cocok</p></div>
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl"><p class="font-bold text-amber-800">40% – 59.9%</p><p class="text-amber-700 text-[11px]">Cukup Cocok</p></div>
                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl"><p class="font-bold text-rose-800">&lt; 40%</p><p class="text-rose-700 text-[11px]">Kurang Cocok</p></div>
                </div>
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 space-y-4 shadow-sm overflow-x-auto">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-purple-100 border border-purple-200 flex items-center justify-center text-purple-700 font-black">C</div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">17 Atribut Tes &amp; Sumber Norma Ilmiah</h2>
                    <p class="text-xs text-slate-500">Acuan literatur sports science untuk normalisasi skor 1–99</p>
                </div>
            </div>
            <table class="w-full text-xs text-left">
                <thead class="text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-2">Kode</th>
                        <th class="py-2">Atribut</th>
                        <th class="py-2">Satuan</th>
                        <th class="py-2">Skor 1</th>
                        <th class="py-2">Skor 99</th>
                        <th class="py-2">Sumber Norma</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($atribut as $a)
                        <tr>
                            <td class="py-2 font-bold">{{ $a->kode }}</td>
                            <td class="py-2">{{ $a->nama }}</td>
                            <td class="py-2">{{ $a->satuan }}</td>
                            <td class="py-2">{{ $a->nilai_skor_1 }}</td>
                            <td class="py-2">{{ $a->nilai_skor_99 }}</td>
                            <td class="py-2 text-slate-600">{{ $a->sumber_norma }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
</div>
@endsection
