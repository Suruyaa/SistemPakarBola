<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WebSearchService
{
    public static function apakahButuhPencarian(string $pesan): bool
    {
        $p = mb_strtolower($pesan);
        $kataKunci = [
            'tahun ini', '2026', '2025', '2024', 'terbaru', 'berita', 'terkini', 'sekarang',
            'klasemen', 'juara', 'gelar', 'skor', 'laga', 'pertandingan', 'jadwal', 'transfer',
            'timnas', 'liga inggris', 'premier league', 'champions', 'ucl', 'la liga', 'serie a',
            'liga 1', 'euro', 'fifa', 'world cup', 'arsenal', 'madrid', 'barcelona', 'city',
            'liverpool', 'mu', 'chelsea', 'bayern', 'inter', 'milan', 'pelatih', 'performa',
        ];

        foreach ($kataKunci as $k) {
            if (str_contains($p, $k)) {
                return true;
            }
        }

        return false;
    }

    public static function bersihkanQueryPencarian(string $pesan): string
    {
        $stopWords = [
            'bagaimana', 'gimana', 'apakah', 'apa', 'saja', 'tolong', 'coba', 'cek', 'bisakah',
            'bisa', 'menurutmu', 'jelaskan', 'beritahu', 'informasi', 'soal', 'mengenai', 'tentang',
            'pada', 'di', 'ke', 'dari', 'yang', 'dan', 'atau', 'untuk', 'ini', 'itu',
        ];

        preg_match_all('/\b[\w\-]+\b/u', mb_strtolower($pesan), $matches);
        $filtered = [];
        foreach ($matches[0] ?? [] as $t) {
            if (!in_array($t, $stopWords, true)) {
                $filtered[] = $t;
            }
        }

        $ringkas = implode(' ', array_slice($filtered, 0, 6));
        if ($ringkas === '') {
            $ringkas = mb_substr($pesan, 0, 80);
        }
        if (!str_contains($ringkas, 'bola') && !str_contains($ringkas, 'football') && !str_contains($ringkas, 'soccer')) {
            $ringkas .= ' sepak bola';
        }

        return $ringkas;
    }

    public static function cariInformasiWeb(string $keyword, int $maxResults = 4): array
    {
        $query = self::bersihkanQueryPencarian($keyword);

        $hasil = self::cariGoogleNewsRss($query, $maxResults);
        if (!empty($hasil)) {
            return $hasil;
        }

        return self::cariDuckDuckGo($query, $maxResults);
    }

    private static function cariGoogleNewsRss(string $query, int $maxResults): array
    {
        $hasil = [];
        try {
            $resp = Http::withoutVerifying()
                ->withHeaders(['User-Agent' => FotmobService::HEADERS['User-Agent']])
                ->timeout(8)
                ->get('https://news.google.com/rss/search', [
                    'q' => $query,
                    'hl' => 'id',
                    'gl' => 'ID',
                    'ceid' => 'ID:id',
                ]);

            if (!$resp->successful()) {
                return [];
            }

            $prev = libxml_use_internal_errors(true);
            $xml = simplexml_load_string($resp->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
            libxml_clear_errors();
            libxml_use_internal_errors($prev);

            if (!$xml || !isset($xml->channel->item)) {
                return [];
            }

            $seenUrls = [];
            foreach ($xml->channel->item as $item) {
                $judul = trim(html_entity_decode((string) $item->title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $url = trim((string) $item->link);
                $source = trim((string) $item->source);
                $pubDate = trim((string) $item->pubDate);
                $descRaw = html_entity_decode(strip_tags((string) $item->description), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $descClean = trim(preg_replace('/\s+/', ' ', $descRaw) ?? '');

                $ringkasanParts = array_filter([
                    $source !== '' ? "Sumber: {$source}" : '',
                    $pubDate !== '' ? date('d M Y', strtotime($pubDate)) : '',
                    $descClean !== '' && $descClean !== $judul ? mb_substr($descClean, 0, 160) : '',
                ]);

                if ($judul !== '' && str_starts_with($url, 'http') && !isset($seenUrls[$url])) {
                    $seenUrls[$url] = true;
                    $hasil[] = [
                        'judul' => $judul,
                        'ringkasan' => implode(' · ', $ringkasanParts),
                        'url' => $url,
                    ];
                    if (count($hasil) >= $maxResults) {
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {
            return [];
        }

        return $hasil;
    }

    private static function cariDuckDuckGo(string $query, int $maxResults): array
    {
        $hasil = [];
        try {
            $resp = Http::withoutVerifying()->withHeaders([
                'User-Agent' => FotmobService::HEADERS['User-Agent'],
                'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8',
            ])->timeout(8)->asForm()->post('https://html.duckduckgo.com/html/', [
                'q' => $query,
            ]);

            if (!$resp->successful()) {
                return [];
            }

            $html = $resp->body();
            $dom = new \DOMDocument();
            @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
            $xpath = new \DOMXPath($dom);

            $nodes = $xpath->query('//div[contains(@class, "result")]');
            if (!$nodes) {
                return [];
            }

            $seenUrls = [];
            foreach ($nodes as $node) {
                $linkNode = $xpath->query('.//a[contains(@class, "result__a")]', $node)->item(0);
                $snippetNode = $xpath->query('.//a[contains(@class, "result__snippet")]', $node)->item(0);
                if (!$linkNode) {
                    continue;
                }

                $judul = trim($linkNode->textContent ?? '');
                $href = trim($linkNode->getAttribute('href') ?? '');
                $ringkasan = trim($snippetNode ? $snippetNode->textContent : '');

                if (str_contains($href, 'uddg=')) {
                    parse_str(parse_url($href, PHP_URL_QUERY) ?? '', $qs);
                    if (!empty($qs['uddg'])) {
                        $href = $qs['uddg'];
                    }
                }

                if ($judul !== '' && str_starts_with($href, 'http') && !isset($seenUrls[$href])) {
                    $seenUrls[$href] = true;
                    $hasil[] = [
                        'judul' => $judul,
                        'ringkasan' => $ringkasan,
                        'url' => $href,
                    ];
                    if (count($hasil) >= $maxResults) {
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {
            return [];
        }

        return $hasil;
    }
}
