<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PengunjungController extends Controller
{
    public const CACHE_KEY = 'pakarbola_live_visitors';
    public const ONLINE_THRESHOLD_SECONDS = 45;
    public const MAX_HISTORY_SECONDS = 86400;

    private static function parseUserAgent(string $ua): string
    {
        if ($ua === '') {
            return 'Perangkat Tak Dikenal';
        }
        $uaLower = strtolower($ua);

        $osName = 'Desktop';
        if (str_contains($uaLower, 'iphone')) {
            $osName = 'iPhone';
        } elseif (str_contains($uaLower, 'ipad')) {
            $osName = 'iPad';
        } elseif (str_contains($uaLower, 'android')) {
            $osName = 'Android';
        } elseif (str_contains($uaLower, 'windows')) {
            $osName = 'Windows';
        } elseif (str_contains($uaLower, 'macintosh') || str_contains($uaLower, 'mac os')) {
            $osName = 'Mac';
        } elseif (str_contains($uaLower, 'linux')) {
            $osName = 'Linux';
        }

        $browser = 'Browser';
        if (str_contains($uaLower, 'edg')) {
            $browser = 'Edge';
        } elseif (str_contains($uaLower, 'chrome') && !str_contains($uaLower, 'chromium') && !str_contains($uaLower, 'edg')) {
            $browser = 'Chrome';
        } elseif (str_contains($uaLower, 'firefox')) {
            $browser = 'Firefox';
        } elseif (str_contains($uaLower, 'safari') && !str_contains($uaLower, 'chrome')) {
            $browser = 'Safari';
        } elseif (str_contains($uaLower, 'opera') || str_contains($uaLower, 'opr')) {
            $browser = 'Opera';
        }

        return "{$osName} ({$browser})";
    }

    private static function getClientIp(Request $request): string
    {
        $forwarded = $request->header('X-Forwarded-For');
        if ($forwarded) {
            $parts = array_filter(array_map('trim', explode(',', $forwarded)));
            if (!empty($parts)) {
                return reset($parts);
            }
        }
        $realIp = $request->header('X-Real-IP');
        if ($realIp) {
            return trim($realIp);
        }

        return $request->ip() ?? '127.0.0.1';
    }

    private static function generateGuestName(string $sessionId): string
    {
        $val = 0;
        $len = strlen($sessionId);
        for ($i = 0; $i < $len; $i++) {
            $val = ($val * 31 + ord($sessionId[$i])) & 0x7FFFFFFF;
        }
        $num = ($val % 900) + 100;

        return "Guest_{$num}";
    }

    public function ping(Request $request)
    {
        $v = $request->validate([
            'session_id' => 'required|string|max:120',
            'halaman' => 'nullable|string|max:255',
            'is_vm' => 'nullable|boolean',
            'vm_type' => 'nullable|string|max:80',
            'gpu_info' => 'nullable|string|max:255',
        ]);

        $now = time();
        $sid = $v['session_id'];
        $visitors = Cache::get(self::CACHE_KEY, []);

        $existing = $visitors[$sid] ?? null;
        $visitors[$sid] = [
            'session_id' => $sid,
            'nama_guest' => $existing['nama_guest'] ?? self::generateGuestName($sid),
            'ip' => self::getClientIp($request),
            'perangkat' => self::parseUserAgent((string) $request->userAgent()),
            'halaman' => $v['halaman'] ?? '/',
            'is_vm' => (bool) ($v['is_vm'] ?? false),
            'vm_type' => $v['vm_type'] ?? 'Perangkat Fisik',
            'gpu_info' => $v['gpu_info'] ?? '',
            'first_seen' => $existing['first_seen'] ?? $now,
            'last_seen' => $now,
        ];

        foreach ($visitors as $k => $item) {
            if (($now - ($item['last_seen'] ?? 0)) > self::MAX_HISTORY_SECONDS) {
                unset($visitors[$k]);
            }
        }

        Cache::put(self::CACHE_KEY, $visitors, self::MAX_HISTORY_SECONDS);

        return response()->json(['status' => 'ok', 'nama_guest' => $visitors[$sid]['nama_guest']]);
    }

    public function stats()
    {
        $now = time();
        $visitors = Cache::get(self::CACHE_KEY, []);
        $list = [];
        $totalOnline = 0;

        foreach ($visitors as $v) {
            $detik = max(0, $now - ($v['last_seen'] ?? $now));
            $isOnline = $detik <= self::ONLINE_THRESHOLD_SECONDS;
            if ($isOnline) {
                $totalOnline++;
            }
            $list[] = [
                'session_id' => $v['session_id'],
                'nama_guest' => $v['nama_guest'],
                'ip' => $v['ip'],
                'perangkat' => $v['perangkat'],
                'halaman' => $v['halaman'],
                'is_vm' => $v['is_vm'],
                'vm_type' => $v['vm_type'],
                'gpu_info' => $v['gpu_info'],
                'detik_terakhir' => $detik,
                'is_online' => $isOnline,
                'waktu_mulai' => date('H:i:s', $v['first_seen'] ?? $now),
                'waktu_terakhir' => date('H:i:s', $v['last_seen'] ?? $now),
            ];
        }

        usort($list, fn ($a, $b) => $a['detik_terakhir'] <=> $b['detik_terakhir']);

        return response()->json([
            'total_online' => $totalOnline,
            'total_sesi' => count($list),
            'pengunjung' => $list,
        ]);
    }

    public function onlineCount()
    {
        $now = time();
        $visitors = Cache::get(self::CACHE_KEY, []);
        $totalOnline = 0;
        foreach ($visitors as $v) {
            if (($now - ($v['last_seen'] ?? 0)) <= self::ONLINE_THRESHOLD_SECONDS) {
                $totalOnline++;
            }
        }

        return response()->json(['total_online' => $totalOnline]);
    }

    public function liveGuests()
    {
        $now = time();
        $visitors = Cache::get(self::CACHE_KEY, []);
        $guests = [];
        foreach ($visitors as $v) {
            $detik = max(0, $now - ($v['last_seen'] ?? $now));
            if ($detik <= self::ONLINE_THRESHOLD_SECONDS) {
                $guests[] = [
                    'session_id' => $v['session_id'],
                    'nama_guest' => $v['nama_guest'],
                    'halaman' => $v['halaman'],
                    'perangkat' => $v['perangkat'],
                    'is_vm' => $v['is_vm'],
                    'vm_type' => $v['vm_type'],
                    'detik_terakhir' => $detik,
                ];
            }
        }
        usort($guests, fn ($a, $b) => $a['detik_terakhir'] <=> $b['detik_terakhir']);

        return response()->json(['total_online' => count($guests), 'guests' => $guests]);
    }
}
