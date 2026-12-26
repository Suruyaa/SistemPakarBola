@extends('layouts.app')

@section('title', 'Komparasi Dua Pemain — FootballExpert Pro')

@section('content')
<div class="min-h-screen bg-slate-50 text-slate-900 pb-20">

    <div class="border-b border-slate-200 bg-white/80 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('pemain.index') }}" class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-500 hover:text-slate-900 text-xs font-bold transition-colors">←</a>
                <div class="flex items-center gap-2">
                    <span class="text-emerald-600">⚖️</span>
                    <h1 class="text-sm font-bold text-slate-900">Komparasi Dua Pemain Berdampingan</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <form method="GET" action="{{ route('bandingkan') }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs mb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                @for($i = 0; $i < 2; $i++)
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Pemain {{ $i === 0 ? 'A (Hijau)' : 'B (Biru)' }}</label>
                        <select name="ids[]" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm font-medium">
                            <option value="">-- Pilih Pemain --</option>
                            @foreach($pemainList as $p)
                                <option value="{{ $p->id }}" @selected(($selectedIds[$i] ?? null) == $p->id)>{{ $p->nama }} {{ $p->posisi_asli_nama ? '(' . $p->posisi_asli_nama . ')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                @endfor
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow transition">Bandingkan Head-to-Head</button>
        </form>

        @if(count($hasilPemain) >= 2 && $hasilPemain[0]['prediksi'] && $hasilPemain[1]['prediksi'])
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <div class="lg:col-span-4 bg-white rounded-3xl border border-emerald-200 p-6 shadow-sm space-y-4">
                    @include('components.player-card', [
                        'ovr' => $hasilPemain[0]['prediksi']['ovr_kartu'],
                        'posisi' => $hasilPemain[0]['prediksi']['posisi_rekomendasi'],
                        'nama' => $hasilPemain[0]['pemain']->nama,
                        'foto' => $hasilPemain[0]['pemain']->foto_path,
                        'stats' => $hasilPemain[0]['prediksi']['stat_kartu'],
                    ])
                    <div class="space-y-1.5 pt-2 border-t border-slate-100 text-xs">
                        @foreach(array_slice($hasilPemain[0]['prediksi']['ranking'], 0, 3) as $r)
                            <div class="flex justify-between"><span>{{ $r['nama'] }}</span><span class="font-bold text-emerald-700">{{ $r['persentase'] }}%</span></div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="font-black text-sm text-slate-900 text-center mb-3">Radar Komparasi Stat</h3>
                    <canvas id="compareRadarChart" height="280"></canvas>
                </div>

                <div class="lg:col-span-4 bg-white rounded-3xl border border-sky-200 p-6 shadow-sm space-y-4">
                    @include('components.player-card', [
                        'ovr' => $hasilPemain[1]['prediksi']['ovr_kartu'],
                        'posisi' => $hasilPemain[1]['prediksi']['posisi_rekomendasi'],
                        'nama' => $hasilPemain[1]['pemain']->nama,
                        'foto' => $hasilPemain[1]['pemain']->foto_path,
                        'stats' => $hasilPemain[1]['prediksi']['stat_kartu'],
                    ])
                    <div class="space-y-1.5 pt-2 border-t border-slate-100 text-xs">
                        @foreach(array_slice($hasilPemain[1]['prediksi']['ranking'], 0, 3) as $r)
                            <div class="flex justify-between"><span>{{ $r['nama'] }}</span><span class="font-bold text-sky-700">{{ $r['persentase'] }}%</span></div>
                        @endforeach
                    </div>
                </div>
            </div>
        @elseif(request()->has('ids'))
            <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-5 text-sm">
                Pilih <strong>2 pemain yang berbeda</strong> dan pastikan keduanya memiliki minimal <strong>4 atribut tes</strong> untuk membandingkan head-to-head.
            </div>
        @endif
    </div>
</div>
@endsection

@if(count($hasilPemain) >= 2 && $hasilPemain[0]['prediksi'] && $hasilPemain[1]['prediksi'])
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('compareRadarChart');
    if (!ctx) return;
    const bothGk = @json($hasilPemain[0]['prediksi']['posisi_rekomendasi'] === 'KIPER' && $hasilPemain[1]['prediksi']['posisi_rekomendasi'] === 'KIPER');
    const labels = bothGk ? ['DIV', 'HAN', 'KIC', 'REF', 'SPD', 'POS'] : ['PAC', 'SHO', 'PAS', 'DRI', 'DEF', 'PHY'];
    const sA = @json($hasilPemain[0]['prediksi']['stat_kartu']);
    const sB = @json($hasilPemain[1]['prediksi']['stat_kartu']);
    new Chart(ctx, {
        type: 'radar',
        data: {
            labels,
            datasets: [
                {
                    label: @json($hasilPemain[0]['pemain']->nama),
                    data: labels.map(k => sA[k] ?? 0),
                    backgroundColor: 'rgba(16, 185, 129, 0.25)',
                    borderColor: 'rgb(5, 150, 105)',
                    borderWidth: 2
                },
                {
                    label: @json($hasilPemain[1]['pemain']->nama),
                    data: labels.map(k => sB[k] ?? 0),
                    backgroundColor: 'rgba(14, 165, 233, 0.25)',
                    borderColor: 'rgb(2, 132, 199)',
                    borderWidth: 2
                }
            ]
        },
        options: { scales: { r: { min: 0, max: 100, ticks: { stepSize: 20 } } } }
    });
});
</script>
@endpush
@endif
