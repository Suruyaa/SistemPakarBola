@extends('layouts.app')

@section('title', 'Input Tes Pemain Baru — PakarBola CF')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-900">Input Data &amp; Hasil Tes Pemain</h1>
        <p class="text-sm text-slate-600">Minimal isi <strong>Tinggi Badan</strong> dan total <strong>4 atribut tes</strong> agar mesin inferensi Certainty Factor dapat menghitung posisi.</p>
    </div>

    <form method="POST" action="{{ route('pemain.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h2 class="font-bold text-lg text-slate-900 border-b border-slate-100 pb-2">1. Biodata Pemain</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required minlength="2" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kaki Dominan</label>
                    <select name="kaki_dominan" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">
                        <option value="">-- Pilih --</option>
                        <option value="kanan" @selected(old('kaki_dominan') === 'kanan')>Kanan</option>
                        <option value="kiri" @selected(old('kaki_dominan') === 'kiri')>Kiri</option>
                        <option value="keduanya" @selected(old('kaki_dominan') === 'keduanya')>Keduanya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Posisi Asli / Referensi (Opsional)</label>
                    <select name="posisi_asli_id" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">
                        <option value="">-- Belum diketahui --</option>
                        @foreach($posisiList as $pos)
                            <option value="{{ $pos->id }}" @selected(old('posisi_asli_id') == $pos->id)>{{ $pos->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Pemain (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-semibold">
                </div>
            </div>
        </div>

        @php
            $grouped = $atribut->groupBy('kategori');
            $judulKategori = [
                'fisik' => '2. Tes Fisik Terukur & Duel',
                'teknik' => '3. Tes Teknik Sepak Bola',
                'mental' => '4. Penilaian Taktis / Mental',
                'kiper' => '5. Atribut Khusus Kiper (Isi jika mengevaluasi Kiper)',
            ];
        @endphp

        @foreach(['fisik', 'teknik', 'mental', 'kiper'] as $kat)
            @if(isset($grouped[$kat]))
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                    <h2 class="font-bold text-lg text-slate-900 border-b border-slate-100 pb-2">{{ $judulKategori[$kat] }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($grouped[$kat] as $attr)
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-sm font-bold text-slate-800">
                                        {{ $attr->nama }} @if($attr->wajib)<span class="text-rose-600">*</span>@endif
                                    </label>
                                    <span class="text-xs font-semibold text-slate-500">{{ $attr->satuan }}</span>
                                </div>
                                <input
                                    type="number"
                                    step="any"
                                    name="atribut[{{ $attr->kode }}]"
                                    value="{{ old('atribut.' . $attr->kode) }}"
                                    min="{{ $attr->nilai_valid_min }}"
                                    max="{{ $attr->nilai_valid_maks }}"
                                    @if($attr->wajib) required @endif
                                    placeholder="Rentang valid: {{ $attr->nilai_valid_min }} - {{ $attr->nilai_valid_maks }}"
                                    class="w-full border border-slate-300 bg-white rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-emerald-500"
                                >
                                <p class="text-[11px] text-slate-500 mt-1.5">{{ $attr->petunjuk }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="persetujuan_data" value="1" required @checked(old('persetujuan_data')) class="mt-1 rounded text-emerald-600">
                <span class="text-sm text-slate-700">Saya menyetujui bahwa data hasil tes pemain ini disimpan dan diproses untuk analisis posisi menggunakan sistem pakar Certainty Factor.</span>
            </label>
            <div class="flex justify-end">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-7 py-3 rounded-xl shadow-lg shadow-emerald-600/20 transition">
                    Simpan &amp; Hitung Posisi CF →
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
