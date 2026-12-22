<header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-emerald-100 shadow-xs transition-colors" x-data="{ onlineCount: null }" x-init="
    const fetchOnline = () => fetch('/api/pengunjung/online-count').then(r => r.json()).then(d => { if (typeof d.total_online === 'number') onlineCount = d.total_online; }).catch(() => {});
    fetchOnline(); setInterval(fetchOnline, 10000);
">
    @php
        $navLinks = [
            ['route' => 'home', 'match' => 'home', 'label' => 'Beranda', 'badge' => null, 'icon' => null],
            ['route' => 'klub.index', 'match' => 'klub.*', 'label' => 'Klub & Skuad', 'badge' => null, 'icon' => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>'],
            ['route' => 'tutorial', 'match' => 'tutorial', 'label' => 'Tutorial & Teori', 'badge' => null, 'icon' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>'],
            ['route' => 'pemain.index', 'match' => 'pemain.index', 'label' => 'Daftar Atlet', 'badge' => null, 'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
            ['route' => 'tim.index', 'match' => 'tim.*', 'label' => 'Formasi Tim', 'badge' => null, 'icon' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>'],
            ['route' => 'bandingkan', 'match' => 'bandingkan', 'label' => 'Bandingkan', 'badge' => null, 'icon' => '<path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>'],
            ['route' => 'konsultasi', 'match' => 'konsultasi', 'label' => 'Konsultasi', 'badge' => null, 'icon' => '<path d="M12 8V4H8"/><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v2"/><path d="M9 13v2"/>'],
            ['route' => 'pengujian', 'match' => 'pengujian', 'label' => 'Akurasi CF', 'badge' => null, 'icon' => '<path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/>'],
            ['route' => 'admin.index', 'match' => 'admin.*', 'label' => 'Admin', 'badge' => null, 'icon' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>'],
        ];
    @endphp

    <div class="max-w-[1480px] w-full mx-auto px-3 sm:px-6 h-16 sm:h-[72px] flex items-center justify-between gap-2 sm:gap-3">

        <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 group shrink-0 min-w-0">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform border border-emerald-200 shrink-0">
                <span class="text-lg sm:text-xl">⚽</span>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-1 sm:gap-1.5">
                    <span class="font-black text-slate-900 text-sm sm:text-[17px] tracking-tight group-hover:text-emerald-600 transition-colors truncate">
                        FOOTBALL<span class="text-emerald-600">EXPERT</span>
                    </span>
                    <span class="text-[9px] sm:text-[10px] bg-emerald-100 text-emerald-800 font-bold px-1.5 py-0.5 rounded border border-emerald-200 leading-none shrink-0">
                        PRO
                    </span>
                </div>
                <p class="hidden sm:block text-[11px] text-slate-500 leading-none mt-0.5">Sistem Pakar Posisi Sepak Bola</p>
            </div>
        </a>

        <nav class="hidden xl:flex items-center justify-center gap-0.5 flex-1 min-w-0 overflow-x-auto no-scrollbar px-1">
            @foreach($navLinks as $item)
                @php $isActive = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="shrink-0 whitespace-nowrap px-2 py-2 rounded-xl text-[13px] font-semibold transition-all flex items-center gap-1 {{ $isActive ? 'bg-emerald-50 text-emerald-800 border border-emerald-300 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                    @if($item['icon'])
                        <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-emerald-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                    @endif
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2 shrink-0">
            <a x-show="onlineCount !== null" x-cloak href="{{ route('admin.index') }}"
               title="Pengunjung online saat ini"
               class="whitespace-nowrap flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-emerald-50 border border-slate-200 hover:border-emerald-300 text-xs font-bold text-slate-700 hover:text-emerald-800 transition-all">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <span><span x-text="onlineCount"></span> <span class="hidden 2xl:inline">Online</span></span>
            </a>

            <a href="{{ route('pemain.create') }}"
               class="whitespace-nowrap flex items-center gap-1.5 text-[13px] bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 text-white font-bold px-4 py-2.5 rounded-xl transition-all shadow-md shadow-emerald-500/20 hover:scale-105">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                <span class="hidden 2xl:inline">Mulai</span><span>Tes Atlet</span>
            </a>
        </div>
    </div>

    <div class="xl:hidden flex items-center justify-start gap-1.5 overflow-x-auto px-3 sm:px-4 py-2 border-t border-slate-200 bg-white/95 no-scrollbar">
        @foreach($navLinks as $item)
            @php $isActive = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               class="shrink-0 whitespace-nowrap px-3 py-2 rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5 {{ $isActive ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                @if($item['icon'])
                    <svg class="w-3.5 h-3.5 shrink-0 {{ $isActive ? 'text-emerald-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                @endif
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</header>
