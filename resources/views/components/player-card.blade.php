@php
    $ovr = $ovr ?? 0;
    $posisi = $posisi ?? '-';
    $nama = $nama ?? 'Pemain';
    $foto = $foto ?? null;
    $stats = $stats ?? [];
    $isKiper = ($posisi === 'KIPER');
    $statKeys = $isKiper ? ['DIV', 'HAN', 'KIC', 'REF', 'SPD', 'POS'] : ['PAC', 'SHO', 'PAS', 'DRI', 'DEF', 'PHY'];
    $shortPos = match($posisi) {
        'KIPER' => 'GK',
        'BEK_TENGAH' => 'CB',
        'BEK_SAYAP' => 'FB',
        'GELANDANG_BERTAHAN' => 'CDM',
        'GELANDANG_SERANG' => 'CAM',
        'WINGER' => 'WG',
        'STRIKER' => 'ST',
        default => 'POS',
    };
    $cardBg = $ovr >= 80
        ? 'from-amber-200 via-yellow-100 to-amber-300 border-amber-400 text-amber-950'
        : ($ovr >= 65
            ? 'from-slate-200 via-slate-100 to-slate-300 border-slate-400 text-slate-900'
            : 'from-orange-200 via-amber-100 to-orange-300 border-orange-400 text-orange-950');
@endphp

<div class="relative w-64 mx-auto rounded-3xl bg-gradient-to-br {{ $cardBg }} border-2 p-5 shadow-xl select-none">
    @if(!empty($isSimulasi))
        <span class="absolute -top-2.5 right-4 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow">SIMULASI</span>
    @endif

    <div class="flex items-start justify-between">
        <div class="text-center">
            <div class="text-4xl font-black leading-none">{{ $ovr }}</div>
            <div class="text-xs font-extrabold tracking-widest mt-1">{{ $shortPos }}</div>
        </div>
        @php
            $isProxyFoto = $foto && (
                str_starts_with($foto, 'https://images.fotmob.com/') ||
                str_starts_with($foto, 'https://r2.thesportsdb.com/') ||
                str_starts_with($foto, 'https://www.thesportsdb.com/') ||
                str_starts_with($foto, 'https://a.espncdn.com/') ||
                str_starts_with($foto, 'https://thumb.wikimedia.org/') ||
                str_starts_with($foto, 'https://upload.wikimedia.org/')
            );
            $fotoSrc = $foto ? ($isProxyFoto ? route('api.fotmob.image', ['url' => $foto]) : $foto) : null;
            $nameParts = preg_split('/\s+/', trim($nama));
            $cardInitials = count($nameParts) >= 2 ? strtoupper(substr($nameParts[0], 0, 1) . substr(end($nameParts), 0, 1)) : strtoupper(substr($nama, 0, 2));
        @endphp
        <div class="w-24 h-24 rounded-2xl overflow-hidden bg-white/60 border border-white/80 flex items-center justify-center shadow-inner">
            @if($fotoSrc)
                <img src="{{ $fotoSrc }}" alt="{{ $nama }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                <span class="text-2xl font-black opacity-75" style="display:none">{{ $cardInitials }}</span>
            @else
                <span class="text-2xl font-black opacity-75">{{ $cardInitials }}</span>
            @endif
        </div>
    </div>

    <div class="mt-3 pt-2 border-t border-black/15 text-center">
        <div class="font-black text-base uppercase tracking-wide truncate">{{ $nama }}</div>
    </div>

    <div class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1.5 text-sm font-bold border-t border-black/15 pt-3">
        @foreach($statKeys as $key)
            <div class="flex items-center justify-between">
                <span class="opacity-75 text-xs">{{ $key }}</span>
                <span>{{ $stats[$key] ?? '–' }}</span>
            </div>
        @endforeach
    </div>
</div>
