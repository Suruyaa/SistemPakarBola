@extends('layouts.app')

@section('title', $tim['nama'] . ' — Skuad & Rating CF')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200 p-2 flex items-center justify-center">
                @if($tim['logo_url'])
                    <img src="{{ route('api.fotmob.image', ['url' => $tim['logo_url']]) }}" alt="{{ $tim['nama'] }}" class="w-full h-full object-contain">
                @endif
            </div>
            <div>
                <a href="{{ route('klub.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">← Kembali ke Daftar Klub</a>
                <h1 class="text-2xl font-black text-slate-900">{{ $tim['nama'] }}</h1>
                <div class="text-sm text-slate-500">{{ $tim['nama_liga'] }} · {{ $tim['negara'] }} · {{ $tim['jumlah_pemain'] }} Pemain</div>
            </div>
        </div>
        <div class="flex gap-3 text-center">
            <div class="bg-emerald-50 px-4 py-2 rounded-xl"><div class="text-xs text-emerald-700 font-bold">OVR</div><div class="text-2xl font-black text-emerald-700">{{ $tim['rating_ovr'] }}</div></div>
            <div class="bg-slate-50 px-3 py-2 rounded-xl"><div class="text-xs text-slate-500 font-bold">ATT</div><div class="text-xl font-black">{{ $tim['rating_att'] }}</div></div>
            <div class="bg-slate-50 px-3 py-2 rounded-xl"><div class="text-xs text-slate-500 font-bold">MID</div><div class="text-xl font-black">{{ $tim['rating_mid'] }}</div></div>
            <div class="bg-slate-50 px-3 py-2 rounded-xl"><div class="text-xs text-slate-500 font-bold">DEF</div><div class="text-xl font-black">{{ $tim['rating_def'] }}</div></div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($tim['skuad'] as $p)
            @php
                $fp = $p['foto_path'] ?? null;
                $isProxyable = $fp && (
                    str_starts_with($fp, 'https://images.fotmob.com/') ||
                    str_starts_with($fp, 'https://r2.thesportsdb.com/') ||
                    str_starts_with($fp, 'https://www.thesportsdb.com/') ||
                    str_starts_with($fp, 'https://a.espncdn.com/') ||
                    str_starts_with($fp, 'https://thumb.wikimedia.org/') ||
                    str_starts_with($fp, 'https://upload.wikimedia.org/')
                );
                $fotoSrc = $fp ? ($isProxyable ? route('api.fotmob.image', ['url' => $fp]) : $fp) : null;
                $parts = preg_split('/\s+/', trim($p['nama']));
                $inisial = count($parts) >= 2 ? strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1)) : strtoupper(substr($p['nama'], 0, 2));
            @endphp
            <a href="{{ route('pemain.show', $p['id']) }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm hover:border-emerald-400 transition flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white font-black text-sm overflow-hidden shrink-0 flex items-center justify-center">
                        @if($fotoSrc)
                            <img src="{{ $fotoSrc }}" alt="{{ $p['nama'] }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                            <span style="display:none">{{ $inisial }}</span>
                        @else
                            <span>{{ $inisial }}</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-slate-900 text-sm truncate">{{ $p['nama'] }}</div>
                        <div class="text-xs text-slate-500">{{ str_replace('_', ' ', $p['posisi_asli']) }} · #{{ $p['nomor_punggung'] ?? '-' }}</div>
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <div class="text-xl font-black text-emerald-600">{{ $p['ovr'] }}</div>
                    <div class="text-[10px] font-bold text-slate-400">OVR</div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection
