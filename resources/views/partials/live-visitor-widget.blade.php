<div class="fixed bottom-4 right-4 z-50 flex flex-col items-end space-y-2 pointer-events-none" x-data="liveVisitorWidget()" x-init="init()">

    <div x-show="newVisitor" x-cloak x-transition
         class="pointer-events-auto bg-white/95 backdrop-blur-md border-2 border-emerald-500 rounded-2xl p-3 shadow-2xl flex items-center gap-3 max-w-sm mb-1 ring-4 ring-emerald-500/20">
        <div class="shrink-0 relative inline-flex flex-col items-center">
            <div class="relative w-11 h-11 rounded-full bg-gradient-to-b from-white via-slate-100 to-slate-300 border-2 border-slate-900 shadow-md flex items-center justify-center animate-bounce">
                <svg viewBox="0 0 100 100" class="w-full h-full fill-slate-900 opacity-85">
                    <polygon points="50,30 65,42 59,60 41,60 35,42"/>
                    <polygon points="50,5 30,12 25,28 42,22 50,5" class="fill-slate-800"/>
                    <polygon points="50,5 58,22 75,28 70,12 50,5" class="fill-slate-800"/>
                </svg>
                <div class="absolute top-[32%] flex items-center gap-1.5 z-10">
                    <div class="w-1.5 h-2 bg-slate-950 rounded-full relative"><span class="w-0.5 h-0.5 bg-white rounded-full absolute top-0.5 left-0.5"></span></div>
                    <div class="w-1.5 h-2 bg-slate-950 rounded-full relative"><span class="w-0.5 h-0.5 bg-white rounded-full absolute top-0.5 left-0.5"></span></div>
                </div>
                <div class="absolute top-[52%] w-2 h-1 border-b-2 border-slate-900 rounded-full z-10"></div>
            </div>
        </div>
        <div class="flex-1 pr-2">
            <div class="flex items-center gap-1.5">
                <span class="text-xs font-black text-slate-900">Ada Kunjungan Baru!</span>
                <span class="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-1.5 rounded-full border border-emerald-300">Live</span>
            </div>
            <p class="text-xs text-slate-600 mt-0.5 leading-tight">
                Karakter <strong class="text-emerald-700" x-text="newVisitor?.nama_guest"></strong> baru saja menghampiri website!
            </p>
            <p class="text-[10px] text-slate-400 mt-1 font-mono">
                Membuka: <span class="text-sky-600 font-bold" x-text="newVisitor?.halaman"></span>
            </p>
        </div>
        <button type="button" @click="newVisitor = null" class="p-1 text-slate-400 hover:text-slate-600 self-start text-xs font-bold">✕</button>
    </div>

    <div x-show="isOpen" x-cloak x-transition
         class="pointer-events-auto bg-white/95 backdrop-blur-md border border-slate-200/90 rounded-3xl p-4 shadow-2xl w-[calc(100vw-2rem)] max-w-80 text-slate-900 mb-2">
        <div class="flex items-center justify-between border-b border-slate-100 pb-2.5 mb-3">
            <div class="flex items-center gap-2">
                <span class="text-lg">🏟️</span>
                <div>
                    <h3 class="text-xs font-black text-slate-900">Arena Lapangan Live</h3>
                    <p class="text-[10px] text-slate-500">Karakter bola visitor yang sedang online</p>
                </div>
            </div>
            <button type="button" @click="isOpen = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 text-xs font-bold">✕</button>
        </div>

        <div class="relative h-32 rounded-2xl tactical-pitch border-2 border-emerald-400/60 overflow-hidden p-3 shadow-inner flex items-center justify-around">
            <div class="absolute inset-0 pointer-events-none opacity-40">
                <div class="absolute top-1/2 left-0 right-0 h-0.5 bg-white -translate-y-1/2"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 border-2 border-white rounded-full"></div>
            </div>

            <template x-if="guests.length === 0">
                <div class="relative z-10 text-center text-white/90 text-xs flex flex-col items-center">
                    <div class="relative w-11 h-11 rounded-full bg-gradient-to-b from-white via-slate-100 to-slate-300 border-2 border-slate-900 shadow-md flex items-center justify-center animate-bounce">
                        <span class="absolute -top-2.5 -right-1 text-xs animate-spin" style="animation-duration: 8s;">⭐</span>
                        <div class="absolute top-[32%] flex items-center gap-1.5">
                            <div class="w-1.5 h-2 bg-slate-950 rounded-full"></div>
                            <div class="w-1.5 h-2 bg-slate-950 rounded-full"></div>
                        </div>
                        <div class="absolute top-[54%] w-2 h-1 border-b-2 border-slate-900 rounded-full"></div>
                    </div>
                    <div class="w-6 h-1.5 bg-slate-950/25 rounded-full blur-[1px] mt-0.5 animate-pulse"></div>
                    <p class="text-[10px] font-bold mt-1" x-text="'Kamu: ' + myGuestName"></p>
                </div>
            </template>

            <template x-for="(g, idx) in guests.slice(0, 4)" :key="g.session_id">
                <div class="relative z-10 flex flex-col items-center">
                    <div class="relative w-9 h-9 rounded-full bg-gradient-to-b from-white via-slate-100 to-slate-300 border-2 border-slate-900 shadow-md flex items-center justify-center animate-bounce" :style="`animation-delay: ${idx * 150}ms`">
                        <span x-show="g.nama_guest === myGuestName" class="absolute -top-2.5 -right-1 text-xs animate-spin" style="animation-duration: 8s;">⭐</span>
                        <div class="absolute top-[32%] flex items-center gap-1">
                            <div class="w-1.5 h-1.5 bg-slate-950 rounded-full"></div>
                            <div class="w-1.5 h-1.5 bg-slate-950 rounded-full"></div>
                        </div>
                        <div class="absolute top-[55%] w-2 h-1 border-b-2 border-slate-900 rounded-full"></div>
                    </div>
                    <div class="w-5 h-1 bg-slate-950/25 rounded-full blur-[1px] mt-0.5 animate-pulse"></div>
                    <span class="text-[9px] font-bold text-white bg-slate-900/80 px-1.5 py-0.5 rounded-full mt-1 border border-white/20 whitespace-nowrap"
                          x-text="g.nama_guest === myGuestName ? (g.nama_guest + ' (Kamu)') : g.nama_guest"></span>
                </div>
            </template>
        </div>

        <div class="mt-3 space-y-1.5 max-h-36 overflow-y-auto pr-1 text-xs">
            <template x-for="g in guests" :key="g.session_id">
                <div class="p-2 rounded-xl flex items-center justify-between gap-2 border"
                     :class="g.nama_guest === myGuestName ? 'bg-emerald-50 border-emerald-200 text-emerald-950 font-bold' : 'bg-slate-50 border-slate-200/80 text-slate-800'">
                    <div class="flex items-center gap-2 truncate">
                        <span>⚽</span>
                        <div class="truncate">
                            <div class="flex items-center gap-1.5">
                                <span class="font-bold text-[11px] truncate" x-text="g.nama_guest"></span>
                                <span x-show="g.nama_guest === myGuestName" class="text-[9px] bg-emerald-200 text-emerald-900 px-1 rounded font-bold">Kamu</span>
                                <span x-show="g.is_vm" class="text-[8px] bg-purple-100 text-purple-800 px-1 rounded font-black" x-text="'🖥️ ' + g.vm_type"></span>
                            </div>
                            <span class="text-[10px] text-slate-500 font-mono block truncate" x-text="'di ' + g.halaman"></span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0 animate-pulse"></span>
                </div>
            </template>
        </div>
    </div>

    <button type="button" @click="isOpen = !isOpen"
            class="pointer-events-auto group flex items-center gap-2.5 bg-white/95 hover:bg-emerald-50 backdrop-blur-md border-2 border-emerald-500 rounded-full pl-2 pr-4 py-1.5 shadow-xl hover:scale-105 active:scale-95 transition-all">
        <div class="relative w-9 h-9 rounded-full bg-gradient-to-b from-white via-slate-100 to-slate-300 border-2 border-slate-900 flex items-center justify-center animate-bounce">
            <div class="absolute top-[30%] flex items-center gap-1">
                <div class="w-1.5 h-1.5 bg-slate-950 rounded-full"></div>
                <div class="w-1.5 h-1.5 bg-slate-950 rounded-full"></div>
            </div>
            <div class="absolute top-[56%] w-2 h-1 border-b-2 border-slate-900 rounded-full"></div>
        </div>
        <div class="text-left">
            <div class="flex items-center gap-1.5">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="text-xs font-black text-slate-900" x-text="(guests.length || 1) + ' Online'"></span>
            </div>
            <div class="text-[10px] text-emerald-700 font-bold leading-none">Arena Live</div>
        </div>
    </button>
