@extends('layouts.app')

@section('title', 'Panel Admin Basis Pengetahuan — PakarBola CF')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8" x-data="{
    tab: 'aturan',
    visitorStats: { total_online: 0, total_sesi: 0, pengunjung: [] },
    visitorLoading: false,
    async loadVisitors() {
        this.visitorLoading = true;
        try {
            const r = await fetch('/api/pengunjung/stats', { headers: { 'Accept': 'application/json' } });
            if (r.ok) this.visitorStats = await r.json();
        } finally {
            this.visitorLoading = false;
        }
    }
}">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Panel Admin — Akuisisi Pengetahuan</h1>
            <p class="text-sm text-slate-600">Setiap perubahan di sini langsung memengaruhi mesin inferensi secara real-time.</p>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold px-4 py-2 rounded-xl text-sm">Keluar ({{ session('admin_username') }})</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-1.5 flex flex-wrap gap-1 mb-6 shadow-sm">
        <button @click="tab = 'aturan'" :class="tab === 'aturan' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-sm font-bold">Aturan CF ({{ $aturan->count() }})</button>
        <button @click="tab = 'atribut'" :class="tab === 'atribut' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-sm font-bold">Norma Atribut ({{ $atribut->count() }})</button>
        <button @click="tab = 'ovr'" :class="tab === 'ovr' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-sm font-bold">Bobot OVR</button>
        <button @click="tab = 'data'" :class="tab === 'data' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-sm font-bold">Data Dummy &amp; Impor CSV</button>
        <button @click="tab = 'pengunjung'; loadVisitors()" :class="tab === 'pengunjung' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-sm font-bold">Pengunjung Live</button>
    </div>

    <div x-show="tab === 'aturan'" class="space-y-6">
        <form method="POST" action="{{ route('admin.aturan.store') }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Posisi</label>
                <select name="id_posisi" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
                    @foreach($posisi as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Atribut</label>
                <select name="id_atribut" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
                    @foreach($atribut as $a)
                        <option value="{{ $a->id }}">{{ $a->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">CF Pakar (0.01 - 1.00)</label>
                <input type="number" step="0.01" min="0.01" max="1.00" name="cf_pakar" value="0.70" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Ambang Skor (1-99)</label>
                <input type="number" min="1" max="99" name="ambang_skor" value="60" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-4 py-2 rounded-xl text-xs">+ Tambah Rule</button>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-2">Posisi</th>
                        <th class="py-2">Atribut</th>
                        <th class="py-2">CF Pakar</th>
                        <th class="py-2">Ambang</th>
                        <th class="py-2">Aktif</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($aturan as $r)
                        <tr>
                            <td class="py-2 font-bold">{{ $r->posisi_nama }}</td>
                            <td class="py-2">{{ $r->atribut_nama }}</td>
                            <td class="py-2" colspan="3">
                                <form method="POST" action="{{ route('admin.aturan.update', $r->id) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" step="0.01" min="0.01" max="1.00" name="cf_pakar" value="{{ $r->cf_pakar }}" class="w-20 border border-slate-300 rounded px-2 py-1">
                                    <input type="number" min="1" max="99" name="ambang_skor" value="{{ $r->ambang_skor }}" class="w-16 border border-slate-300 rounded px-2 py-1">
                                    <input type="checkbox" name="aktif" value="1" @checked($r->aktif)>
                                    <button type="submit" class="bg-slate-800 text-white px-2.5 py-1 rounded font-semibold">Simpan</button>
                                </form>
                            </td>
                            <td class="py-2">
                                <form method="POST" action="{{ route('admin.aturan.delete', $r->id) }}" onsubmit="return confirm('Hapus rule ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 font-bold hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="tab === 'atribut'" x-cloak class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="py-2">Kode</th>
                    <th class="py-2">Nama, Satuan, Skor 1/99, Valid Min/Maks, Sumber Norma</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($atribut as $a)
                    <tr>
                        <td class="py-2 font-bold align-top">{{ $a->kode }}</td>
                        <td class="py-2">
                            <form method="POST" action="{{ route('admin.atribut.update', $a->id) }}" class="grid grid-cols-2 sm:grid-cols-6 gap-2 items-center">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nama" value="{{ $a->nama }}" class="border border-slate-300 rounded px-2 py-1">
                                <input type="text" name="satuan" value="{{ $a->satuan }}" class="border border-slate-300 rounded px-2 py-1">
                                <input type="number" step="any" name="nilai_skor_1" value="{{ $a->nilai_skor_1 }}" title="Skor 1" class="border border-slate-300 rounded px-2 py-1">
                                <input type="number" step="any" name="nilai_skor_99" value="{{ $a->nilai_skor_99 }}" title="Skor 99" class="border border-slate-300 rounded px-2 py-1">
                                <input type="number" step="any" name="nilai_valid_min" value="{{ $a->nilai_valid_min }}" title="Valid Min" class="border border-slate-300 rounded px-2 py-1">
                                <input type="number" step="any" name="nilai_valid_maks" value="{{ $a->nilai_valid_maks }}" title="Valid Maks" class="border border-slate-300 rounded px-2 py-1">
                                <input type="text" name="sumber_norma" value="{{ $a->sumber_norma }}" placeholder="Sumber norma" class="col-span-2 sm:col-span-5 border border-slate-300 rounded px-2 py-1">
                                <button type="submit" class="bg-slate-800 text-white px-3 py-1 rounded font-semibold">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div x-show="tab === 'ovr'" x-cloak class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm overflow-x-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($bobotOvr->groupBy('posisi_nama') as $posNama => $items)
                <div class="border border-slate-200 rounded-xl p-4 space-y-2">
                    <h3 class="font-bold text-slate-900 text-sm">{{ $posNama }}</h3>
                    @foreach($items as $bo)
                        <form method="POST" action="{{ route('admin.bobot_ovr.update') }}" class="flex items-center justify-between gap-2 text-xs">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id_posisi" value="{{ $bo->id_posisi }}">
                            <input type="hidden" name="id_stat" value="{{ $bo->id_stat }}">
                            <span class="font-semibold w-14">{{ $bo->stat_kode }}</span>
                            <input type="number" step="0.01" min="0" max="1" name="bobot" value="{{ $bo->bobot }}" class="w-20 border border-slate-300 rounded px-2 py-1">
                            <button type="submit" class="bg-slate-800 text-white px-2.5 py-1 rounded">Simpan</button>
                        </form>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div x-show="tab === 'data'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="font-bold text-lg text-slate-900">Kelola Data Dummy Benchmark</h3>
            <p class="text-xs text-slate-600">Saat ini ada <strong>{{ $jumlahDummy }}</strong> pemain dummy dan <strong>{{ $jumlahAsli }}</strong> pemain asli.</p>
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="{{ route('admin.dummy.muat') }}">
                    @csrf
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-4 py-2 rounded-xl text-sm">Muat Dataset Dummy</button>
                </form>
                <form method="POST" action="{{ route('admin.dummy.hapus') }}" onsubmit="return confirm('Hapus semua pemain dummy? Data asli tidak tersentuh.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white font-bold px-4 py-2 rounded-xl text-sm">Hapus Semua Dummy</button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h3 class="font-bold text-lg text-slate-900">Impor CSV &amp; Ekspor JSON</h3>
            <div class="flex gap-3 text-xs">
                <a href="{{ route('impor.template') }}" class="text-emerald-700 font-bold hover:underline">Unduh Template CSV</a>
                <span>·</span>
                <a href="{{ route('admin.ekspor') }}" class="text-sky-700 font-bold hover:underline">Ekspor Semua Pemain (JSON)</a>
            </div>
            <form method="POST" action="{{ route('admin.impor') }}" enctype="multipart/form-data" class="flex gap-2">
                @csrf
                <input type="file" name="file" accept=".csv" required class="flex-1 text-xs border border-slate-300 rounded-xl p-2">
                <button type="submit" class="bg-slate-900 text-white font-bold px-4 py-2 rounded-xl text-xs">Impor CSV</button>
            </form>
        </div>
    </div>

    <div x-show="tab === 'pengunjung'" x-cloak class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-lg text-slate-900">Monitoring Pengunjung Live</h3>
                <p class="text-xs text-slate-500">
                    Online saat ini: <strong class="text-emerald-700" x-text="visitorStats.total_online"></strong> ·
                    Total sesi (24 jam): <strong x-text="visitorStats.total_sesi"></strong>
                </p>
            </div>
            <button type="button" @click="loadVisitors()" :disabled="visitorLoading" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-3.5 py-2 rounded-xl text-xs">
                <span x-show="!visitorLoading">↻ Segarkan</span>
                <span x-show="visitorLoading">Memuat...</span>
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-2">Guest</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Halaman</th>
                        <th class="py-2">Perangkat</th>
                        <th class="py-2">IP</th>
                        <th class="py-2">Terakhir Aktif</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-if="visitorStats.pengunjung.length === 0">
                        <tr><td colspan="6" class="py-6 text-center text-slate-400">Belum ada aktivitas pengunjung tercatat.</td></tr>
                    </template>
                    <template x-for="v in visitorStats.pengunjung" :key="v.session_id">
                        <tr>
                            <td class="py-2 font-bold text-slate-900" x-text="v.nama_guest"></td>
                            <td class="py-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                      :class="v.is_online ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'"
                                      x-text="v.is_online ? 'Online' : 'Offline'"></span>
                            </td>
                            <td class="py-2 font-mono text-sky-700" x-text="v.halaman"></td>
                            <td class="py-2" x-text="v.perangkat + (v.is_vm ? ' (' + v.vm_type + ')' : '')"></td>
                            <td class="py-2 font-mono text-slate-500" x-text="v.ip"></td>
                            <td class="py-2 text-slate-500" x-text="v.waktu_terakhir + ' (' + v.detik_terakhir + 'd lalu)'"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
