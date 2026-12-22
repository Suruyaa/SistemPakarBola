@extends('layouts.app')

@section('title', 'Beranda — FootballExpert Pro')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-100 via-slate-50 to-slate-100 text-slate-900 relative overflow-hidden">

    <div class="absolute inset-0 pointer-events-none opacity-30">
        <div class="absolute top-12 left-1/2 -translate-x-1/2 w-[900px] h-[500px] border-4 border-emerald-200/60 rounded-full"></div>
        <div class="absolute top-44 left-1/2 -translate-x-1/2 w-[400px] h-[400px] border-4 border-emerald-200/50 rounded-full"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[2px] h-full bg-emerald-200/40"></div>
    </div>

    <section class="relative max-w-6xl mx-auto px-4 sm:px-6 pt-12 pb-20 text-center z-10">
        <div class="inline-flex items-center gap-2 bg-white/90 border border-emerald-200 rounded-full px-4 py-1.5 text-xs text-emerald-800 mb-6 shadow-xs backdrop-blur-xs">
            <span class="text-base animate-bounce">⚽</span>
            <span class="font-bold tracking-wide">Sistem Pakar Sains Olahraga · Metode Certainty Factor</span>
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
        </div>

        <h1 class="text-4xl sm:text-6xl font-black tracking-tight text-slate-900 mb-6 leading-[1.15]">
            Temukan Posisi Terbaikmu di <br />
            <span class="bg-gradient-to-r from-emerald-600 via-teal-600 to-green-600 bg-clip-text text-transparent">
                Lapangan Hijau Sepak Bola
            </span>
        </h1>

        <p class="text-slate-600 text-base sm:text-lg max-w-3xl mx-auto mb-10 leading-relaxed font-normal">
            Mengolah <strong>{{ $jumlahAtribut }} indikator tes fisik &amp; teknik nyata</strong> (sprint 30m, tes Cooper 12 menit, vertical jump, passing, shooting, tackling, hingga refleks kiper) menggunakan mesin inferensi <strong>Certainty Factor</strong> dengan kartu pemain bergaya <strong>EA Sports FC</strong>.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 mb-14">
            <a href="{{ route('pemain.create') }}"
               class="flex items-center gap-2.5 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 text-white font-bold px-7 py-3.5 rounded-2xl transition-all shadow-xl shadow-emerald-600/25 hover:scale-105 active:scale-95">
                <span>+ Mulai Tes Atlet Sekarang</span>
            </a>

            <a href="{{ route('konsultasi') }}"
               class="flex items-center gap-2.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white font-bold px-6 py-3.5 rounded-2xl transition-all shadow-xl shadow-sky-600/20 hover:scale-105 active:scale-95">
                <span>Konsultasi Taktik</span>
            </a>

            <a href="{{ route('tutorial') }}"
               class="flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-800 hover:text-emerald-800 font-bold px-6 py-3.5 rounded-2xl transition-all border border-slate-200 hover:border-emerald-300 shadow-sm">
                <span>Pelajari Rumus &amp; Norma</span>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 max-w-4xl mx-auto mb-16">
            <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-left">
                <p class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $jumlahAtribut }}</p>
                <p class="text-xs font-bold text-emerald-700 mt-0.5">Indikator Tes</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Fisik, teknik &amp; pelatih</p>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-left">
                <p class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $jumlahAturan }}</p>
                <p class="text-xs font-bold text-emerald-700 mt-0.5">Aturan CF</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Basis pengetahuan pakar</p>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-left">
                <p class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $jumlahPosisi }}</p>
                <p class="text-xs font-bold text-emerald-700 mt-0.5">Posisi Lapangan</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Kiper hingga Striker</p>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-left">
                <p class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $jumlahPemain }}</p>
                <p class="text-xs font-bold text-emerald-700 mt-0.5">Atlet Terdaftar</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Tersimpan di database</p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 max-w-4xl mx-auto mb-16 text-left">
            <a href="{{ route('pemain.index') }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-400 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-2xl">🏃‍♂️</span>
                    <span class="text-slate-400 group-hover:text-emerald-600 font-bold">›</span>
                </div>
                <p class="font-bold text-slate-900 text-sm">Daftar Pemain</p>
                <p class="text-xs text-slate-500 mt-0.5">Lihat atlet teruji &amp; kartu OVR</p>
            </a>

            <a href="{{ route('tim.index') }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-400 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-2xl">📋</span>
                    <span class="text-slate-400 group-hover:text-emerald-600 font-bold">›</span>
                </div>
                <p class="font-bold text-slate-900 text-sm">Taktik &amp; Formasi</p>
                <p class="text-xs text-slate-500 mt-0.5">Auto-assign formasi 11 pemain</p>
            </a>

            <a href="{{ route('bandingkan') }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-400 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-2xl">⚖️</span>
                    <span class="text-slate-400 group-hover:text-emerald-600 font-bold">›</span>
                </div>
                <p class="font-bold text-slate-900 text-sm">Head-to-Head</p>
                <p class="text-xs text-slate-500 mt-0.5">Bandingkan pemain berdampingan</p>
            </a>

            <a href="{{ route('pengujian') }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-400 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-2xl">📊</span>
                    <span class="text-slate-400 group-hover:text-emerald-600 font-bold">›</span>
                </div>
                <p class="font-bold text-slate-900 text-sm">Uji Akurasi</p>
                <p class="text-xs text-slate-500 mt-0.5">Top-1/Top-2 &amp; Confusion Matrix</p>
            </a>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-8 text-left mb-16 shadow-xs">
            <div class="flex items-center justify-between mb-6 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-slate-900">7 Posisi Spesialis Sepak Bola</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Setiap posisi memiliki kriteria ambang skor dan Certainty Factor unik</p>
                </div>
                <a href="{{ route('tutorial') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800">Lihat Aturan Lengkap ›</a>
            </div>

            @php
                $posisiList = [
                    ['kode' => 'ST', 'nama' => 'Striker', 'warna' => 'from-amber-500 to-orange-600', 'desc' => 'Finishing tajam, akselerasi, & penempatan posisi'],
                    ['kode' => 'WG', 'nama' => 'Winger', 'warna' => 'from-emerald-500 to-teal-600', 'desc' => 'Kecepatan sprint 30m & kelincahan slalom cone'],
                    ['kode' => 'AM', 'nama' => 'Gelandang Serang', 'warna' => 'from-blue-500 to-indigo-600', 'desc' => 'Visi bermain, operan akurat, & dribbling'],
                    ['kode' => 'DM', 'nama' => 'Gelandang Bertahan', 'warna' => 'from-indigo-500 to-purple-600', 'desc' => 'Stamina Cooper test, tackling, & intercept'],
                    ['kode' => 'FB', 'nama' => 'Bek Sayap', 'warna' => 'from-teal-500 to-emerald-600', 'desc' => 'Daya jelajah tinggi, crossing, & recovery sprint'],
                    ['kode' => 'CB', 'nama' => 'Bek Tengah', 'warna' => 'from-rose-500 to-red-600', 'desc' => 'Tinggi badan, duel fisik, marking, & heading'],
                    ['kode' => 'GK', 'nama' => 'Kiper', 'warna' => 'from-amber-600 to-yellow-600', 'desc' => 'Refleks cepat, tangkapan, jangkauan, & distribusi'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($posisiList as $p)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 hover:border-emerald-300 transition-all">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="w-8 h-8 rounded-lg bg-gradient-to-br {{ $p['warna'] }} text-white font-black text-xs flex items-center justify-center shadow-xs">{{ $p['kode'] }}</span>
                            <div>
                                <h3 class="text-xs font-bold text-slate-900">{{ $p['nama'] }}</h3>
                                <span class="text-[10px] text-slate-400 font-mono">CF Ambang 60</span>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-600 leading-relaxed">{{ $p['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white border border-emerald-200/80 rounded-3xl p-6 sm:p-8 text-left relative overflow-hidden shadow-xl shadow-emerald-950/5">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
                <span class="text-3xl">🏟️</span>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">Bagaimana Sistem Pakar Menentukan Posisi Anda?</h2>
                    <p class="text-xs text-slate-500">Tiga pilar ilmiah yang membedakan website ini dari sekadar kuis biasa</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-black text-sm">1</div>
                    <h3 class="font-bold text-slate-900 text-sm">Data Pengukuran Nyata</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Tidak ada tebakan. Anda memasukkan data fisik nyata (detik sprint, meter Cooper test, cm lompatan) serta penilaian teknik dari pelatih (skala 1-10).</p>
                </div>
                <div class="space-y-2 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-black text-sm">2</div>
                    <h3 class="font-bold text-slate-900 text-sm">Mesin Inferensi Certainty Factor</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Menghitung derajat kepastian posisi berdasarkan {{ $jumlahAturan }} aturan pakar sepak bola profesional. Memberikan rekomendasi persentase kecocokan 7 posisi.</p>
                </div>
                <div class="space-y-2 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-black text-sm">3</div>
                    <h3 class="font-bold text-slate-900 text-sm">Kartu OVR EA Sports FC</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Nilai tes dikonversi menjadi rating OVR dan 6 atribut stat (PAC, SHO, PAS, DRI, DEF, PHY) dengan kartu visual emas, perak, atau perunggu.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
