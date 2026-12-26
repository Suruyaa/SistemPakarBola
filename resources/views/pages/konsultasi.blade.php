@extends('layouts.app')

@section('title', 'Coach Pro · Konsultasi AI — FootballExpert Pro')

@section('content')
<div class="h-[calc(100vh-74px)] bg-gradient-to-b from-slate-100 via-slate-50 to-slate-100 text-slate-900 p-2.5 sm:p-4 flex flex-col overflow-hidden" x-data="konsultasiApp()">
    <div class="max-w-4xl w-full mx-auto flex-1 min-h-0 flex flex-col gap-2.5">

        <div class="bg-white border border-slate-200/90 rounded-2xl px-4 py-3 flex items-center justify-between gap-3 shadow-xs shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 via-teal-600 to-green-600 flex items-center justify-center text-xl shadow-sm border border-emerald-300 text-white shrink-0">
                    ⚽
                </div>
                <div>
                    <h1 class="text-sm sm:text-base font-black text-slate-900 tracking-tight leading-tight">Konsultasi Taktik &amp; Latihan</h1>
                    <p class="text-[11px] text-slate-500">Diskusi analisis posisi Certainty Factor, program latihan fisik, dan taktik sepak bola</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($pemain->isNotEmpty())
                    <select x-model="idPemain" title="Sertakan konteks atlet" class="border border-slate-200 bg-slate-50 rounded-xl px-2.5 py-1.5 text-xs font-semibold text-slate-700 max-w-[160px]">
                        <option value="">Umum (Tanpa Atlet)</option>
                        @foreach($pemain as $pm)
                            <option value="{{ $pm->id }}">{{ $pm->nama }}</option>
                        @endforeach
                    </select>
                @endif
                <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer" title="Aktifkan pencarian berita terbaru">
                    <input type="checkbox" x-model="aktifkanWeb" class="rounded text-emerald-600">
                    <span>Web</span>
                </label>
                <button type="button" @click="resetChat()" title="Mulai obrolan baru"
                        class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-bold">
                    ↻ Reset
                </button>
            </div>
        </div>

        <div class="flex-1 min-h-0 bg-white border border-slate-200/90 rounded-2xl p-4 overflow-y-auto space-y-3 shadow-xs" id="chatBox">
            <template x-for="(m, idx) in messages" :key="idx">
                <div class="flex items-start gap-3" :class="m.role === 'user' ? 'justify-end' : 'justify-start'">
                    <div x-show="m.role === 'assistant'" class="w-8 h-8 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 border border-emerald-300 flex items-center justify-center text-sm shrink-0 text-white">
                        ⚽
                    </div>

                    <div class="max-w-[88%] sm:max-w-[80%] rounded-2xl p-4 text-xs sm:text-sm leading-relaxed relative group transition-all"
                         :class="m.role === 'user' ? 'bg-gradient-to-r from-emerald-600 to-green-600 text-white rounded-tr-none shadow-md' : 'bg-slate-50 text-slate-800 border border-slate-200/90 rounded-tl-none shadow-xs'">
                        <div class="space-y-1.5" x-html="formatMarkdown(m.text, m.role === 'user')"></div>

                        <template x-if="m.sumber_web && m.sumber_web.length > 0">
                            <div class="mt-4 pt-3 border-t border-slate-200/80">
                                <div class="text-[11px] font-bold text-sky-800 mb-2">🌐 Sumber Berita Terverifikasi (Live Web Search):</div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <template x-for="(s, sIdx) in m.sumber_web" :key="sIdx">
                                        <a :href="s.url" target="_blank" rel="noopener noreferrer"
                                           class="p-2.5 rounded-xl bg-white hover:bg-sky-50/60 border border-slate-200 hover:border-sky-300 transition-all text-left flex flex-col justify-between">
                                            <span class="font-bold text-[11px] text-slate-900 line-clamp-1" x-text="s.judul"></span>
                                            <p x-show="s.ringkasan" class="text-[10px] text-slate-500 line-clamp-2 leading-tight mt-1" x-text="s.ringkasan"></p>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <div class="flex items-center justify-between gap-2 mt-2 pt-1 border-t border-black/5">
                            <span class="text-[10px]" :class="m.role === 'user' ? 'text-emerald-100' : 'text-slate-400'" x-text="m.time"></span>
                            <button type="button" @click="copyMsg(m.text, idx)" class="text-[10px] opacity-70 hover:opacity-100" x-text="copiedIdx === idx ? '✓ Tersalin' : 'Salin'"></button>
                        </div>
                    </div>

                    <div x-show="m.role === 'user'" class="w-8 h-8 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-[10px] shrink-0 font-black text-white">
                        Coach
                    </div>
                </div>
            </template>

            <div x-show="loading" x-cloak class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 border border-emerald-300 flex items-center justify-center text-sm shrink-0 animate-bounce">⚽</div>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl rounded-tl-none p-3.5 text-xs text-slate-700">
                    <div class="font-semibold text-emerald-700">Sedang menganalisis pertanyaan...</div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto py-0.5 text-xs no-scrollbar shrink-0">
            <span class="text-slate-500 shrink-0 font-bold text-[11px]">✨ Topik Cepat:</span>
            <template x-for="(s, idx) in suggestions" :key="idx">
                <button type="button" @click="kirim(s.query)" :disabled="loading"
                        class="shrink-0 bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 border border-slate-200 hover:border-emerald-300 px-3 py-1.5 rounded-full transition-all disabled:opacity-50 flex items-center gap-1.5">
                    <span x-text="s.icon"></span>
                    <span class="font-medium" x-text="s.label"></span>
                </button>
            </template>
        </div>

        <form @submit.prevent="kirim()" class="flex items-center gap-2 bg-white border border-slate-200/90 rounded-2xl p-2 shadow-sm focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20">
            <input type="text" x-model="pertanyaan" required minlength="2" :disabled="loading"
                   placeholder="Tanyakan analisis posisi, latihan fisik, atau berita sepak bola 2026..."
                   class="flex-1 bg-transparent px-3 py-2 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none font-medium">
            <button type="submit" :disabled="!pertanyaan.trim() || loading"
                    class="bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 disabled:opacity-40 text-white font-bold px-5 py-2.5 rounded-xl transition-all text-xs shadow-sm">
                Kirim ➔
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function konsultasiApp() {
    const nowTime = () => new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    return {
        idPemain: '',
        aktifkanWeb: true,
        pertanyaan: '',
        loading: false,
        copiedIdx: null,
        suggestions: [
            { label: 'Arsenal Juara & Performa 2026', icon: '🏆', query: 'Bagaimana performa dan gelar Arsenal di tahun 2026? Cek berita terbaru.' },
            { label: 'Sprint Winger', icon: '⚡', query: 'Bagaimana cara menaikkan skor tes sprint 30 meter untuk atlet berposisi Winger?' },
            { label: 'DM vs CB', icon: '🛡️', query: 'Apa perbedaan spesifikasi hasil tes fisik Gelandang Bertahan vs Bek Tengah?' },
            { label: 'Formasi Timnas Modern', icon: '🇮🇩', query: 'Bagaimana analisis formasi taktik Timnas Indonesia terbaru dan peran posisi para pemainnya?' },
            { label: 'Cooper Test 12 Menit', icon: '🏃‍♂️', query: 'Bagaimana tips dan program latihan untuk mendongkrak jarak lari tes Cooper 12 menit?' },
        ],
        messages: [
            {
                role: 'assistant',
                text: 'Halo! Silakan tanyakan seputar hasil analisis posisi Certainty Factor, latihan fisik dan teknik, atau taktik formasi sepak bola.',
                time: nowTime(),
                sumber_web: [],
            }
        ],
        resetChat() {
            this.messages = [{
                role: 'assistant',
                text: 'Obrolan telah dibersihkan. Silakan ajukan pertanyaan baru seputar sepak bola.',
                time: nowTime(),
                sumber_web: [],
            }];
        },
        copyMsg(text, idx) {
            navigator.clipboard.writeText(text);
            this.copiedIdx = idx;
            setTimeout(() => this.copiedIdx = null, 2000);
        },
        formatMarkdown(text, isUser) {
            if (!text) return '';
            const boldClass = isUser ? 'font-bold text-white' : 'font-bold text-slate-950';
            const italicClass = isUser ? 'italic text-emerald-100' : 'italic text-emerald-800 font-medium';
            const codeClass = isUser ? 'px-1.5 py-0.5 rounded text-xs font-mono bg-emerald-800/70 text-emerald-100' : 'px-1.5 py-0.5 rounded text-xs font-mono bg-slate-200/90 text-slate-800';
            const inline = (s) => s
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/`([^`]+)`/g, `<code class="${codeClass}">$1</code>`)
                .replace(/\*\*([^*]+)\*\*/g, `<strong class="${boldClass}">$1</strong>`)
                .replace(/\*([^*]+)\*/g, `<em class="${italicClass}">$1</em>`);

            return text.split('\n').map(line => {
                const t = line.trim();
                if (!t) return '<div class="h-1"></div>';
                if (/^---+$/.test(t)) return '<hr class="my-2 border-slate-200">';
                if (/^#{1,4}\s+/.test(t)) {
                    const clean = t.replace(/^#{1,4}\s+/, '');
                    return `<div class="font-black text-slate-900 mt-2 mb-1 text-sm">${inline(clean)}</div>`;
                }
                if (/^[-*•]\s+/.test(t)) {
                    const clean = t.replace(/^[-*•]\s+/, '');
                    return `<div class="flex items-start gap-2 pl-1"><span class="text-emerald-600 font-bold">•</span><span class="flex-1">${inline(clean)}</span></div>`;
                }
                if (/^\d+\.\s+/.test(t)) {
                    const m = t.match(/^(\d+\.)\s+(.*)$/);
                    return `<div class="flex items-start gap-2 pl-1"><span class="text-emerald-700 font-bold">${m[1]}</span><span class="flex-1">${inline(m[2])}</span></div>`;
                }
                return `<div>${inline(t)}</div>`;
            }).join('');
        },
        async kirim(overrideQuery = null) {
            const q = (overrideQuery ?? this.pertanyaan).trim();
            if (!q || this.loading) return;
            const riwayat = this.messages.slice(-6).map(m => ({ role: m.role === 'assistant' ? 'assistant' : 'user', content: m.text }));
            this.messages.push({ role: 'user', text: q, time: nowTime() });
            if (!overrideQuery) this.pertanyaan = '';
            this.loading = true;
            try {
                const res = await fetch('{{ route("api.konsultasi") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        pesan: q,
                        id_pemain: this.idPemain ? Number(this.idPemain) : null,
                        aktifkan_pencarian_web: this.aktifkanWeb,
                        riwayat,
                    }),
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    this.messages.push({
                        role: 'assistant',
                        text: data.jawaban || 'Tidak ada respons.',
                        sumber: data.sumber,
                        sumber_web: data.sumber_web || [],
                        time: nowTime(),
                    });
                } else {
                    this.messages.push({
                        role: 'assistant',
                        text: data.detail || data.message || `Gagal memproses konsultasi (HTTP ${res.status}).`,
                        sumber_web: [],
                        time: nowTime(),
                    });
                }
            } catch (e) {
                this.messages.push({
                    role: 'assistant',
                    text: 'Koneksi ke server terputus. Silakan coba kirim pertanyaan lagi.',
                    sumber_web: [],
                    time: nowTime(),
                });
            } finally {
                this.loading = false;
                this.$nextTick(() => {
                    const box = document.getElementById('chatBox');
                    if (box) box.scrollTop = box.scrollHeight;
                });
            }
        }
    };
}
</script>
@endpush
