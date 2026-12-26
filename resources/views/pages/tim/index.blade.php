@extends('layouts.app')

@section('title', 'Taktik & Formasi Tim — FootballExpert Pro')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8" x-data="timApp()">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <div class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold px-3 py-1 rounded-full mb-2">
                <span>📋</span>
                <span>Algoritma Hungarian · Optimasi Certainty Factor + OVR</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900">Taktik &amp; Formasi Tim Interaktif</h1>
            <p class="text-sm text-slate-600">Pilih formasi, filter pemain berdasarkan klub, jalankan Auto-Assign optimal, atau klik slot di lapangan untuk tukar pemain secara manual.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="activeTab = 'lapangan'" :class="activeTab === 'lapangan' ? 'bg-emerald-600 text-white shadow' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition">🏟️ Lapangan Taktik</button>
            <button type="button" @click="activeTab = 'tersimpan'" :class="activeTab === 'tersimpan' ? 'bg-emerald-600 text-white shadow' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition">💾 Tim Tersimpan ({{ $timTersimpan->count() }})</button>
            <button type="button" @click="showModalFormasi = true" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-bold shadow transition">+ Formasi Kustom</button>
        </div>
    </div>

    <div x-show="activeTab === 'lapangan'" class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <div class="lg:col-span-5 space-y-4">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-sm space-y-4">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Formasi (11 Slot)</label>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($formasiList as $f)
                            <button type="button" @click="changeFormasi({{ $f->id }})"
                                    :class="selectedFormasi === {{ $f->id }} ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-emerald-300'"
                                    class="px-3 py-1.5 rounded-xl text-xs font-black border transition-all">
                                {{ $f->nama }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div x-show="activeSlotId !== null" x-cloak class="p-3 rounded-xl bg-amber-50 border border-amber-300 text-xs text-amber-900 flex items-center justify-between">
                    <span>🎯 Slot <strong x-text="activeSlotCode"></strong> dipilih! Klik nama pemain di bawah untuk menempatkan/menukar.</span>
                    <button type="button" @click="activeSlotId = null" class="font-bold text-amber-800 hover:underline ml-2">Batal</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <input type="text" x-model="searchPemain" placeholder="🔍 Cari nama pemain..." class="border border-slate-200 bg-slate-50 rounded-xl px-3 py-2 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <select x-model="filterKlub" class="border border-slate-200 bg-slate-50 rounded-xl px-3 py-2 text-xs font-medium">
                        <option value="semua">Semua Klub / Sumber</option>
                        <template x-for="klub in klubTersedia" :key="klub">
                            <option :value="klub" x-text="klub"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-700">Roster (<span x-text="selectedPemain.length"></span> dipilih dari <span x-text="filteredPemain.length"></span>)</span>
                        <div class="flex gap-2">
                            <button type="button" @click="selectTop11()" class="text-[11px] font-bold text-emerald-600 hover:underline">Pilih 11 Teratas</button>
                            <button type="button" @click="selectedPemain = []" class="text-[11px] font-bold text-slate-400 hover:text-rose-600">Reset</button>
                        </div>
                    </div>

                    <div class="max-h-72 overflow-y-auto border border-slate-200 rounded-2xl divide-y divide-slate-100">
                        <template x-for="p in filteredPemain" :key="p.id">
                            <div class="flex items-center justify-between px-3 py-2 text-xs hover:bg-emerald-50/50 transition">
                                <label class="flex items-center gap-2.5 flex-1 min-w-0 cursor-pointer">
                                    <input type="checkbox" :value="p.id" x-model.number="selectedPemain" class="rounded text-emerald-600">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-emerald-600 to-teal-700 text-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center font-black text-[10px]">
                                        <template x-if="p.foto_path">
                                            <img :src="imgUrl(p.foto_path)" :alt="p.nama" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                        </template>
                                        <template x-if="!p.foto_path">
                                            <span x-text="initials(p.nama)"></span>
                                        </template>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 truncate" x-text="p.nama"></div>
                                        <div class="text-[10px] text-slate-400 truncate" x-text="(p.posisi_asli_nama || '-') + (p.nama_klub ? ' · ' + p.nama_klub : '')"></div>
                                    </div>
                                </label>
                                <button x-show="activeSlotId !== null" type="button" @click="assignManual(p)"
                                        class="ml-2 bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-black px-2 py-1 rounded-lg shrink-0">
                                    Pasang
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <div x-show="timNotice" x-cloak class="p-3 rounded-xl text-xs font-semibold border"
                     :class="timNoticeError ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800'"
                     x-text="timNotice"></div>

                <button type="button" @click="runAutoAssign()" :disabled="loading || selectedPemain.length === 0"
                        class="w-full bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 disabled:opacity-50 text-white font-black py-3 rounded-2xl shadow-lg shadow-emerald-600/20 hover:scale-[1.01] active:scale-[0.99] transition-all text-sm">
                    <span x-show="!loading">⚡ Auto-Assign Optimal (Hungarian)</span>
                    <span x-show="loading">⏳ Menghitung Penempatan Optimal...</span>
                </button>
            </div>

            <div class="bg-white rounded-3xl border border-emerald-200 p-5 shadow-sm space-y-3">
                <div class="grid grid-cols-2 gap-3 text-center">
                    <div class="bg-emerald-50 p-3 rounded-2xl border border-emerald-100">
                        <div class="text-[11px] text-emerald-700 font-bold">Rata-rata Kecocokan CF</div>
                        <div class="text-2xl font-black text-emerald-700" x-text="(assignStats.cf ?? 0) + '%'"></div>
                    </div>
                    <div class="bg-sky-50 p-3 rounded-2xl border border-sky-100">
                        <div class="text-[11px] text-sky-700 font-bold">Rata-rata OVR Tim</div>
                        <div class="text-2xl font-black text-sky-700" x-text="assignStats.ovr ?? 0"></div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    @foreach(['Real Madrid', 'Manchester City', 'Arsenal', 'Timnas Indonesia', 'Tim Utama Garuda'] as $preset)
                        <button type="button" @click="namaTim = '{{ $preset }}'" class="text-[10px] bg-slate-100 hover:bg-emerald-100 text-slate-700 font-bold px-2 py-1 rounded-lg transition">{{ $preset }}</button>
                    @endforeach
                </div>

                <div class="flex gap-2">
                    <input type="text" x-model="namaTim" placeholder="Nama Tim..." class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                    <button type="button" @click="simpanTim()" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-2 rounded-xl text-xs">💾 Simpan Tim</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="relative w-full h-[460px] sm:h-[560px] lg:h-[600px] rounded-3xl tactical-pitch border-4 border-white shadow-2xl overflow-hidden select-none">

                <div class="absolute inset-0 pointer-events-none opacity-20" style="background: repeating-linear-gradient(0deg, transparent, transparent 48px, rgba(0,0,0,0.22) 48px, rgba(0,0,0,0.22) 96px);"></div>

                <div class="absolute inset-4 border-2 border-white/50 rounded-xl pointer-events-none"></div>
                <div class="absolute top-1/2 left-4 right-4 h-0.5 bg-white/50 pointer-events-none"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-32 rounded-full border-2 border-white/50 pointer-events-none"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-2.5 h-2.5 rounded-full bg-white/60 pointer-events-none"></div>
                <div class="absolute top-4 left-1/2 -translate-x-1/2 w-56 h-24 border-2 border-t-0 border-white/50 pointer-events-none"></div>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 w-56 h-24 border-2 border-b-0 border-white/50 pointer-events-none"></div>

                <div class="absolute top-6 left-6 z-20 bg-slate-950/60 backdrop-blur px-3 py-1 rounded-full text-[11px] font-black text-white border border-white/20">
                    Formasi <span x-text="currentFormasiNama"></span> · Klik slot untuk tukar manual
                </div>

                <template x-for="slot in currentSlots" :key="slot.key_idx">
                    <div
                        @click="selectSlot(slot)"
                        class="absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center text-center w-20 sm:w-28 cursor-pointer group transition-all duration-500 ease-out z-10 hover:z-30"
                        :style="`left: ${slot.x}%; top: ${slot.y}%;`"
                    >
                        <div class="relative transition-transform duration-200 group-hover:scale-110"
                             :class="activeSlotId === slot.id_slot ? 'scale-115 ring-4 ring-amber-400 rounded-full' : ''">

                            <div class="w-10 h-10 sm:w-14 sm:h-14 rounded-full overflow-hidden flex items-center justify-center font-black text-[10px] sm:text-xs shadow-xl border-2"
                                 :class="slot.id_pemain ? 'bg-gradient-to-br from-amber-200 to-amber-400 border-white text-slate-900' : 'bg-slate-900/40 border-white/70 text-white backdrop-blur-xs'">
                                <template x-if="slot.id_pemain && slot.foto_path">
                                    <img :src="imgUrl(slot.foto_path)" :alt="slot.nama_pemain" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!slot.id_pemain || !slot.foto_path">
                                    <span x-text="slot.id_pemain ? slot.ovr : slot.kode_slot" class="text-sm font-black"></span>
                                </template>
                            </div>

                            <span x-show="slot.id_pemain" class="absolute -top-1 -right-1 bg-slate-950 text-amber-300 border border-amber-400 text-[10px] font-black px-1.5 py-0.5 rounded-full shadow">
                                <span x-text="slot.ovr"></span>
                            </span>

                            <button x-show="slot.id_pemain" type="button" @click.stop="clearSlot(slot)"
                                    class="hidden group-hover:flex absolute -top-1 -left-1 w-5 h-5 rounded-full bg-rose-600 text-white text-[10px] font-black items-center justify-center shadow">
                                ✕
                            </button>
                        </div>

                        <div class="mt-1 px-2 py-0.5 rounded-md bg-slate-950/85 text-white text-[10px] font-bold truncate max-w-full shadow border border-white/15"
                             x-text="slot.nama_pemain ? slot.nama_pemain : slot.kode_slot">
                        </div>
                        <div class="text-[9px] font-black px-1.5 py-0.5 rounded-full mt-0.5 shadow"
                             :class="slot.id_pemain ? 'bg-emerald-500 text-white' : 'bg-black/40 text-white/80'"
                             x-text="slot.id_pemain ? (slot.kode_slot + ' · ' + slot.persentase_cf + '%') : slot.nama_posisi">
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div x-show="activeTab === 'tersimpan'" x-cloak class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-black text-lg text-slate-900 mb-4">Daftar Tim Tersimpan</h2>
        @if($timTersimpan->isEmpty())
            <p class="text-sm text-slate-500">Belum ada tim custom yang disimpan. Jalankan Auto-Assign di tab Lapangan Taktik lalu klik Simpan Tim.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($timTersimpan as $t)
                    <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 truncate">{{ $t->nama }}</div>
                            <div class="text-xs text-emerald-700 font-semibold">Formasi {{ $t->nama_formasi }} · {{ ($timPemainMap[$t->id] ?? collect())->count() }} pemain</div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" @click="muatTim({{ $t->id }}, {{ $t->id_formasi }}, {{ \Illuminate\Support\Js::from($t->nama) }})" class="text-xs font-bold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 px-2.5 py-1 rounded-lg">Muat</button>
                            <button type="button" @click="hapusTim({{ $t->id }})" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div x-show="showModalFormasi" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-slate-200 p-6 max-w-md w-full shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-black text-lg text-slate-900">Buat Formasi Kustom (11 Slot)</h3>
                <button type="button" @click="showModalFormasi = false" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Formasi</label>
                <input type="text" x-model="customNama" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Preset Taktik</label>
                <select x-model="customPreset" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                    <option value="4-1-4-1">4-1-4-1 Modern (Seimbang)</option>
                    <option value="3-4-3-diamond">3-4-3 Diamond (Menyerang Total)</option>
                    <option value="4-2-4">4-2-4 Ultra Attacking</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showModalFormasi = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="button" @click="simpanFormasiKustom()" class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2 rounded-xl text-xs font-bold shadow">Simpan Formasi</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function timApp() {
    const allSlots = @json($slots);
    const formasiMap = @json($formasiList->pluck('nama', 'id'));
    const rawPemain = @json($pemainList);
    const posisiMap = @json($posisiList->pluck('id', 'kode'));
    const savedTeamPlayers = @json($timPemainMap);

    const klubSet = [...new Set(rawPemain.map(p => p.nama_klub).filter(Boolean))].sort();

    return {
        activeTab: 'lapangan',
        selectedFormasi: {{ $formasiList->first()->id ?? 1 }},
        allPemain: rawPemain,
        klubTersedia: klubSet,
        searchPemain: '',
        filterKlub: 'semua',
        selectedPemain: rawPemain.slice(0, 11).map(p => p.id),
        currentSlots: [],
        assignStats: { cf: 0, ovr: 0 },
        loading: false,
        timNotice: '',
        timNoticeError: false,
        namaTim: 'Tim Utama Garuda',
        activeSlotId: null,
        activeSlotCode: '',
        showModalFormasi: false,
        customNama: '4-1-4-1 Modern',
        customPreset: '4-1-4-1',

        get currentFormasiNama() {
            return formasiMap[this.selectedFormasi] || '';
        },
        get filteredPemain() {
            const q = this.searchPemain.trim().toLowerCase();
            return this.allPemain.filter(p => {
                const matchName = !q || p.nama.toLowerCase().includes(q);
                const matchKlub = this.filterKlub === 'semua' || p.nama_klub === this.filterKlub;
                return matchName && matchKlub;
            });
        },
        imgUrl(path) {
            if (!path) return '';
            if (path.startsWith('https://images.fotmob.com/') || path.startsWith('https://r2.thesportsdb.com/') || path.startsWith('https://www.thesportsdb.com/') || path.startsWith('https://a.espncdn.com/') || path.startsWith('https://thumb.wikimedia.org/') || path.startsWith('https://upload.wikimedia.org/')) {
                return '/api/fotmob/image?url=' + encodeURIComponent(path);
            }
            return path;
        },
        initials(name) {
            if (!name) return '?';
            const parts = name.trim().split(/\s+/);
            return parts.length >= 2
                ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
                : name.slice(0, 2).toUpperCase();
        },
        recalcStats() {
            const filled = this.currentSlots.filter(s => s.id_pemain);
            if (filled.length === 0) {
                this.assignStats = { cf: 0, ovr: 0 };
                return;
            }
            const sumCf = filled.reduce((acc, s) => acc + (Number(s.persentase_cf) || 0), 0);
            const sumOvr = filled.reduce((acc, s) => acc + (Number(s.ovr) || 0), 0);
            this.assignStats = {
                cf: Number((sumCf / filled.length).toFixed(1)),
                ovr: Number((sumOvr / filled.length).toFixed(1)),
            };
        },
        init() {
            this.changeFormasi(this.selectedFormasi);
        },
        changeFormasi(newId) {
            this.selectedFormasi = newId;
            this.activeSlotId = null;
            const raw = allSlots[newId] || [];
            this.currentSlots = raw.map((s, idx) => ({
                key_idx: idx,
                id_slot: s.id,
                kode_slot: s.kode_slot,
                kode_posisi: s.kode_posisi,
                nama_posisi: s.nama_posisi,
                x: s.x,
                y: s.y,
                id_pemain: null,
                nama_pemain: null,
                foto_path: null,
                persentase_cf: 0,
                ovr: 0,
            }));
            this.assignStats = { cf: 0, ovr: 0 };
        },
        muatTim(timId, formasiId, timNama) {
            this.changeFormasi(formasiId);
            this.namaTim = timNama;
            const members = savedTeamPlayers[timId] || [];
            const assignedIds = [];
            members.forEach(m => {
                const slot = this.currentSlots.find(s => Number(s.id_slot) === Number(m.id_slot));
                if (slot) {
                    slot.id_pemain = m.id_pemain;
                    slot.nama_pemain = m.nama_pemain;
                    slot.foto_path = m.foto_path;
                    assignedIds.push(Number(m.id_pemain));
                }
            });
            if (assignedIds.length > 0) {
                this.selectedPemain = assignedIds;
            }
            this.activeTab = 'lapangan';
            this.timNoticeError = false;
            this.timNotice = `Susunan "${timNama}" dimuat. Klik Auto-Assign untuk menghitung ulang skor CF & OVR.`;
        },
        selectTop11() {
            this.selectedPemain = this.filteredPemain.slice(0, 11).map(p => p.id);
        },
        selectSlot(slot) {
            this.activeSlotId = slot.id_slot;
            this.activeSlotCode = slot.kode_slot;
        },
        clearSlot(slot) {
            slot.id_pemain = null;
            slot.nama_pemain = null;
            slot.foto_path = null;
            slot.persentase_cf = 0;
            slot.ovr = 0;
            this.activeSlotId = null;
            this.recalcStats();
        },
        async assignManual(p) {
            if (this.activeSlotId === null) return;
            const target = this.currentSlots.find(s => s.id_slot === this.activeSlotId);
            const existing = this.currentSlots.find(s => s.id_pemain === p.id);
            if (!target) return;

            if (existing && existing.id_slot !== target.id_slot) {
                existing.id_pemain = target.id_pemain;
                existing.nama_pemain = target.nama_pemain;
                existing.foto_path = target.foto_path;
                existing.persentase_cf = 0;
                existing.ovr = 0;
            }
            target.id_pemain = p.id;
            target.nama_pemain = p.nama;
            target.foto_path = p.foto_path;
            target.persentase_cf = 0;
            target.ovr = 0;
            this.activeSlotId = null;

            try {
                const res = await fetch(`/api/pemain/${p.id}`, { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const detail = await res.json();
                    const pred = detail?.prediksi;
                    if (pred) {
                        const rankMatch = (pred.ranking || []).find(r => r.kode === target.kode_posisi);
                        target.persentase_cf = rankMatch ? rankMatch.persentase : 0;
                        target.ovr = pred.ovr_per_posisi?.[target.kode_posisi]?.ovr ?? pred.ovr_kartu ?? 0;
                    }
                }
            } catch {}
            this.recalcStats();
        },
        async runAutoAssign() {
            this.loading = true;
            this.timNotice = '';
            this.timNoticeError = false;
            try {
                const res = await fetch('{{ route("api.tim.auto_assign") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ id_formasi: this.selectedFormasi, id_pemain: this.selectedPemain }),
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    this.assignStats = { cf: data.rata_rata_kecocokan, ovr: data.rata_rata_ovr };
                    this.currentSlots = data.penempatan.map((s, idx) => ({ ...s, key_idx: idx }));
                } else {
                    this.timNoticeError = true;
                    this.timNotice = data.detail || data.message || `Gagal menjalankan Auto-Assign (HTTP ${res.status}).`;
                }
            } catch (e) {
                this.timNoticeError = true;
                this.timNotice = 'Gagal terhubung ke server saat menjalankan Auto-Assign.';
            } finally {
                this.loading = false;
            }
        },
        async simpanTim() {
            if (!this.namaTim.trim()) {
                this.timNoticeError = true;
                this.timNotice = 'Nama tim tidak boleh kosong.';
                return;
            }
            const penempatan = this.currentSlots.filter(s => s.id_pemain).map(s => ({ id_slot: s.id_slot, id_pemain: s.id_pemain }));
            if (penempatan.length === 0) {
                this.timNoticeError = true;
                this.timNotice = 'Jalankan Auto-Assign atau pasang minimal 1 pemain di lapangan terlebih dahulu.';
                return;
            }
            try {
                const res = await fetch('{{ route("api.tim.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ nama: this.namaTim, id_formasi: this.selectedFormasi, penempatan }),
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    window.location.reload();
                } else {
                    this.timNoticeError = true;
                    this.timNotice = data.detail || data.message || `Gagal menyimpan tim (HTTP ${res.status}).`;
                }
            } catch (e) {
                this.timNoticeError = true;
                this.timNotice = 'Gagal terhubung ke server saat menyimpan tim.';
            }
        },
        async hapusTim(id) {
            if (!confirm('Hapus tim tersimpan ini?')) return;
            await fetch(`/api/tim/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            });
            window.location.reload();
        },
        async simpanFormasiKustom() {
            const gk = posisiMap.KIPER || 1, cb = posisiMap.BEK_TENGAH || 2, fb = posisiMap.BEK_SAYAP || 3;
            const dm = posisiMap.GELANDANG_BERTAHAN || 4, am = posisiMap.GELANDANG_SERANG || 5, wg = posisiMap.WINGER || 6, st = posisiMap.STRIKER || 7;
            let slots = [];
            if (this.customPreset === '4-1-4-1') {
                slots = [
                    { kode_slot: 'GK', id_posisi: gk, x: 50, y: 92 }, { kode_slot: 'LB', id_posisi: fb, x: 15, y: 70 },
                    { kode_slot: 'LCB', id_posisi: cb, x: 36, y: 75 }, { kode_slot: 'RCB', id_posisi: cb, x: 64, y: 75 },
                    { kode_slot: 'RB', id_posisi: fb, x: 85, y: 70 }, { kode_slot: 'DM', id_posisi: dm, x: 50, y: 58 },
                    { kode_slot: 'LM', id_posisi: wg, x: 16, y: 38 }, { kode_slot: 'LCM', id_posisi: am, x: 36, y: 42 },
                    { kode_slot: 'RCM', id_posisi: am, x: 64, y: 42 }, { kode_slot: 'RM', id_posisi: wg, x: 84, y: 38 },
                    { kode_slot: 'ST', id_posisi: st, x: 50, y: 16 },
                ];
            } else if (this.customPreset === '3-4-3-diamond') {
                slots = [
                    { kode_slot: 'GK', id_posisi: gk, x: 50, y: 92 }, { kode_slot: 'LCB', id_posisi: cb, x: 26, y: 76 },
                    { kode_slot: 'CB', id_posisi: cb, x: 50, y: 78 }, { kode_slot: 'RCB', id_posisi: cb, x: 74, y: 76 },
                    { kode_slot: 'DM', id_posisi: dm, x: 50, y: 58 }, { kode_slot: 'LM', id_posisi: fb, x: 15, y: 48 },
                    { kode_slot: 'RM', id_posisi: fb, x: 85, y: 48 }, { kode_slot: 'AM', id_posisi: am, x: 50, y: 38 },
                    { kode_slot: 'LW', id_posisi: wg, x: 20, y: 20 }, { kode_slot: 'ST', id_posisi: st, x: 50, y: 14 },
                    { kode_slot: 'RW', id_posisi: wg, x: 80, y: 20 },
                ];
            } else {
                slots = [
                    { kode_slot: 'GK', id_posisi: gk, x: 50, y: 92 }, { kode_slot: 'LB', id_posisi: fb, x: 15, y: 72 },
                    { kode_slot: 'LCB', id_posisi: cb, x: 37, y: 76 }, { kode_slot: 'RCB', id_posisi: cb, x: 63, y: 76 },
                    { kode_slot: 'RB', id_posisi: fb, x: 85, y: 72 }, { kode_slot: 'LCM', id_posisi: dm, x: 38, y: 52 },
                    { kode_slot: 'RCM', id_posisi: am, x: 62, y: 52 }, { kode_slot: 'LW', id_posisi: wg, x: 16, y: 22 },
                    { kode_slot: 'LS', id_posisi: st, x: 38, y: 15 }, { kode_slot: 'RS', id_posisi: st, x: 62, y: 15 },
                    { kode_slot: 'RW', id_posisi: wg, x: 84, y: 22 },
                ];
            }
            const res = await fetch('{{ route("api.formasi.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ nama: this.customNama, slots }),
            });
            if (res.ok) {
                window.location.reload();
            } else {
                const err = await res.json();
                alert(err.message || 'Gagal menyimpan formasi kustom.');
            }
        }
    };
}
</script>
@endpush
