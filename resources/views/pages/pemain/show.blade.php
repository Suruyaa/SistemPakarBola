@extends('layouts.app')

@section('title', $pemain->nama . ' — Analisis Sistem Pakar')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8" x-data="pemainDetailApp()">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('pemain.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">← Kembali ke Daftar Pemain</a>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">{{ $pemain->nama }}</h1>
            <div class="text-sm text-slate-600 flex flex-wrap items-center gap-3 mt-1">
                <span>Kaki: <strong>{{ ucfirst($pemain->kaki_dominan ?? '-') }}</strong></span>
                @if($pemain->posisi_asli_nama)
                    <span>Posisi Asli: <strong>{{ $pemain->posisi_asli_nama }}</strong></span>
                @endif
                @if($pemain->is_dummy)
                    <span class="bg-amber-100 text-amber-800 text-xs font-bold px-2 py-0.5 rounded-full">Data Dummy Benchmark</span>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('bandingkan', ['ids' => [$pemain->id]]) }}" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold px-4 py-2 rounded-xl text-sm">Bandingkan</a>
            <form method="POST" action="{{ route('pemain.destroy', $pemain->id) }}" onsubmit="return confirm('Hapus pemain ini beserta seluruh riwayat tesnya?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold px-4 py-2 rounded-xl text-sm">Hapus</button>
            </form>
        </div>
    </div>

    @if($errorPrediksi)
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-6 mb-6">
            <h2 class="font-bold text-lg">Data Tes Belum Mencukupi</h2>
            <p class="text-sm mt-1">{{ $errorPrediksi }} Silakan lengkapi hasil tes di formulir bagian bawah.</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm text-center">
                    <div x-show="!simMode">
                        @include('components.player-card', [
                            'ovr' => $prediksi['ovr_kartu'],
                            'posisi' => $prediksi['posisi_rekomendasi'],
                            'nama' => $pemain->nama,
                            'foto' => $pemain->foto_path,
                            'stats' => $prediksi['stat_kartu'],
                            'isSimulasi' => false,
                        ])
                    </div>
                    <div x-show="simMode" x-cloak>
                        @php
                            $simFoto = $pemain->foto_path;
                            $simIsProxy = $simFoto && (
                                str_starts_with($simFoto, 'https://images.fotmob.com/') ||
                                str_starts_with($simFoto, 'https://r2.thesportsdb.com/') ||
                                str_starts_with($simFoto, 'https://www.thesportsdb.com/') ||
                                str_starts_with($simFoto, 'https://a.espncdn.com/') ||
                                str_starts_with($simFoto, 'https://thumb.wikimedia.org/') ||
                                str_starts_with($simFoto, 'https://upload.wikimedia.org/')
                            );
                            $simFotoSrc = $simFoto ? ($simIsProxy ? route('api.fotmob.image', ['url' => $simFoto]) : $simFoto) : null;
                            $simParts = preg_split('/\s+/', trim($pemain->nama));
                            $simInitials = count($simParts) >= 2 ? strtoupper(substr($simParts[0], 0, 1) . substr(end($simParts), 0, 1)) : strtoupper(substr($pemain->nama, 0, 2));
                        @endphp
                        <div class="relative w-64 mx-auto rounded-3xl bg-gradient-to-br from-indigo-200 via-sky-100 to-indigo-300 border-2 border-indigo-400 text-indigo-950 p-5 shadow-xl">
                            <span class="absolute -top-2.5 right-4 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow">SIMULASI</span>
                            <div class="flex items-start justify-between">
                                <div class="text-center">
                                    <div class="text-4xl font-black leading-none" x-text="simResult?.simulasi?.ovr_kartu ?? 0"></div>
                                    <div class="text-xs font-extrabold tracking-widest mt-1" x-text="shortPos(simResult?.simulasi?.posisi_rekomendasi)"></div>
                                </div>
                                <div class="w-24 h-24 rounded-2xl overflow-hidden bg-white/60 border border-white/80 flex items-center justify-center">
                                    @if($simFotoSrc)
                                        <img src="{{ $simFotoSrc }}" alt="{{ $pemain->nama }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                        <span class="text-2xl font-black opacity-75" style="display:none">{{ $simInitials }}</span>
                                    @else
                                        <span class="text-2xl font-black opacity-75">{{ $simInitials }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-3 pt-2 border-t border-black/15 text-center">
                                <div class="font-black text-base uppercase truncate">{{ $pemain->nama }}</div>
                                <div class="text-[11px] font-semibold opacity-75">
                                    Selisih OVR: <span x-text="(simResult?.selisih?.selisih_ovr >= 0 ? '+' : '') + (simResult?.selisih?.selisih_ovr ?? 0)"></span>
                                </div>
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1.5 text-sm font-bold border-t border-black/15 pt-3">
                                <template x-for="key in simStatKeys()" :key="key">
                                    <div class="flex items-center justify-between">
                                        <span class="opacity-75 text-xs" x-text="key"></span>
                                        <span x-text="simResult?.simulasi?.stat_kartu?.[key] ?? '–'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <button type="button" @click="simMode = false" class="mt-3 text-xs font-bold text-indigo-700 hover:underline">
                            ← Kembali ke Kartu Asli
                        </button>
                    </div>

                    @if($prediksi['kelengkapan'] < 1.0 || $prediksi['catatan'])
                        <div class="mt-5 text-xs text-slate-600 space-y-1">
                            @if($prediksi['kelengkapan'] < 1.0)
                                <div>Kelengkapan Data: <strong>{{ round($prediksi['kelengkapan'] * 100) }}%</strong></div>
                            @endif
                            @if($prediksi['catatan'])
                                <div class="text-amber-700 font-semibold">{{ $prediksi['catatan'] }}</div>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="font-bold text-sm text-slate-800 mb-3 text-center">Grafik Radar Stat Kartu</h3>
                    <canvas id="radarStatChart" height="240"></canvas>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-1.5 grid grid-cols-2 sm:flex sm:flex-wrap gap-1 shadow-sm">
                    <button @click="tab = 'cf'" :class="tab === 'cf' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition">Ranking &amp; Rule CF</button>
                    <button @click="tab = 'ovr'" :class="tab === 'ovr' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition">OVR per Posisi</button>
                    <button @click="tab = 'simulasi'" :class="tab === 'simulasi' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition">Mode Simulasi</button>
                    <button @click="tab = 'ai'; loadPenjelasan()" :class="tab === 'ai' ? 'bg-sky-600 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition">Penjelasan AI</button>
                </div>

                <div x-show="tab === 'cf'" class="space-y-4">
                    @if(empty($prediksi['ranking']))
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-slate-600 text-sm">
                            Tidak ada aturan CF yang terpicu (semua skor atribut di bawah ambang batas 60). Lihat tab <strong>OVR per Posisi</strong> sebagai informasi pendamping.
                        </div>
                    @else
                        @foreach($prediksi['ranking'] as $idx => $pos)
                            <div class="bg-white rounded-2xl border {{ $idx === 0 ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-slate-200' }} p-5 shadow-sm" x-data="{ openRule: {{ $idx === 0 ? 'true' : 'false' }} }">
                                <div class="flex items-center justify-between gap-4 cursor-pointer" @click="openRule = !openRule">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-black px-2 py-0.5 rounded bg-slate-100 text-slate-700">#{{ $idx + 1 }}</span>
                                            <h3 class="font-black text-lg text-slate-900">{{ $pos['nama'] }}</h3>
                                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $pos['persentase'] >= 80 ? 'bg-emerald-100 text-emerald-800' : ($pos['persentase'] >= 60 ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800') }}">
                                                {{ $pos['kategori'] }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1">{{ count($pos['rule_terpicu']) }} aturan pakar terpicu (klik untuk lihat jejak CF)</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-black text-emerald-600">{{ $pos['persentase'] }}%</div>
                                    </div>
                                </div>

                                <div class="w-full bg-slate-100 rounded-full h-2 mt-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-500 to-green-500 h-2 rounded-full" style="width: {{ min(100, $pos['persentase']) }}%"></div>
                                </div>

                                <div x-show="openRule" x-cloak class="mt-4 pt-4 border-t border-slate-100 overflow-x-auto">
                                    <table class="w-full text-xs text-left">
                                        <thead class="text-slate-500 border-b border-slate-200">
                                            <tr>
                                                <th class="py-1.5">Atribut</th>
                                                <th class="py-1.5">Skor</th>
                                                <th class="py-1.5">Ambang</th>
                                                <th class="py-1.5">CF Pakar</th>
                                                <th class="py-1.5">CF Rule</th>
                                                <th class="py-1.5">CF Kumulatif</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach($pos['rule_terpicu'] as $rt)
                                                <tr>
                                                    <td class="py-1.5 font-bold text-slate-800">{{ $rt['kode_atribut'] }}</td>
                                                    <td class="py-1.5">{{ $rt['skor'] }}</td>
                                                    <td class="py-1.5">{{ $rt['ambang'] }}</td>
                                                    <td class="py-1.5">{{ $rt['cf_pakar'] }}</td>
                                                    <td class="py-1.5 text-emerald-700 font-semibold">{{ $rt['cf_rule'] }}</td>
                                                    <td class="py-1.5 font-bold text-slate-900">{{ $rt['cf_kumulatif'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div x-show="tab === 'ovr'" x-cloak class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
                    @include('components.versatility-pitch', ['ovrPerPosisi' => $prediksi['ovr_per_posisi']])
                    <div>
                        <h3 class="font-bold text-slate-900 mb-3 text-sm">Detail OVR 7 Posisi Utama</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($prediksi['ovr_per_posisi'] as $kodePos => $info)
                                <div class="p-4 rounded-xl border border-slate-200 flex items-center justify-between">
                                    <div>
                                        <div class="font-bold text-slate-800 text-sm">{{ str_replace('_', ' ', $kodePos) }}</div>
                                        <div class="text-xs text-slate-500">
                                            Bobot terpenuhi: {{ round($info['bobot_terpenuhi'] * 100) }}%
                                            @if($info['perkiraan']) <span class="text-amber-600 font-semibold">(Perkiraan)</span> @endif
                                        </div>
                                    </div>
                                    <div class="text-2xl font-black text-slate-900">{{ $info['ovr'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div x-show="tab === 'simulasi'" x-cloak class="bg-white rounded-2xl border border-indigo-200 p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900">Simulator "What-If" (Tidak Mengubah Database)</h3>
                            <p class="text-xs text-slate-500">Geser skor atribut 1–99 untuk melihat dampak langsung ke OVR &amp; Ranking CF.</p>
                        </div>
                        <button @click="runSimulasi()" :disabled="simLoading" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-4 py-2 rounded-xl text-sm">
                            <span x-show="!simLoading">Hitung Simulasi</span>
                            <span x-show="simLoading">Menghitung...</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-80 overflow-y-auto pr-1">
                        <template x-for="(val, kode) in simScores" :key="kode">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                <div class="flex justify-between text-xs font-bold text-slate-700 mb-1">
                                    <span x-text="kode"></span>
                                    <span x-text="val + ' / 99'"></span>
                                </div>
                                <input type="range" min="1" max="99" x-model.number="simScores[kode]" class="w-full accent-indigo-600">
                            </div>
                        </template>
                    </div>

                    <div x-show="simError" x-cloak class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold" x-text="simError"></div>

                    <template x-if="simResult">
                        <div class="p-4 rounded-xl bg-indigo-50 border border-indigo-200 text-sm space-y-2">
                            <div class="font-bold text-indigo-900">
                                Posisi Simulasi Teratas:
                                <span x-text="simResult.simulasi.posisi_rekomendasi ?? 'Belum menonjol'"></span>
                                (<span x-text="simResult.simulasi.ranking[0]?.persentase ?? 0"></span>%)
                            </div>
                            <div class="text-xs text-indigo-700" x-show="simResult.selisih.posisi_berubah">
                                Terjadi perubahan rekomendasi posisi dari <strong x-text="simResult.selisih.posisi_asli"></strong> ke <strong x-text="simResult.selisih.posisi_simulasi"></strong>!
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="tab === 'ai'" x-cloak class="bg-white rounded-2xl border border-sky-200 p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-slate-900">Evaluasi &amp; Saran Latihan</h3>
                        <span x-show="penjelasan" class="text-xs font-bold px-2.5 py-1 rounded-full bg-sky-100 text-sky-800" x-text="'Sumber: ' + (penjelasan?.sumber ?? '')"></span>
                    </div>

                    <div x-show="aiLoading" class="text-sm text-slate-500 py-6 text-center">Menyusun penjelasan analitis...</div>
                    <div x-show="aiError" x-cloak class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center justify-between gap-2">
                        <span x-text="aiError"></span>
                        <button type="button" @click="aiError = ''; loadPenjelasan()" class="underline font-bold">Coba Lagi</button>
                    </div>

                    <template x-if="penjelasan && !aiLoading">
                        <div class="space-y-4 text-sm">
                            <p class="text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-200" x-text="penjelasan.ringkasan"></p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-emerald-50/70 p-4 rounded-xl border border-emerald-200">
                                    <h4 class="font-bold text-emerald-900 mb-2">Kelebihan Utama</h4>
                                    <ul class="list-disc list-inside space-y-1 text-xs text-emerald-800">
                                        <template x-for="k in penjelasan.kelebihan" :key="k"><li x-text="k"></li></template>
                                    </ul>
                                </div>
                                <div class="bg-amber-50/70 p-4 rounded-xl border border-amber-200">
                                    <h4 class="font-bold text-amber-900 mb-2">Area Peningkatan</h4>
                                    <ul class="list-disc list-inside space-y-1 text-xs text-amber-800">
                                        <template x-for="k in penjelasan.kekurangan" :key="k"><li x-text="k"></li></template>
                                    </ul>
                                </div>
                            </div>
                            <div class="bg-sky-50/70 p-4 rounded-xl border border-sky-200">
                                <h4 class="font-bold text-sky-900 mb-2">Rekomendasi Program Latihan</h4>
                                <ul class="list-disc list-inside space-y-1 text-xs text-sky-800">
                                    <template x-for="s in penjelasan.saran_latihan" :key="s"><li x-text="s"></li></template>
                                </ul>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    @endif

    <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm" x-data="{ openForm: false }">
        <div class="flex items-center justify-between cursor-pointer" @click="openForm = !openForm">
            <div>
                <h2 class="font-bold text-lg text-slate-900">Perbarui Hasil Tes Terbaru</h2>
                <p class="text-xs text-slate-500">Menambahkan riwayat tes baru tanpa menghapus histori sebelumnya.</p>
            </div>
            <span class="text-sm font-bold text-emerald-600" x-text="openForm ? 'Tutup ▲' : 'Buka Form ▼'"></span>
        </div>

        <form x-show="openForm" x-cloak method="POST" action="{{ route('pemain.hasil', $pemain->id) }}" class="mt-5 pt-5 border-t border-slate-100">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach($atributList as $attr)
                    @php $cur = $nilaiTerkini[$attr->kode] ?? null; @endphp
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex justify-between text-xs font-bold text-slate-700 mb-1">
                            <span>{{ $attr->nama }}</span>
                            <span class="text-slate-400">{{ $attr->satuan }}</span>
                        </div>
                        <input type="number" step="any" name="atribut[{{ $attr->kode }}]" value="{{ $cur ? $cur->nilai_mentah : '' }}" min="{{ $attr->nilai_valid_min }}" max="{{ $attr->nilai_valid_maks }}" class="w-full border border-slate-300 bg-white rounded-lg px-2.5 py-1.5 text-sm">
                        @if($cur)
                            <div class="text-[11px] text-emerald-700 mt-1">Skor terkini: <strong>{{ $cur->skor }}/99</strong></div>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="mt-4 flex justify-end">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-5 py-2.5 rounded-xl text-sm">Simpan Nilai Tes Baru</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function pemainDetailApp() {
    return {
        tab: 'cf',
        simMode: false,
        simLoading: false,
        simError: '',
        simScores: @json($skorPemain ?: (object)[]),
        simResult: null,
        aiLoading: false,
        aiError: '',
        penjelasan: null,
        shortPos(pos) {
            const map = { KIPER: 'GK', BEK_TENGAH: 'CB', BEK_SAYAP: 'FB', GELANDANG_BERTAHAN: 'CDM', GELANDANG_SERANG: 'CAM', WINGER: 'WG', STRIKER: 'ST' };
            return map[pos] || 'POS';
        },
        simStatKeys() {
            return this.simResult?.simulasi?.posisi_rekomendasi === 'KIPER'
                ? ['DIV', 'HAN', 'KIC', 'REF', 'SPD', 'POS']
                : ['PAC', 'SHO', 'PAS', 'DRI', 'DEF', 'PHY'];
        },
        async runSimulasi() {
            this.simLoading = true;
            this.simError = '';
            try {
                const res = await fetch('{{ route("api.simulasi") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ id_pemain: {{ $pemain->id }}, override: this.simScores }),
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    this.simResult = data;
                    this.simMode = true;
                } else {
                    this.simError = data.detail || data.message || `Gagal menghitung simulasi (HTTP ${res.status}).`;
                }
            } catch (e) {
                this.simError = 'Gagal terhubung ke server saat menghitung simulasi.';
            } finally {
                this.simLoading = false;
            }
        },
        async loadPenjelasan() {
            if (this.penjelasan || this.aiLoading) return;
            this.aiLoading = true;
            this.aiError = '';
            try {
                const res = await fetch('{{ route("api.penjelasan") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ id_pemain: {{ $pemain->id }} }),
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    this.penjelasan = data;
                } else {
                    this.aiError = data.detail || data.message || `Gagal memuat penjelasan (HTTP ${res.status}).`;
                }
            } catch (e) {
                this.aiError = 'Gagal terhubung ke server saat menyusun penjelasan.';
            } finally {
                this.aiLoading = false;
            }
        }
    };
}

@if($prediksi)
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('radarStatChart');
    if (!ctx) return;
    const isKiper = @json($prediksi['posisi_rekomendasi'] === 'KIPER');
    const labels = isKiper ? ['DIV', 'HAN', 'KIC', 'REF', 'SPD', 'POS'] : ['PAC', 'SHO', 'PAS', 'DRI', 'DEF', 'PHY'];
    const stats = @json($prediksi['stat_kartu']);
    const data = labels.map(k => stats[k] ?? 0);

    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Stat Pemain',
                data: data,
                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                borderColor: 'rgb(5, 150, 105)',
                pointBackgroundColor: 'rgb(5, 150, 105)',
                borderWidth: 2
            }]
        },
        options: {
            scales: {
                r: { min: 0, max: 100, ticks: { stepSize: 20 } }
            },
            plugins: { legend: { display: false } }
        }
    });
});
@endif
</script>
@endpush
