@extends('layouts.app')

@section('title', 'Katalog Klub Resmi & Skuad — FootballExpert Pro')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8" x-data="klubApp()">

    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 border border-emerald-800/40 p-8 sm:p-10 shadow-2xl text-white">
        <div class="absolute -right-10 -bottom-10 opacity-10 text-9xl select-none pointer-events-none">🏆</div>
        <div class="relative z-10 max-w-3xl space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold uppercase tracking-wider">
                <span>🏆</span>
                <span>Database Klub &amp; Skuad Resmi</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">
                Katalog Klub Resmi, Skuad Asli &amp; Analisis Formasi
            </h1>
            <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                Data klub dan skuad dari berbagai liga (Premier League, La Liga, Serie A, Bundesliga, Ligue 1, BRI Liga 1 &amp; Timnas Indonesia). Setiap atlet dilengkapi foto, tinggi badan nyata (cm), dan 17 atribut fisik yang terhubung ke mesin inferensi <strong>Certainty Factor</strong>.
            </p>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="button" @click="syncAll()" :disabled="syncing"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-400 hover:to-green-500 text-slate-950 font-black text-xs sm:text-sm shadow-lg shadow-emerald-500/20 transition-all disabled:opacity-50">
                    <span x-show="!syncing">⚡ Sinkronkan Seluruh Klub &amp; Timnas</span>
                    <span x-show="syncing" x-text="syncMsg"></span>
                </button>
                <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-200 text-xs sm:text-sm font-semibold border border-slate-700 transition-colors">
                    Kelola di Panel Admin
                </a>
            </div>
        </div>
    </div>

    <div x-show="syncNotice" x-cloak
         class="rounded-2xl border px-4 py-3 text-xs sm:text-sm font-semibold flex items-center justify-between gap-3"
         :class="syncIsError ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800'">
        <span x-text="syncNotice"></span>
        <button type="button" @click="syncNotice = ''" class="font-black opacity-70 hover:opacity-100">✕</button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap items-center gap-3">
        <input type="text" x-model="searchQuery" placeholder="🔍 Cari nama klub, liga, atau negara..." class="flex-1 min-w-[200px] border border-slate-200 bg-slate-50 rounded-xl px-3.5 py-2 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        <div class="flex items-center gap-2">
            <select x-model.number="selectedClubId" class="border border-slate-200 bg-slate-50 rounded-xl px-3 py-2 text-xs font-semibold">
                @foreach($catalog as $c)
                    <option value="{{ $c['id'] }}">{{ $c['nama'] }} ({{ $c['liga'] }})</option>
                @endforeach
            </select>
            <button type="button" @click="syncOne()" :disabled="syncing" class="bg-slate-900 hover:bg-slate-800 disabled:opacity-50 text-white font-bold px-4 py-2 rounded-xl text-xs whitespace-nowrap">
                ↻ Sync 1 Klub
            </button>
        </div>
    </div>

    @if(!empty($leagues))
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('klub.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold border transition {{ !$selectedLiga ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-300' }}">
                Semua Liga
            </a>
            @foreach($leagues as $lg)
                <a href="{{ route('klub.index', ['liga' => $lg['id']]) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold border transition {{ (string)$selectedLiga === (string)$lg['id'] ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-300' }}">
                    @if($lg['logo_url'])
                        <img src="{{ route('api.fotmob.image', ['url' => $lg['logo_url']]) }}" alt="{{ $lg['nama'] }}" class="w-4 h-4 object-contain">
                    @endif
                    <span>{{ $lg['nama'] }} ({{ $lg['jumlah_klub'] }})</span>
                </a>
            @endforeach
        </div>
    @endif

    @if($teams->isEmpty())
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center text-slate-500">
            <div class="text-4xl mb-2">🏟️</div>
            <p class="font-bold text-slate-800">Belum ada klub FotMob yang disinkronkan.</p>
            <p class="text-xs mt-1">Klik tombol <strong>⚡ Muat Seluruh Klub &amp; Timnas</strong> atau <strong>↻ Sync 1 Klub</strong> di atas.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($teams as $t)
                <a href="{{ route('klub.show', $t->id) }}"
                   x-show="!searchQuery || {{ \Illuminate\Support\Js::from(mb_strtolower($t->nama . ' ' . $t->nama_liga . ' ' . $t->negara)) }}.includes(searchQuery.toLowerCase())"
                   class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:border-emerald-400 hover:shadow-md transition-all flex items-center justify-between gap-4 group">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 p-1.5 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                            @if($t->logo_url)
                                <img src="{{ route('api.fotmob.image', ['url' => $t->logo_url]) }}" alt="{{ $t->nama }}" class="w-full h-full object-contain">
                            @else
                                <span>⚽</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 group-hover:text-emerald-700 truncate">{{ $t->nama }}</div>
                            <div class="text-xs text-slate-500 truncate">{{ $t->nama_liga }} · {{ $t->negara }}</div>
                            <div class="flex gap-2 mt-1 text-[10px] font-bold text-slate-400">
                                <span>ATT {{ $t->rating_att ?? 78 }}</span>
                                <span>MID {{ $t->rating_mid ?? 77 }}</span>
                                <span>DEF {{ $t->rating_def ?? 76 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-2xl font-black text-emerald-600">{{ $t->rating_ovr ?? 80 }}</div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">OVR</div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function klubApp() {
    return {
        searchQuery: '',
        selectedClubId: {{ $catalog[0]['id'] ?? 9825 }},
        syncing: false,
        syncMsg: 'Menyinkronkan...',
        syncNotice: '',
        syncIsError: false,
        async syncOne() {
            this.syncing = true;
            this.syncNotice = '';
            this.syncIsError = false;
            this.syncMsg = 'Menarik skuad klub...';
            try {
                const res = await fetch(`/api/fotmob/sync-team/${this.selectedClubId}`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    this.syncNotice = `Berhasil sync ${data.club_name} (${data.players_count} pemain). Memuat ulang...`;
                    setTimeout(() => window.location.reload(), 600);
                } else {
                    this.syncIsError = true;
                    this.syncNotice = data.detail || data.message || `Gagal menyinkronkan klub (HTTP ${res.status}).`;
                }
            } catch (e) {
                this.syncIsError = true;
                this.syncNotice = 'Gagal terhubung ke server saat menyinkronkan klub.';
            } finally {
                this.syncing = false;
            }
        },
        async syncAll() {
            if (!confirm('Sinkronkan katalog lengkap 49 klub & Timnas ke database? Proses ini membutuhkan beberapa detik.')) return;
            this.syncing = true;
            this.syncNotice = '';
            this.syncIsError = false;
            this.syncMsg = 'Sync 49 Klub berjalan...';
            try {
                const res = await fetch('/api/fotmob/seed-all', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && (data.created_clubs ?? 0) > 0) {
                    const errNote = (data.errors && data.errors.length > 0) ? ` (${data.errors.length} gagal)` : '';
                    this.syncNotice = `Selesai! ${data.created_clubs} klub & ${data.total_players} pemain berhasil disinkronkan${errNote}. Memuat ulang...`;
                    setTimeout(() => window.location.reload(), 800);
                } else {
                    this.syncIsError = true;
                    this.syncNotice = data.detail || (data.errors && data.errors[0]) || 'Sinkronisasi gagal. Coba lagi beberapa saat.';
                }
            } catch (e) {
                this.syncIsError = true;
                this.syncNotice = 'Koneksi terputus saat menyinkronkan seluruh klub.';
            } finally {
                this.syncing = false;
            }
        }
    };
}
</script>
@endpush
