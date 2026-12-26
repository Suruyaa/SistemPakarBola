<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class GeminiService
{
    public static function hitungHashInput(array $payload): string
    {
        $sorted = self::recursiveKsort($payload);
        $json = json_encode($sorted, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return hash('sha256', $json ?: '');
    }

    private static function recursiveKsort(array $array): array
    {
        foreach ($array as $k => $v) {
            if (is_array($v)) {
                $array[$k] = self::recursiveKsort($v);
            }
        }
        if (!array_is_list($array)) {
            ksort($array);
        }

        return $array;
    }

    public static function buatPenjelasanFallback(array $hasilPrediksi, array $skorAtribut): array
    {
        $posisiTeratas = $hasilPrediksi['posisi_rekomendasi'] ?? null;
        $ranking = $hasilPrediksi['ranking'] ?? [];

        $topPosInfo = null;
        foreach ($ranking as $r) {
            if (($r['kode'] ?? null) === $posisiTeratas) {
                $topPosInfo = $r;
                break;
            }
        }

        if (!$topPosInfo) {
            return [
                'sumber' => 'fallback',
                'ringkasan' => 'Profil kemampuan belum menunjukkan spesialisasi posisi tertentu secara menonjol.',
                'kelebihan' => ['Kemampuan pemain cenderung merata di berbagai aspek.'],
                'kekurangan' => ['Belum ada atribut kunci yang melampaui ambang batas spesialisasi posisi.'],
                'saran_latihan' => [
                    'Tingkatkan atribut fisik dasar seperti kecepatan dan stamina.',
                    'Fokuskan latihan teknik dasar sepak bola untuk menemukan peran yang paling diminati.',
                ],
            ];
        }

        $namaPosisi = $topPosInfo['nama'] ?? $posisiTeratas;
        $persentase = $topPosInfo['persentase'] ?? 0.0;
        $kategori = $topPosInfo['kategori'] ?? 'Cukup Cocok';
        $ruleTerpicu = $topPosInfo['rule_terpicu'] ?? [];

        usort($ruleTerpicu, fn ($a, $b) => ($b['skor'] ?? 0) <=> ($a['skor'] ?? 0));
        $kelebihan = [];
        foreach (array_slice($ruleTerpicu, 0, 3) as $r) {
            $kodeAttr = $r['kode_atribut'] ?? '';
            $skor = $r['skor'] ?? 0;
            $kelebihan[] = "Atribut {$kodeAttr} sangat baik dengan skor {$skor}/99 (mendukung peran {$namaPosisi}).";
        }
        if (empty($kelebihan)) {
            $kelebihan[] = "Memiliki kecocokan umum untuk posisi {$namaPosisi} ({$kategori}).";
        }

        $atributRendah = [];
        foreach ($skorAtribut as $k => $v) {
            if ($v < 65) {
                $atributRendah[$k] = $v;
            }
        }
        asort($atributRendah);
        $kekurangan = [];
        foreach (array_slice($atributRendah, 0, 3, true) as $k => $v) {
            $kekurangan[] = "Atribut {$k} masih berada pada skor {$v}/99 dan membutuhkan peningkatan.";
        }
        if (empty($kekurangan)) {
            $kekurangan[] = 'Tidak ada kelemahan mencolok pada atribut yang diujikan.';
        }

        if ($posisiTeratas === 'KIPER') {
            $saranLatihan = [
                'Latihan reaksi cepat (reflex drill) dan antisipasi bola pantul.',
                'Latihan positioning dan distribusi umpan jauh serta lemparan akurat.',
            ];
        } elseif (in_array($posisiTeratas, ['BEK_TENGAH', 'BEK_SAYAP'], true)) {
            $saranLatihan = [
                'Perkuat duel satu lawan satu, timing tekel bersih, dan antisipasi duel udara.',
                'Latihan pemulihan posisi (recovery run) dan transisi bertahan ke menyerang.',
            ];
        } elseif (in_array($posisiTeratas, ['GELANDANG_BERTAHAN', 'GELANDANG_SERANG'], true)) {
            $saranLatihan = [
                'Latihan scanning area lapangan untuk mempercepat pengambilan keputusan visi bermain.',
                'Tingkatkan akurasi umpan terobosan dan variasi distribusi bola.',
            ];
        } else {
            $saranLatihan = [
                'Latihan ketenangan penyelesaian akhir (finishing) dalam berbagai situasi kotak penalti.',
                'Latihan akselerasi sprint eksplosif dan duel 1 lawan 1 melewati lawan.',
            ];
        }

        $ringkasan = "Berdasarkan analisis Certainty Factor, pemain memiliki tingkat kecocokan {$persentase}% ({$kategori}) untuk peran {$namaPosisi}. Profil kemampuan menunjukkan kesiapan yang kuat pada atribut kunci posisi tersebut.";

        return [
            'sumber' => 'fallback',
            'ringkasan' => $ringkasan,
            'kelebihan' => $kelebihan,
            'kekurangan' => $kekurangan,
            'saran_latihan' => $saranLatihan,
        ];
    }

    public static function dapatkanAtauBuatPenjelasan(array $hasilPrediksi, array $skorAtribut): array
    {
        $payloadAnonim = [
            'posisi_rekomendasi' => $hasilPrediksi['posisi_rekomendasi'] ?? null,
            'ranking' => array_map(fn ($r) => [
                'kode' => $r['kode'],
                'persentase' => $r['persentase'],
                'kategori' => $r['kategori'],
                'rule_terpicu' => $r['rule_terpicu'],
            ], array_slice($hasilPrediksi['ranking'] ?? [], 0, 3)),
            'stat_kartu' => $hasilPrediksi['stat_kartu'] ?? [],
            'skor_atribut' => $skorAtribut,
        ];

        $hash = self::hitungHashInput($payloadAnonim);
        $cached = DB::table('cache_penjelasan')->where('hash', $hash)->first();
        if ($cached) {
            $decoded = json_decode($cached->isi_json, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        $apiKey = (string) config('services.gemini.key', '');
        $model = (string) config('services.gemini.model', 'gemini-flash-lite-latest');
        $timeout = (int) config('services.gemini.timeout', 15);

        if (!$apiKey || str_contains(strtolower($apiKey), 'dummy') || str_contains(strtolower($apiKey), 'isi_api_key')) {
            return self::buatPenjelasanFallback($hasilPrediksi, $skorAtribut);
        }

        try {
            $systemInstruction = "Kamu adalah asisten penjelas sistem pakar posisi sepak bola.\n"
                . "Ranking posisi dan persentase Certainty Factor sudah ditentukan secara mutlak oleh sistem pakar dan TIDAK boleh diubah, diragukan, atau disangkal.\n"
                . "Tugasmu hanya menjelaskan hasil tersebut dalam Bahasa Indonesia formal dan analitis.\n"
                . "Hanya gunakan angka dan data atribut yang diberikan. Jangan mengarang data atau nama pemain.\n"
                . "Format balasan HARUS berupa JSON valid persis dengan struktur: {\"ringkasan\":\"...\",\"kelebihan\":[\"...\"],\"kekurangan\":[\"...\"],\"saran_latihan\":[\"...\"]}";

            $userPrompt = "Berikut adalah data anonim hasil evaluasi sistem pakar pemain:\n\n"
                . json_encode($payloadAnonim, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                . "\n\nBerikan penjelasan evaluasi profesional sesuai format JSON yang ditentukan.";

            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
            $response = Http::withoutVerifying()
                ->connectTimeout(10)
                ->timeout(max(25, $timeout))
                ->post($url, [
                    'systemInstruction' => ['parts' => [['text' => $systemInstruction]]],
                    'contents' => [['parts' => [['text' => $userPrompt]]]],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if ($response->successful()) {
                $parts = data_get($response->json(), 'candidates.0.content.parts', []);
                $textChunks = [];
                foreach ($parts as $part) {
                    if (!empty($part['thought'])) {
                        continue;
                    }
                    if (!empty($part['text'])) {
                        $textChunks[] = $part['text'];
                    }
                }
                $text = trim(implode("\n", $textChunks));
                $text = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $text) ?? $text;
                $parsed = $text !== '' ? json_decode($text, true) : null;
                if (is_array($parsed) && isset($parsed['ringkasan'], $parsed['kelebihan'], $parsed['kekurangan'], $parsed['saran_latihan'])) {
                    $parsed['sumber'] = 'gemini';
                    DB::table('cache_penjelasan')->updateOrInsert(
                        ['hash' => $hash],
                        ['isi_json' => json_encode($parsed, JSON_UNESCAPED_UNICODE), 'dibuat_pada' => now()]
                    );

                    return $parsed;
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Penjelasan Gemini fallback: ' . $e->getMessage());
        }

        return self::buatPenjelasanFallback($hasilPrediksi, $skorAtribut);
    }
}
