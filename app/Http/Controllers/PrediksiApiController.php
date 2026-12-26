<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use App\Services\PrediksiHelperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

class PrediksiApiController extends Controller
{
    public function predict(Request $request)
    {
        $validated = $request->validate([
            'id_pemain' => 'required|integer',
        ]);

        $pemain = DB::table('pemain')->where('id', $validated['id_pemain'])->first();
        if (!$pemain) {
            return response()->json(['detail' => 'Pemain tidak ditemukan.'], 404);
        }

        $skorPemain = PrediksiHelperService::ambilSkorTerkiniPemain((int) $pemain->id);
        try {
            $hasil = PrediksiHelperService::hitungPrediksiLengkap($skorPemain, $pemain, 'resmi');
        } catch (InvalidArgumentException $e) {
            return response()->json(['detail' => $e->getMessage()], 422);
        }

        DB::table('riwayat_prediksi')->insert([
            'id_pemain' => $pemain->id,
            'mode' => 'resmi',
            'input_json' => json_encode($skorPemain),
            'hasil_json' => json_encode($hasil),
            'dibuat_pada' => now(),
        ]);

        return response()->json($hasil);
    }

    public function simulasi(Request $request)
    {
        $validated = $request->validate([
            'id_pemain' => 'required|integer',
            'override' => 'required|array',
        ]);

        $pemain = DB::table('pemain')->where('id', $validated['id_pemain'])->first();
        if (!$pemain) {
            return response()->json(['detail' => 'Pemain tidak ditemukan.'], 404);
        }

        $skorAsli = PrediksiHelperService::ambilSkorTerkiniPemain((int) $pemain->id);
        $skorSimulasi = $skorAsli;
        foreach ($validated['override'] as $kode => $val) {
            $skorSimulasi[(string) $kode] = max(1, min(99, (int) $val));
        }

        try {
            $hasilAsli = PrediksiHelperService::hitungPrediksiLengkap($skorAsli, $pemain, 'resmi');
            $hasilSimulasi = PrediksiHelperService::hitungPrediksiLengkap($skorSimulasi, $pemain, 'simulasi');
        } catch (InvalidArgumentException $e) {
            return response()->json(['detail' => $e->getMessage()], 422);
        }

        return response()->json([
            'asli' => $hasilAsli,
            'simulasi' => $hasilSimulasi,
            'selisih' => [
                'selisih_ovr' => $hasilSimulasi['ovr_kartu'] - $hasilAsli['ovr_kartu'],
                'posisi_berubah' => $hasilSimulasi['posisi_rekomendasi'] !== $hasilAsli['posisi_rekomendasi'],
                'posisi_asli' => $hasilAsli['posisi_rekomendasi'],
                'posisi_simulasi' => $hasilSimulasi['posisi_rekomendasi'],
            ],
        ]);
    }

    public function penjelasan(Request $request)
    {
        $validated = $request->validate([
            'id_pemain' => 'required|integer',
        ]);

        $pemain = DB::table('pemain')->where('id', $validated['id_pemain'])->first();
        if (!$pemain) {
            return response()->json(['detail' => 'Pemain tidak ditemukan.'], 404);
        }

        $skorPemain = PrediksiHelperService::ambilSkorTerkiniPemain((int) $pemain->id);
        try {
            $hasil = PrediksiHelperService::hitungPrediksiLengkap($skorPemain, $pemain, 'resmi');
        } catch (InvalidArgumentException $e) {
            return response()->json(['detail' => $e->getMessage()], 422);
        }

        $penjelasan = GeminiService::dapatkanAtauBuatPenjelasan($hasil, $skorPemain);

        return response()->json($penjelasan);
    }

