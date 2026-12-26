@extends('layouts.app')

@section('title', 'Database Pemain & Atlet — FootballExpert Pro')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 pb-16">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-emerald-700 mb-1 inline-flex items-center gap-1 font-medium transition-colors">
                ← Beranda
            </a>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Database Pemain &amp; Atlet</h1>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-black border border-emerald-300">
                    {{ $pemain->total() }} Pemain
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Data atlet mandiri dan skuad klub yang tersimpan di basis data
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('klub.index') }}" class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold px-3.5 py-2 rounded-xl text-xs transition-all shadow-xs">
                <span>🏆 Lihat Klub &amp; Skuad</span>
            </a>
            <a href="{{ route('pemain.create') }}" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-4 py-2 rounded-xl text-xs transition-all shadow-md shadow-emerald-600/20">
                <span>+ Tambah Atlet Mandiri</span>
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('pemain.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-xs mb-6 flex flex-wrap items-center gap-3">
        <input type="text" name="q" value="{{ $q }}" placeholder="🔍 Cari nama pemain..." class="flex-1 min-w-[200px] border border-slate-200 bg-slate-50 rounded-xl px-3.5 py-2 text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <select name="posisi_id" class="border border-slate-200 bg-slate-50 rounded-xl px-3.5 py-2 text-xs font-medium">
            <option value="">Semua Posisi</option>
            @foreach($posisiList as $pos)
                <option value="{{ $pos->id }}" @selected((string)$posisiId === (string)$pos->id)>{{ $pos->nama }}</option>
            @endforeach
        </select>
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="dummy" value="1" @checked($tampilkanDummy) class="rounded text-emerald-600">
            <span>Dataset Dummy Benchmark</span>
        </label>
        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-2 rounded-xl text-xs">Filter</button>
    </form>

    @if($pemain->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            <p class="font-bold text-slate-800">Belum ada data pemain pada filter ini.</p>
            <a href="{{ route('pemain.create') }}" class="inline-block mt-3 text-emerald-600 font-bold text-sm hover:underline">Input pemain baru sekarang →</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @foreach($pemain as $p)
                @php
                    $isProxyable = $p->foto_path && (
                        str_starts_with($p->foto_path, 'https://images.fotmob.com/') ||
                        str_starts_with($p->foto_path, 'https://r2.thesportsdb.com/') ||
                        str_starts_with($p->foto_path, 'https://www.thesportsdb.com/') ||
                        str_starts_with($p->foto_path, 'https://a.espncdn.com/') ||
                        str_starts_with($p->foto_path, 'https://thumb.wikimedia.org/') ||
                        str_starts_with($p->foto_path, 'https://upload.wikimedia.org/')
                    );
                    $fotoUrl = $p->foto_path ? ($isProxyable ? route('api.fotmob.image', ['url' => $p->foto_path]) : $p->foto_path) : null;
                    $parts = preg_split('/\s+/', trim($p->nama));
                    $inisial = count($parts) >= 2 ? strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1)) : strtoupper(substr($p->nama, 0, 2));
                @endphp
                <a href="{{ route('pemain.show', $p->id) }}" class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs hover:border-emerald-400 hover:shadow-md transition-all flex items-center justify-between gap-3 group">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white font-black text-sm border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                            @if($fotoUrl)
                                <img src="{{ $fotoUrl }}" alt="{{ $p->nama }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                            @else
                                <span>{{ $inisial }}</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 group-hover:text-emerald-700 text-sm truncate">{{ $p->nama }}</div>
                            <div class="text-xs text-slate-500 flex items-center gap-1.5 mt-0.5">
                                <span>{{ $p->posisi_asli_nama ?? 'Belum ada label' }}</span>
                                @if($p->is_dummy)
                                    <span class="bg-amber-100 text-amber-800 px-1.5 py-0.5 rounded text-[10px] font-bold">Dummy</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <span class="shrink-0 bg-emerald-50 group-hover:bg-emerald-600 text-emerald-700 group-hover:text-white font-bold text-xs px-3 py-1.5 rounded-xl transition-colors">
                        Detail ›
                    </span>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $pemain->links() }}
        </div>
    @endif
</div>
@endsection