</div>

<script>
function liveVisitorWidget() {
    return {
        guests: [],
        myGuestName: 'Guest_...',
        isOpen: false,
        newVisitor: null,
        knownIds: new Set(),
        initialLoad: true,
        init() {
            const sid = sessionStorage.getItem('pakarbola_sid') || '';
            if (sid) {
                let val = 0;
                for (let i = 0; i < sid.length; i++) {
                    val = (val * 31 + sid.charCodeAt(i)) & 0x7fffffff;
                }
                this.myGuestName = 'Guest_' + ((val % 900) + 100);
            }
            const fetchGuests = () => {
                fetch('/api/pengunjung/live-guests')
                    .then(r => r.json())
                    .then(d => {
                        if (d && Array.isArray(d.guests)) {
                            if (!this.initialLoad) {
                                for (const g of d.guests) {
                                    if (!this.knownIds.has(g.session_id) && g.nama_guest !== this.myGuestName) {
                                        this.newVisitor = g;
                                        setTimeout(() => { this.newVisitor = null; }, 6500);
                                        break;
                                    }
                                }
                            }
                            d.guests.forEach(g => this.knownIds.add(g.session_id));
                            this.guests = d.guests;
                            this.initialLoad = false;
                        }
                    }).catch(() => {});
            };
            setTimeout(fetchGuests, 800);
            setInterval(fetchGuests, 6000);
        }
    };
}
</script>