    public function konsultasi(Request $request)
    {
        $pesan = trim((string) ($request->input('pesan') ?? $request->input('pertanyaan') ?? ''));
        if (mb_strlen($pesan) < 1 || mb_strlen($pesan) > 1000) {
            return response()->json(['detail' => 'Pesan harus antara 1 sampai 1000 karakter.'], 422);
        }

        $idPemain = $request->input('id_pemain');
        $aktifkanWeb = $request->boolean('aktifkan_pencarian_web', true);
        $riwayat = (array) $request->input('riwayat', []);

        $konteksPemain = '';
        $pemainNama = null;
        if (!empty($idPemain)) {
            $pemain = DB::table('pemain')->where('id', (int) $idPemain)->first();
            if ($pemain) {
                $pemainNama = $pemain->nama;
                $skor = PrediksiHelperService::ambilSkorTerkiniPemain((int) $pemain->id);
                if (count($skor) >= 4) {
                    $pred = PrediksiHelperService::hitungPrediksiLengkap($skor, $pemain, 'resmi');
                    $top = $pred['ranking'][0] ?? null;
                    $konteksPemain = "DATA PROFIL ATLET:\nNama: {$pemain->nama}\nPosisi Rekomendasi CF: "
                        . ($top ? "{$top['nama']} ({$top['persentase']}% - {$top['kategori']})" : 'Belum menonjol')
                        . "\nOVR Kartu: {$pred['ovr_kartu']}";
                }
            }
        }

        $ragAturan = DB::table('aturan_cf as r')
            ->join('posisi as p', 'p.id', '=', 'r.id_posisi')
            ->join('atribut as a', 'a.id', '=', 'r.id_atribut')
            ->where('r.aktif', true)
            ->orderBy('p.id')
            ->select('p.nama as posisi', 'a.kode as atribut', 'r.cf_pakar', 'r.ambang_skor')
            ->get()
            ->groupBy('posisi')
            ->map(fn ($items, $pos) => $pos . ': ' . $items->map(fn ($i) => "{$i->atribut}(CF {$i->cf_pakar}, ambang {$i->ambang_skor})")->implode(', '))
            ->implode("\n");

        $ragNorma = DB::table('atribut')
            ->orderBy('urutan')
            ->get(['kode', 'nama', 'satuan', 'nilai_skor_1', 'nilai_skor_99', 'sumber_norma'])
            ->map(fn ($a) => "- {$a->kode} ({$a->nama}, {$a->satuan}): skor 1={$a->nilai_skor_1}, skor 99={$a->nilai_skor_99} | {$a->sumber_norma}")
            ->implode("\n");

        $ragEntitasLines = [];
        $pesanLower = mb_strtolower($pesan);
        $matchedTeams = DB::table('tim')
            ->whereNotNull('fotmob_id')
            ->get(['id', 'nama', 'rating_ovr', 'rating_att', 'rating_mid', 'rating_def'])
            ->filter(fn ($t) => mb_strlen($t->nama) >= 4 && str_contains($pesanLower, mb_strtolower($t->nama)))
            ->take(2);

        foreach ($matchedTeams as $t) {
            $topPlayers = DB::table('pemain as p')
                ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
                ->where('p.id_tim', $t->id)
                ->limit(6)
                ->get(['p.nama', 'pos.nama as posisi'])
                ->map(fn ($p) => "{$p->nama} ({$p->posisi})")
                ->implode(', ');
            $ragEntitasLines[] = "Klub DB: {$t->nama} (OVR {$t->rating_ovr}, ATT {$t->rating_att}, MID {$t->rating_mid}, DEF {$t->rating_def}) | Skuad: {$topPlayers}";
        }

        $matchedPlayers = DB::table('pemain as p')
            ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->where('p.is_dummy', false)
            ->get(['p.id', 'p.nama', 'pos.nama as posisi'])
            ->filter(fn ($p) => mb_strlen($p->nama) >= 5 && str_contains($pesanLower, mb_strtolower($p->nama)))
            ->take(2);

        foreach ($matchedPlayers as $mp) {
            $skorMp = PrediksiHelperService::ambilSkorTerkiniPemain((int) $mp->id);
            if (count($skorMp) >= 4) {
                $predMp = PrediksiHelperService::hitungPrediksiLengkap($skorMp, $mp, 'resmi');
                $topMp = $predMp['ranking'][0] ?? null;
                $ragEntitasLines[] = "Pemain DB: {$mp->nama} (Posisi Asli: {$mp->posisi}, Rekomendasi CF: "
                    . ($topMp ? "{$topMp['nama']} {$topMp['persentase']}%" : '-')
                    . ", OVR: {$predMp['ovr_kartu']})";
            }
        }
        $konteksRag = "BASIS PENGETAHUAN SISTEM PAKAR (RAG MYSQL):\n[Aturan CF 7 Posisi]\n{$ragAturan}\n\n[Norma Tes & Referensi Jurnal]\n{$ragNorma}"
            . (!empty($ragEntitasLines) ? "\n\n[Entitas Relevan dari Database]\n" . implode("\n", $ragEntitasLines) : '');

        $sumberWeb = [];
        $konteksWeb = '';
        if ($aktifkanWeb && \App\Services\WebSearchService::apakahButuhPencarian($pesan)) {
            $sumberWeb = \App\Services\WebSearchService::cariInformasiWeb($pesan, 4);
            if (!empty($sumberWeb)) {
                $lines = ["DATA INTERNET TERBARU:"];
                foreach ($sumberWeb as $idx => $sw) {
                    $n = $idx + 1;
                    $lines[] = "[{$n}] {$sw['judul']} - {$sw['ringkasan']} ({$sw['url']})";
                }
                $konteksWeb = implode("\n", $lines);
            }
        }

        $apiKey = (string) config('services.gemini.key', '');
        $model = (string) config('services.gemini.model', 'gemini-flash-lite-latest');
        $timeout = (int) config('services.gemini.timeout', 15);

        if ($apiKey && !str_contains(strtolower($apiKey), 'dummy') && !str_contains(strtolower($apiKey), 'isi_api_key')) {
            try {
                @set_time_limit(90);
                $sys = "Kamu adalah pakar kepelatihan & analis taktik sepak bola yang terintegrasi dengan Sistem Pakar Certainty Factor (7 posisi, 17 atribut tes, 36 aturan CF).\n"
                    . "GAYA JAWABAN WAJIB:\n"
                    . "1. Langsung jawab ke inti pertanyaan secara tajam, konkret, dan terstruktur. JANGAN pakai basa-basi pembuka seperti 'Salam olahraga, Coach di sini' atau penutup klise.\n"
                    . "2. Gunakan Bahasa Indonesia yang baku, natural, dan akurat.\n"
                    . "3. Manfaatkan data RAG (aturan CF, norma tes ilmiah, sitasi jurnal, data klub/pemain dari database, serta DATA INTERNET TERBARU jika tersedia) untuk menjawab pertanyaan secara faktual.\n"
                    . "4. Jawab SEMUA topik seputar sepak bola: taktik, formasi, posisi, latihan fisik/teknik, berita terkini, klasemen, gelar juara, performa klub/timnas, pemain, dan sistem pakar ini. HANYA tolak jika pertanyaan jelas di luar sepak bola (misal: resep masakan, koding, politik non-bola).\n"
                    . "5. Batasi panjang jawaban agar padat dan mudah dibaca (gunakan poin-poin singkat dengan bold untuk istilah kunci).";

                $historyText = '';
                foreach (array_slice($riwayat, -6) as $h) {
                    $role = ($h['role'] ?? 'user') === 'assistant' ? 'Analis' : 'User';
                    $historyText .= "{$role}: " . ($h['content'] ?? '') . "\n";
                }

                $promptParts = array_filter([$konteksRag, $konteksPemain, $konteksWeb, $historyText ? "RIWAYAT:\n{$historyText}" : '', "Pertanyaan: {$pesan}"]);
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
                $res = Http::withoutVerifying()
                    ->connectTimeout(10)
                    ->timeout(max(60, $timeout))
                    ->retry(2, 1000, null, false)
                    ->post($url, [
                        'systemInstruction' => ['parts' => [['text' => $sys]]],
                        'contents' => [['parts' => [['text' => implode("\n\n", $promptParts)]]]],
                        'generationConfig' => [
                            'temperature' => 0.35,
                            'maxOutputTokens' => 2048,
                        ],
                    ]);
                if ($res->successful()) {
                    $parts = data_get($res->json(), 'candidates.0.content.parts', []);
                    $textChunks = [];
                    foreach ($parts as $part) {
                        if (!empty($part['thought'])) {
                            continue;
                        }
                        if (!empty($part['text'])) {
                            $textChunks[] = $part['text'];
                        }
                    }
                    $jawaban = trim(implode("\n", $textChunks));
                    if ($jawaban !== '') {
                        return response()->json([
                            'sumber' => 'gemini',
                            'jawaban' => $jawaban,
                            'topik_valid' => true,
                            'pemain_nama' => $pemainNama,
                            'sumber_web' => $sumberWeb,
                            'model_ai' => $model,
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Konsultasi Gemini fallback: ' . $e->getMessage());
            }
        }

        $fallbackParts = ['Layanan AI sedang sibuk sementara. Berikut ringkasan dari basis data sistem pakar:'];
        if (!empty($ragEntitasLines)) {
            $fallbackParts[] = implode("\n", $ragEntitasLines);
        } else {
            $fallbackParts[] = 'Untuk mengoptimalkan kecocokan posisi pada sistem pakar Certainty Factor, prioritaskan atribut dengan CF pakar >= 0.70 dan pastikan skor tes minimal 60/99.';
        }
        if ($konteksPemain !== '') {
            $fallbackParts[] = $konteksPemain;
        }
        $fallback = implode("\n\n", $fallbackParts);

        return response()->json([
            'sumber' => 'fallback',
            'jawaban' => $fallback,
            'topik_valid' => true,
            'pemain_nama' => $pemainNama,
            'sumber_web' => $sumberWeb,
            'model_ai' => 'fallback-template',
        ]);
    }
}
