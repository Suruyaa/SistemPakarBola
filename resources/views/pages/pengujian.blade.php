@extends('layouts.app')

@section('title', 'Pengujian Akurasi — PakarBola CF')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Pengujian Akurasi &amp; Confusion Matrix</h1>
            <p class="text-sm text-slate-600">Evaluasi otomatis mesin inferensi Certainty Factor terhadap dataset ground-truth benchmark maupun skuad resmi klub.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('pengujian', ['sumber' => 'benchmark']) }}" class="px-4 py-2 rounded-xl text-xs font-bold border {{ ($sumber ?? 'benchmark') !== 'fotmob' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200' }}">Dataset Benchmark</a>
            <a href="{{ route('pengujian', ['sumber' => 'fotmob']) }}" class="px-4 py-2 rounded-xl text-xs font-bold border {{ ($sumber ?? 'benchmark') === 'fotmob' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200' }}">Atlet Resmi Klub</a>
        </div>
    </div>

    @if($totalDiuji === 0)
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-6 text-sm flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="font-bold">Belum ada data sampel untuk pengujian sumber ini.</div>
                <p class="text-xs mt-1">
                    @if(($sumber ?? 'benchmark') === 'fotmob')
                        Sinkronkan klub terlebih dahulu di halaman <strong>Klub &amp; Skuad</strong> agar data atlet klub tersedia untuk diuji.
                    @else
                        Muat dataset benchmark melalui Panel Admin atau muat ulang halaman ini.
                    @endif
                </p>
            </div>
            @if(($sumber ?? 'benchmark') === 'fotmob')
                <a href="{{ route('klub.index') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-4 py-2 rounded-xl text-xs">Buka Katalog Klub →</a>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold text-slate-500">Total Sampel Diuji</div>
            <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalDiuji }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-5 shadow-sm">
            <div class="text-xs font-bold text-emerald-700">Akurasi Top-1</div>
            <div class="text-3xl font-black text-emerald-600 mt-1">{{ $akurasiTop1 }}%</div>
            <div class="text-xs text-slate-500">{{ $benarTop1 }} / {{ $totalDiuji }} tepat</div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <div class="text-xs font-bold text-sky-700">Akurasi Top-2</div>
            <div class="text-3xl font-black text-sky-600 mt-1">{{ $akurasiTop2 }}%</div>
            <div class="text-xs text-slate-500">{{ $benarTop2 }} / {{ $totalDiuji }} masuk Top-2</div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 p-5 shadow-sm">
            <div class="text-xs font-bold text-amber-700">Salah Tebak Top-1</div>
            <div class="text-3xl font-black text-amber-600 mt-1">{{ count($daftarSalah) }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm overflow-x-auto">
        <h2 class="font-bold text-lg text-slate-900 mb-4">Confusion Matrix (Baris = Posisi Asli, Kolom = Prediksi Top-1)</h2>
        <table class="w-full text-xs text-center border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-700">
                    <th class="p-2 border border-slate-200 text-left">Asli \ Prediksi</th>
                    @foreach($kodePosisiList as $kp)
                        <th class="p-2 border border-slate-200 font-bold">{{ str_replace('_', ' ', $kp) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($kodePosisiList as $asli)
                    <tr>
                        <td class="p-2 border border-slate-200 font-bold text-left bg-slate-50">{{ str_replace('_', ' ', $asli) }}</td>
                        @foreach($kodePosisiList as $pred)
                            @php $val = $confusionMatrix[$asli][$pred] ?? 0; @endphp
                            <td class="p-2 border border-slate-200 {{ $asli === $pred && $val > 0 ? 'bg-emerald-100 text-emerald-900 font-black' : ($val > 0 ? 'bg-rose-50 text-rose-800 font-bold' : 'text-slate-400') }}">
                                {{ $val }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm overflow-x-auto">
        <h2 class="font-bold text-lg text-slate-900 mb-4">Rincian Pengujian per Pemain</h2>
        <table class="w-full text-xs text-left">
            <thead class="text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="py-2">Nama Pemain</th>
                    <th class="py-2">Posisi Asli</th>
                    <th class="py-2">Prediksi Top-1</th>
                    <th class="py-2">Prediksi Top-2</th>
                    <th class="py-2">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($detailHasil as $d)
                    <tr>
                        <td class="py-2 font-bold"><a href="{{ route('pemain.show', $d['id']) }}" class="text-emerald-700 hover:underline">{{ $d['nama'] }}</a></td>
                        <td class="py-2">{{ $d['posisi_asli'] }}</td>
                        <td class="py-2 font-semibold">{{ $d['top1'] }} ({{ $d['persentase_top1'] }}%)</td>
                        <td class="py-2">{{ $d['top2'] }} ({{ $d['persentase_top2'] }}%)</td>
                        <td class="py-2">
                            @if($d['cocok_top1'])
                                <span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold">Tepat Top-1</span>
                            @elseif($d['cocok_top2'])
                                <span class="bg-sky-100 text-sky-800 px-2 py-0.5 rounded-full font-bold">Masuk Top-2</span>
                            @else
                                <span class="bg-rose-100 text-rose-800 px-2 py-0.5 rounded-full font-bold">Meleset</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
