<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FotmobService
{
    public const HEADERS = [
        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
        'Accept-Language' => 'en-US,en;q=0.9',
    ];

    public const TOP_FOTMOB_CLUBS = [
        ['id' => 9825, 'nama' => 'Arsenal', 'liga' => 'Premier League', 'negara' => 'England', 'ovr' => 86, 'att' => 85, 'mid' => 86, 'def' => 86],
        ['id' => 8456, 'nama' => 'Manchester City', 'liga' => 'Premier League', 'negara' => 'England', 'ovr' => 88, 'att' => 87, 'mid' => 90, 'def' => 86],
        ['id' => 10260, 'nama' => 'Manchester United', 'liga' => 'Premier League', 'negara' => 'England', 'ovr' => 82, 'att' => 82, 'mid' => 83, 'def' => 81],
        ['id' => 8650, 'nama' => 'Liverpool', 'liga' => 'Premier League', 'negara' => 'England', 'ovr' => 85, 'att' => 86, 'mid' => 84, 'def' => 85],
        ['id' => 8455, 'nama' => 'Chelsea', 'liga' => 'Premier League', 'negara' => 'England', 'ovr' => 82, 'att' => 83, 'mid' => 83, 'def' => 81],
        ['id' => 8586, 'nama' => 'Tottenham Hotspur', 'liga' => 'Premier League', 'negara' => 'England', 'ovr' => 82, 'att' => 84, 'mid' => 82, 'def' => 81],
        ['id' => 10261, 'nama' => 'Newcastle United', 'liga' => 'Premier League', 'negara' => 'England', 'ovr' => 82, 'att' => 82, 'mid' => 83, 'def' => 81],
        ['id' => 10252, 'nama' => 'Aston Villa', 'liga' => 'Premier League', 'negara' => 'England', 'ovr' => 82, 'att' => 83, 'mid' => 82, 'def' => 81],

        ['id' => 8633, 'nama' => 'Real Madrid', 'liga' => 'La Liga', 'negara' => 'Spain', 'ovr' => 88, 'att' => 89, 'mid' => 88, 'def' => 86],
        ['id' => 8634, 'nama' => 'FC Barcelona', 'liga' => 'La Liga', 'negara' => 'Spain', 'ovr' => 85, 'att' => 86, 'mid' => 85, 'def' => 84],
        ['id' => 9906, 'nama' => 'Atlético de Madrid', 'liga' => 'La Liga', 'negara' => 'Spain', 'ovr' => 84, 'att' => 83, 'mid' => 84, 'def' => 85],
        ['id' => 8315, 'nama' => 'Athletic Club', 'liga' => 'La Liga', 'negara' => 'Spain', 'ovr' => 81, 'att' => 82, 'mid' => 81, 'def' => 81],
        ['id' => 8560, 'nama' => 'Real Sociedad', 'liga' => 'La Liga', 'negara' => 'Spain', 'ovr' => 81, 'att' => 80, 'mid' => 82, 'def' => 81],
        ['id' => 10205, 'nama' => 'Villarreal', 'liga' => 'La Liga', 'negara' => 'Spain', 'ovr' => 80, 'att' => 81, 'mid' => 80, 'def' => 80],

        ['id' => 9823, 'nama' => 'FC Bayern München', 'liga' => 'Bundesliga', 'negara' => 'Germany', 'ovr' => 86, 'att' => 87, 'mid' => 86, 'def' => 84],
        ['id' => 8178, 'nama' => 'Bayer 04 Leverkusen', 'liga' => 'Bundesliga', 'negara' => 'Germany', 'ovr' => 85, 'att' => 85, 'mid' => 86, 'def' => 84],
        ['id' => 9789, 'nama' => 'Borussia Dortmund', 'liga' => 'Bundesliga', 'negara' => 'Germany', 'ovr' => 83, 'att' => 83, 'mid' => 83, 'def' => 82],

        ['id' => 8636, 'nama' => 'Inter', 'liga' => 'Serie A', 'negara' => 'Italy', 'ovr' => 85, 'att' => 85, 'mid' => 85, 'def' => 85],
        ['id' => 8564, 'nama' => 'AC Milan', 'liga' => 'Serie A', 'negara' => 'Italy', 'ovr' => 83, 'att' => 84, 'mid' => 82, 'def' => 83],
        ['id' => 9885, 'nama' => 'Juventus', 'liga' => 'Serie A', 'negara' => 'Italy', 'ovr' => 83, 'att' => 83, 'mid' => 83, 'def' => 84],
        ['id' => 9875, 'nama' => 'Napoli', 'liga' => 'Serie A', 'negara' => 'Italy', 'ovr' => 83, 'att' => 83, 'mid' => 83, 'def' => 82],
        ['id' => 8686, 'nama' => 'AS Roma', 'liga' => 'Serie A', 'negara' => 'Italy', 'ovr' => 81, 'att' => 82, 'mid' => 81, 'def' => 81],
        ['id' => 8524, 'nama' => 'Atalanta', 'liga' => 'Serie A', 'negara' => 'Italy', 'ovr' => 82, 'att' => 83, 'mid' => 82, 'def' => 81],
        ['id' => 8543, 'nama' => 'Lazio', 'liga' => 'Serie A', 'negara' => 'Italy', 'ovr' => 81, 'att' => 81, 'mid' => 81, 'def' => 81],

        ['id' => 9847, 'nama' => 'Paris Saint-Germain', 'liga' => 'Ligue 1', 'negara' => 'France', 'ovr' => 84, 'att' => 85, 'mid' => 84, 'def' => 83],
        ['id' => 9768, 'nama' => 'Sporting CP', 'liga' => 'Liga Portugal', 'negara' => 'Portugal', 'ovr' => 82, 'att' => 83, 'mid' => 81, 'def' => 81],
        ['id' => 9772, 'nama' => 'Benfica', 'liga' => 'Liga Portugal', 'negara' => 'Portugal', 'ovr' => 81, 'att' => 81, 'mid' => 82, 'def' => 80],
        ['id' => 8593, 'nama' => 'Ajax', 'liga' => 'Eredivisie', 'negara' => 'Netherlands', 'ovr' => 80, 'att' => 80, 'mid' => 80, 'def' => 79],

        ['id' => 6324, 'nama' => 'Timnas Indonesia', 'liga' => 'Tim Nasional', 'negara' => 'Indonesia', 'ovr' => 75, 'att' => 74, 'mid' => 76, 'def' => 75, 'is_piala_presiden' => false],

        ['id' => 165196, 'nama' => 'Persib Bandung', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 73, 'att' => 74, 'mid' => 73, 'def' => 72, 'is_piala_presiden' => true],
        ['id' => 165191, 'nama' => 'Persija Jakarta', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 73, 'att' => 73, 'mid' => 74, 'def' => 72, 'is_piala_presiden' => true],
        ['id' => 185751, 'nama' => 'Bali United FC', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 72, 'att' => 73, 'mid' => 72, 'def' => 71, 'is_piala_presiden' => true],
        ['id' => 930525, 'nama' => 'Persebaya Surabaya', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 72, 'att' => 72, 'mid' => 73, 'def' => 71, 'is_piala_presiden' => false],
        ['id' => 585858, 'nama' => 'Borneo FC Samarinda', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 72, 'att' => 72, 'mid' => 72, 'def' => 72, 'is_piala_presiden' => true],
        ['id' => 165200, 'nama' => 'Arema FC', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 71, 'att' => 71, 'mid' => 71, 'def' => 71, 'is_piala_presiden' => true],
        ['id' => 165198, 'nama' => 'PSM Makassar', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 71, 'att' => 71, 'mid' => 71, 'def' => 71, 'is_piala_presiden' => true],
        ['id' => 583034, 'nama' => 'Persis Solo', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 71, 'att' => 71, 'mid' => 71, 'def' => 70, 'is_piala_presiden' => true],
        ['id' => 585860, 'nama' => 'Dewa United FC', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 71, 'att' => 72, 'mid' => 71, 'def' => 70, 'is_piala_presiden' => false],
        ['id' => 165199, 'nama' => 'Madura United', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 70, 'att' => 70, 'mid' => 71, 'def' => 70, 'is_piala_presiden' => true],
        ['id' => 165206, 'nama' => 'Persita', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 69, 'att' => 69, 'mid' => 69, 'def' => 69, 'is_piala_presiden' => false],
        ['id' => 165197, 'nama' => 'Persik Kediri', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 69, 'att' => 69, 'mid' => 69, 'def' => 69, 'is_piala_presiden' => false],
        ['id' => 585847, 'nama' => 'PSS Sleman', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 69, 'att' => 69, 'mid' => 70, 'def' => 69, 'is_piala_presiden' => false],
        ['id' => 215564, 'nama' => 'Semen Padang FC', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 69, 'att' => 69, 'mid' => 69, 'def' => 68, 'is_piala_presiden' => false],
        ['id' => 585877, 'nama' => 'PSBS Biak', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 69, 'att' => 70, 'mid' => 69, 'def' => 68, 'is_piala_presiden' => false],
        ['id' => 1665351, 'nama' => 'Malut United', 'liga' => 'BRI Liga 1', 'negara' => 'Indonesia', 'ovr' => 69, 'att' => 70, 'mid' => 69, 'def' => 68, 'is_piala_presiden' => false],

        ['id' => 165203, 'nama' => 'PSMS Medan', 'liga' => 'Liga 2 Indonesia', 'negara' => 'Indonesia', 'ovr' => 68, 'att' => 68, 'mid' => 68, 'def' => 67, 'is_piala_presiden' => true],
        ['id' => 585850, 'nama' => 'PSIM Yogyakarta', 'liga' => 'Liga 2 Indonesia', 'negara' => 'Indonesia', 'ovr' => 68, 'att' => 68, 'mid' => 68, 'def' => 68, 'is_piala_presiden' => false],
        ['id' => 185749, 'nama' => 'Bhayangkara FC', 'liga' => 'Liga 2 Indonesia', 'negara' => 'Indonesia', 'ovr' => 69, 'att' => 69, 'mid' => 69, 'def' => 68, 'is_piala_presiden' => false],
        ['id' => 165194, 'nama' => 'Persijap Jepara', 'liga' => 'Liga 2 Indonesia', 'negara' => 'Indonesia', 'ovr' => 67, 'att' => 67, 'mid' => 67, 'def' => 67, 'is_piala_presiden' => false],
    ];

    public const LEAGUE_LOGOS = [
        'BRI Liga 1' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/8577.png',
        'Liga 2 Indonesia' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/10056.png',
        'Piala Presiden' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/10059.png',
        'Tim Nasional' => 'https://images.fotmob.com/image_resources/logo/teamlogo/6324.png',
        'Premier League' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/47.png',
        'La Liga' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/87.png',
        'Bundesliga' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/54.png',
        'Serie A' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/55.png',
        'Ligue 1' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/53.png',
        'Liga Portugal' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/61.png',
        'Eredivisie' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/57.png',
    ];

    private const ESPN_TEAM_MAP = [
        9825 => ['eng.1', 359],
        8456 => ['eng.1', 382],
        10260 => ['eng.1', 360],
        8650 => ['eng.1', 364],
        8455 => ['eng.1', 363],
        8586 => ['eng.1', 367],
        10261 => ['eng.1', 361],
        10252 => ['eng.1', 362],

        8633 => ['esp.1', 86],
        8634 => ['esp.1', 83],
        9906 => ['esp.1', 1068],
        8315 => ['esp.1', 93],
        8560 => ['esp.1', 89],
        10205 => ['esp.1', 102],

        9823 => ['ger.1', 132],
        8178 => ['ger.1', 131],
        9789 => ['ger.1', 124],

        8636 => ['ita.1', 110],
        8564 => ['ita.1', 103],
        9885 => ['ita.1', 111],
        9875 => ['ita.1', 114],
        8686 => ['ita.1', 104],
        8524 => ['ita.1', 105],
        8543 => ['ita.1', 112],

        9847 => ['fra.1', 160],
        9768 => ['por.1', 2250],
        9772 => ['por.1', 1929],
        8593 => ['ned.1', 139],

        6324 => ['fifa.worldq.afc', 4895],
    ];

    private const SEARCH_ALIASES = [
        'Timnas Indonesia' => 'Indonesia',
        'Persib Bandung' => 'Persib',
        'Persija Jakarta' => 'Persija',
        'Persebaya Surabaya' => 'Persebaya',
        'Arema FC' => 'Arema',
        'Bali United FC' => 'Bali_United',
        'Borneo FC Samarinda' => 'Borneo',
        'Dewa United FC' => 'Dewa_United',
        'Madura United' => 'Madura_United',
        'PSM Makassar' => 'PSM_Makassar',
        'Persis Solo' => 'Persis',
        'Bhayangkara FC' => 'Bhayangkara',
        'Semen Padang FC' => 'Semen_Padang',
        'PSS Sleman' => 'PSS_Sleman',
        'Persik Kediri' => 'Persik',
        'Persita' => 'Persita',
        'PSMS Medan' => 'PSMS',
        'PSIM Yogyakarta' => 'PSIM',
        'FC Bayern München' => 'Bayern_Munich',
        'FC Barcelona' => 'Barcelona',
        'Atlético de Madrid' => 'Atletico_Madrid',
        'Bayer 04 Leverkusen' => 'Bayer_Leverkusen',
        'Inter' => 'Inter_Milan',
        'Paris Saint-Germain' => 'Paris_Saint_Germain',
    ];

    public static function fetchTeamFromFotmob(int $teamId): array
    {
        $missingPhotoItems = [];
        foreach ($data['players'] as $idx => $p) {
            if (empty($p['photo_url'])) {
                $missingPhotoItems[$idx] = [
                    'name' => $p['name'],
                    'team_id' => $teamId,
                    'team_name' => $data['name'],
                ];
            }
        }
        if (!empty($missingPhotoItems)) {
            $resolvedPhotos = self::resolvePlayerPhotoUrlsBatch($missingPhotoItems);
            foreach ($resolvedPhotos as $idx => $photoUrl) {
                if ($photoUrl && isset($data['players'][$idx])) {
                    $data['players'][$idx]['photo_url'] = $photoUrl;
                }
            }
        }

        $clubMeta = null;
        foreach (self::TOP_FOTMOB_CLUBS as $c) {
            if ($c['id'] === $teamId) {
                $clubMeta = $c;
                break;
            }
        }

        $clubName = $clubMeta['nama'] ?? (string) $teamId;
        $leagueName = $clubMeta['liga'] ?? 'Kompetisi Resmi';
        $country = $clubMeta['negara'] ?? 'Internasional';
        $defaultBadge = "https://images.fotmob.com/image_resources/logo/teamlogo/{$teamId}.png";

        if (isset(self::ESPN_TEAM_MAP[$teamId])) {
            [$espnLeague, $espnTeamId] = self::ESPN_TEAM_MAP[$teamId];
            $espnData = self::fetchFromEspn($teamId, $espnLeague, $espnTeamId, $clubName, $leagueName, $country, $defaultBadge);
            if ($espnData !== null && !empty($espnData['players'])) {
                return $espnData;
            }
        }

        $localData = self::fetchFromLocalIndonesianDataset($teamId, $clubName, $leagueName, $country, $defaultBadge);
        if ($localData !== null && !empty($localData['players'])) {
            return $localData;
        }

        return self::fetchFromTheSportsDb($teamId, $clubName, $leagueName, $country, $defaultBadge);
    }

    private static function fetchFromEspn(
        int $teamId,
        string $espnLeague,
        int $espnTeamId,
        string $clubName,
        string $leagueName,
        string $country,
        string $defaultBadge
    ): ?array {
        try {
            $resp = Http::withoutVerifying()
                ->withHeaders(self::HEADERS)
                ->timeout(12)
                ->get("https://site.api.espn.com/apis/site/v2/sports/soccer/{$espnLeague}/teams/{$espnTeamId}/roster");

            if (!$resp->successful()) {
                return null;
            }

            $athletes = $resp->json('athletes') ?? [];
            if (!is_array($athletes) || empty($athletes)) {
                return null;
            }

            $players = [];
            foreach ($athletes as $member) {
                $pid = (int) ($member['id'] ?? 0);
                $pname = trim((string) ($member['fullName'] ?? $member['displayName'] ?? ''));
                if (!$pid || $pname === '') {
                    continue;
                }

                $posAbbr = strtoupper((string) data_get($member, 'position.abbreviation', ''));
                $posName = (string) data_get($member, 'position.name', '');
                $shirtNo = isset($member['jersey']) && is_numeric($member['jersey']) ? (int) $member['jersey'] : null;

                $heightVal = 180.0;
                if (isset($member['height']) && is_numeric($member['height']) && (float) $member['height'] > 50) {
                    $heightVal = round((float) $member['height'] * 2.54, 1);
                } elseif ($posAbbr === 'G') {
                    $heightVal = 190.0;
                } elseif ($posAbbr === 'D') {
                    $heightVal = 185.0;
                }
                $heightVal = max(155.0, min(210.0, $heightVal));

                $age = isset($member['age']) && is_numeric($member['age'])
                    ? max(16, min(45, (int) $member['age']))
                    : 25;

                $normalizedPos = self::normalizeEspnPosition($posAbbr, $posName, $heightVal, $shirtNo, $pid);
                $headshot = data_get($member, 'headshot.href');

                $players[] = [
                    'id' => $pid,
                    'name' => $pname,
                    'section' => strtolower($posName),
                    'role' => $posName,
                    'positions' => $normalizedPos,
                    'rating' => 7.2,
                    'height' => $heightVal,
                    'age' => $age,
                    'shirt_number' => $shirtNo,
                    'country' => $member['citizenship'] ?? $country,
                    'photo_url' => is_string($headshot) && $headshot !== '' ? $headshot : null,
                ];
            }

            return [
                'id' => $teamId,
                'name' => $clubName,
                'league' => $leagueName,
                'country' => $country,
                'logo_url' => $defaultBadge,
                'players' => $players,
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    private static function normalizeEspnPosition(string $abbr, string $name, float $heightCm, ?int $shirtNo, int $pid): string
    {
        $n = strtolower($name);
        if ($abbr === 'G' || str_contains($n, 'goalkeeper')) {
            return 'GK';
        }
        if ($abbr === 'D' || str_contains($n, 'defender')) {
            if (str_contains($n, 'left')) return 'LB';
            if (str_contains($n, 'right')) return 'RB';
            if (str_contains($n, 'center') || str_contains($n, 'centre')) return 'CB';
            $fbNumbers = [2, 3, 12, 19, 22, 23, 25, 27, 30, 32, 33, 35, 66];
            if (($shirtNo && in_array($shirtNo, $fbNumbers, true)) || $heightCm < 183.5) {
                return ($pid % 2 === 0) ? 'LB' : 'RB';
            }
            return 'CB';
        }
        if ($abbr === 'M' || str_contains($n, 'midfield')) {
            if (str_contains($n, 'defensive')) return 'CDM';
            if (str_contains($n, 'attacking')) return 'CAM';
            $dmNumbers = [4, 5, 6, 14, 16, 18, 24, 28, 36, 41];
            if (($shirtNo && in_array($shirtNo, $dmNumbers, true)) || $heightCm >= 184.0) {
                return 'CDM';
            }
            return 'CAM';
        }
        if ($abbr === 'F' || str_contains($n, 'forward') || str_contains($n, 'striker')) {
            if (str_contains($n, 'wing')) return ($pid % 2 === 0) ? 'LW' : 'RW';
            $stNumbers = [9, 19, 29, 99];
            if (($shirtNo && in_array($shirtNo, $stNumbers, true)) || $heightCm >= 183.5) {
                return 'ST';
            }
            return ($pid % 2 === 0) ? 'LW' : 'RW';
        }

        return self::normalizeSportsDbPosition($name ?: $abbr);
    }

    private static function fetchFromLocalIndonesianDataset(
        int $teamId,
        string $clubName,
        string $leagueName,
        string $country,
        string $defaultBadge
    ): ?array {
        $filePath = database_path('seeders/data/liga_indonesia_squads.json');
        if (!is_file($filePath)) {
            return null;
        }
        $all = json_decode((string) file_get_contents($filePath), true);
        if (!is_array($all) || empty($all[(string) $teamId])) {
            return null;
        }

        $players = [];
        foreach ($all[(string) $teamId] as $p) {
            $pos = strtoupper((string) ($p['positions'] ?? 'CM'));
            $players[] = [
                'id' => (int) $p['id'],
                'name' => (string) $p['name'],
                'section' => strtolower($pos),
                'role' => $pos,
                'positions' => $pos,
                'rating' => 7.1,
                'height' => (float) ($p['height'] ?? 176.0),
                'age' => (int) ($p['age'] ?? 25),
                'shirt_number' => isset($p['shirt_number']) ? (int) $p['shirt_number'] : null,
                'country' => (string) ($p['country'] ?? 'Indonesia'),
                'photo_url' => $p['photo_url'] ?? null,
            ];
        }

        return [
            'id' => $teamId,
            'name' => $clubName,
            'league' => $leagueName,
            'country' => $country,
            'logo_url' => $defaultBadge,
            'players' => $players,
        ];
    }

    private static function fetchFromTheSportsDb(
        int $teamId,
        string $clubName,
        string $leagueName,
        string $country,
        string $defaultBadge
    ): array {
        $apiKey = (string) config('services.thesportsdb.key', '123');
        $baseUrl = "https://www.thesportsdb.com/api/v1/json/{$apiKey}";

        $primaryQuery = self::SEARCH_ALIASES[$clubName] ?? str_replace(' ', '_', $clubName);
        $candidates = array_values(array_unique([$primaryQuery, $clubName]));

        $team = null;
        foreach ($candidates as $queryName) {
            $searchResp = Http::withoutVerifying()->timeout(15)->get("{$baseUrl}/searchteams.php", ['t' => $queryName]);
            if ($searchResp->status() === 429 || str_contains($searchResp->body(), '1015')) {
                throw new RuntimeException('Batas permintaan API sementara tercapai (rate limit). Tunggu ~30 detik lalu coba lagi.');
            }
            if (!$searchResp->successful()) {
                continue;
            }
            $teams = $searchResp->json('teams') ?? [];
            foreach ($teams as $t) {
                if (strtolower($t['strSport'] ?? '') === 'soccer') {
                    $team = $t;
                    break 2;
                }
            }
            if (!empty($teams)) {
                $team = $teams[0];
                break;
            }
        }

        if (!$team) {
            throw new RuntimeException("Klub {$clubName} tidak ditemukan pada sumber data eksternal.");
        }

        $sportsDbTeamId = $team['idTeam'];
        $name = $team['strTeam'] ?? $clubName;
        $logoUrl = $team['strBadge'] ?? $team['strLogo'] ?? $defaultBadge;

        $playersResp = Http::withoutVerifying()->timeout(15)->get("{$baseUrl}/lookup_all_players.php", ['id' => $sportsDbTeamId]);
        $rawPlayers = $playersResp->successful() ? ($playersResp->json('player') ?? []) : [];

        $players = [];
        foreach ($rawPlayers as $member) {
            $posRaw = trim((string) ($member['strPosition'] ?? ''));
            $posLow = strtolower($posRaw);
            if (str_contains($posLow, 'coach') || str_contains($posLow, 'manager') || str_contains($posLow, 'director')) {
                continue;
            }

            $pid = (int) ($member['idPlayer'] ?? 0);
            $pname = trim((string) ($member['strPlayer'] ?? ''));
            if (!$pid || $pname === '') {
                continue;
            }

            $heightVal = 180.0;
            $hStr = (string) ($member['strHeight'] ?? '');
            if (preg_match('/(\d\.\d{1,2})\s*m/i', $hStr, $hm)) {
                $heightVal = round((float) $hm[1] * 100.0, 1);
            } elseif (preg_match('/(1\d{2}|2\d{2})\s*cm/i', $hStr, $hm)) {
                $heightVal = (float) $hm[1];
            } elseif (str_contains($posLow, 'goalkeeper')) {
                $heightVal = 190.0;
            } elseif (str_contains($posLow, 'centre-back') || str_contains($posLow, 'defender')) {
                $heightVal = 186.0;
            }
            $heightVal = max(155.0, min(210.0, $heightVal));

            $age = 25;
            if (!empty($member['dateBorn']) && preg_match('/^(\d{4})-/', $member['dateBorn'], $ym)) {
                $age = max(16, min(45, (int) date('Y') - (int) $ym[1]));
            }

            $shirtNo = isset($member['strNumber']) && is_numeric($member['strNumber']) ? (int) $member['strNumber'] : null;
            $photoUrl = $member['strCutout'] ?: ($member['strThumb'] ?: null);

            $players[] = [
                'id' => $pid,
                'name' => $pname,
                'section' => $posLow,
                'role' => $posRaw,
                'positions' => self::normalizeSportsDbPosition($posRaw),
                'rating' => 7.2,
                'height' => $heightVal,
                'age' => $age,
                'shirt_number' => $shirtNo,
                'country' => $member['strNationality'] ?? $country,
                'photo_url' => $photoUrl,
            ];
        }

        return [
            'id' => $teamId,
            'name' => $name,
            'league' => $leagueName,
            'country' => $country,
            'logo_url' => $logoUrl,
            'players' => $players,
        ];
    }

    private static function normalizeSportsDbPosition(string $pos): string
    {
        $p = strtolower($pos);
        if (str_contains($p, 'goalkeeper') || $p === 'gk') return 'GK';
        if (str_contains($p, 'centre-back') || str_contains($p, 'center-back') || str_contains($p, 'central defender')) return 'CB';
        if (str_contains($p, 'left-back') || str_contains($p, 'left back') || str_contains($p, 'wing-back')) return 'LB';
        if (str_contains($p, 'right-back') || str_contains($p, 'right back') || str_contains($p, 'full-back')) return 'RB';
        if (str_contains($p, 'defender') || str_contains($p, 'defence')) return 'CB';
        if (str_contains($p, 'defensive mid')) return 'CDM';
        if (str_contains($p, 'attacking mid')) return 'CAM';
        if (str_contains($p, 'left wing') || str_contains($p, 'left mid')) return 'LW';
        if (str_contains($p, 'right wing') || str_contains($p, 'right mid') || str_contains($p, 'winger')) return 'RW';
        if (str_contains($p, 'midfield')) return 'CM';
        if (str_contains($p, 'striker') || str_contains($p, 'forward') || str_contains($p, 'attacker')) return 'ST';
        return 'CM';
    }

    public static function mapFotmobPosition(string $section, string $posDesc): string
    {
        $sec = strtolower($section);
        $tokens = array_filter(preg_split('/[, \/]+/', strtoupper($posDesc)) ?: []);

        if ($sec === 'keepers' || in_array('GK', $tokens, true)) {
            return 'KIPER';
        }
        if (array_intersect($tokens, ['ST', 'CF'])) {
            return 'STRIKER';
        }
        if (array_intersect($tokens, ['LW', 'RW'])) {
            return 'WINGER';
        }
        if (array_intersect($tokens, ['CAM', 'AM'])) {
            return 'GELANDANG_SERANG';
        }
        if (array_intersect($tokens, ['CDM', 'DM'])) {
            return 'GELANDANG_BERTAHAN';
        }
        if (in_array('CM', $tokens, true)) {
            return 'GELANDANG_SERANG';
        }
        if (array_intersect($tokens, ['LM', 'RM'])) {
            return 'WINGER';
        }
        if (array_intersect($tokens, ['LB', 'RB', 'LWB', 'RWB'])) {
            return 'BEK_SAYAP';
        }
        if (in_array('CB', $tokens, true)) {
            return 'BEK_TENGAH';
        }

        return match ($sec) {
            'defenders' => 'BEK_TENGAH',
            'midfielders' => 'GELANDANG_SERANG',
            'attackers' => 'STRIKER',
            default => 'GELANDANG_SERANG',
        };
    }

    public static function syncTeamAndPlayers(int $teamId): array
    {
        $data = self::fetchTeamFromFotmob($teamId);
        if (empty($data['players'])) {
            throw new RuntimeException("Daftar pemain untuk {$data['name']} kosong.");
        }

        $missingPhotoItems = [];
        foreach ($data['players'] as $idx => $p) {
            if (empty($p['photo_url'])) {
                $missingPhotoItems[$idx] = [
                    'name' => $p['name'],
                    'team_id' => $teamId,
                    'team_name' => $data['name'],
                ];
            }
        }
        if (!empty($missingPhotoItems)) {
            $resolvedPhotos = self::resolvePlayerPhotoUrlsBatch($missingPhotoItems);
            foreach ($resolvedPhotos as $idx => $photoUrl) {
                if ($photoUrl && isset($data['players'][$idx])) {
                    $data['players'][$idx]['photo_url'] = $photoUrl;
                }
            }
        }

        $clubMeta = null;
        foreach (self::TOP_FOTMOB_CLUBS as $c) {
            if ($c['id'] === $teamId) {
                $clubMeta = $c;
                break;
            }
        }

        $targetLiga = $clubMeta['liga'] ?? $data['league'];
        $targetNegara = $clubMeta['negara'] ?? $data['country'];

        $posCache = DB::table('posisi')->pluck('id', 'kode')->toArray();
        $attrCache = DB::table('atribut')->get()->keyBy('kode');
        $today = now()->toDateString();
        $createdPlayers = 0;

        DB::transaction(function () use ($data, $teamId, $clubMeta, $targetLiga, $targetNegara, $posCache, $attrCache, $today, &$createdPlayers) {
            $liga = DB::table('liga')->where('nama', $targetLiga)->first();
            if (!$liga) {
                $ligaId = DB::table('liga')->insertGetId([
                    'nama' => $targetLiga,
                    'negara' => $targetNegara,
                    'logo_url' => self::LEAGUE_LOGOS[$targetLiga] ?? $data['logo_url'],
                    'fotmob_id' => $teamId,
                ]);
            } else {
                $ligaId = $liga->id;
            }

            $defaultFormasi = DB::table('formasi')->where('nama', '4-3-3')->first();
            $formasiId = $defaultFormasi ? $defaultFormasi->id : 1;

            $ratingOvr = $clubMeta['ovr'] ?? 83;
            $ratingAtt = $clubMeta['att'] ?? 83;
            $ratingMid = $clubMeta['mid'] ?? 82;
            $ratingDef = $clubMeta['def'] ?? 82;
            $isPres = (bool) ($clubMeta['is_piala_presiden'] ?? false);

            $tim = DB::table('tim')->where('fotmob_id', $teamId)->first();
            if (!$tim) {
                $timId = DB::table('tim')->insertGetId([
                    'nama' => $data['name'],
                    'id_formasi' => $formasiId,
                    'id_liga' => $ligaId,
                    'logo_url' => $data['logo_url'],
                    'fotmob_id' => $teamId,
                    'rating_ovr' => $ratingOvr,
                    'rating_att' => $ratingAtt,
                    'rating_mid' => $ratingMid,
                    'rating_def' => $ratingDef,
                    'is_piala_presiden' => $isPres,
                    'dibuat_pada' => now(),
                ]);
            } else {
                $timId = $tim->id;
                DB::table('tim')->where('id', $timId)->update([
                    'nama' => $data['name'],
                    'logo_url' => $data['logo_url'],
                    'id_liga' => $ligaId,
                    'rating_ovr' => $ratingOvr,
                    'rating_att' => $ratingAtt,
                    'rating_mid' => $ratingMid,
                    'rating_def' => $ratingDef,
                    'is_piala_presiden' => $isPres,
                ]);
            }

            $oldIds = DB::table('pemain')->where('id_tim', $timId)->pluck('id')->all();
            if (!empty($oldIds)) {
                DB::table('hasil_atribut')->whereIn('id_pemain', $oldIds)->delete();
                DB::table('tim_pemain')->whereIn('id_pemain', $oldIds)->delete();
                DB::table('pemain')->whereIn('id', $oldIds)->delete();
            }

            foreach ($data['players'] as $p) {
                $posKode = self::mapFotmobPosition($p['section'], $p['positions']);
                $posId = $posCache[$posKode] ?? null;

                $isGk = $posKode === 'KIPER';
                $isStriker = $posKode === 'STRIKER';
                $isWinger = $posKode === 'WINGER';
                $isMidAtt = $posKode === 'GELANDANG_SERANG';
                $isMidDef = $posKode === 'GELANDANG_BERTAHAN';
                $isDefCentre = $posKode === 'BEK_TENGAH';
                $isDefWing = $posKode === 'BEK_SAYAP';

                $posUpper = strtoupper($p['positions']);
                $kaki = (str_contains($posUpper, 'LB') || str_contains($posUpper, 'LW')) ? 'kiri' : 'kanan';

                $pemainId = DB::table('pemain')->insertGetId([
                    'nama' => $p['name'],
                    'kaki_dominan' => $kaki,
                    'foto_path' => $p['photo_url'],
                    'posisi_asli_id' => $posId,
                    'id_tim' => $timId,
                    'fotmob_id' => $p['id'],
                    'nomor_punggung' => $p['shirt_number'],
                    'usia' => $p['age'],
                    'negara' => $p['country'],
                    'is_dummy' => false,
                    'persetujuan_data' => true,
                    'dibuat_pada' => now(),
                ]);
                $createdPlayers++;

                $clubBoost = ($ratingOvr - 80) / 10.0;
                $starterBoost = ($p['shirt_number'] && $p['shirt_number'] >= 1 && $p['shirt_number'] <= 11) ? 0.12 : 0.0;
                $pVar = ((($p['id'] * 31 + strlen($p['name']) * 7) % 21) - 10) / 100.0;

                $baseFactor = (($p['rating'] - 6.0) / 3.0) + ($clubBoost * 0.25) + $starterBoost + $pVar;
                $baseFactor = min(0.95, max(0.22, $baseFactor));

                $speedSec = 4.48 - (0.30 * $baseFactor) + ($pVar * 0.15);
                $accelSec = 2.02 - (0.24 * $baseFactor) + ($pVar * 0.08);
                $staminaMeter = 2550 + (int) (550 * $baseFactor) + (int) ($pVar * 200);
                $dribblingSec = 11.8 - (2.2 * $baseFactor) - ($pVar * 0.4);
                $passingVal = !$isGk ? (5.5 + 2.5 * $baseFactor) : 5.0;
                $shootingVal = 3.8;
                $duelVal = 5.5 + 2.4 * $baseFactor;
                $tacklingVal = 3.2;
                $markingVal = 3.2;
                $headingVal = 4.2;
                $visiVal = 5.0;

                if ($isWinger) {
                    $speedSec -= 0.34;
                    $accelSec -= 0.18;
                    $staminaMeter += 280;
                    $dribblingSec -= 1.6;
                    $shootingVal = 6.2 + 2.6 * $baseFactor;
                    $passingVal = 5.8 + 1.8 * $baseFactor;
                    $headingVal = 4.0;
                    $duelVal = 5.2 + 1.4 * $baseFactor;
                } elseif ($isStriker) {
                    $speedSec -= 0.18;
                    $accelSec -= 0.10;
                    $dribblingSec += 0.9;
                    $shootingVal = 7.4 + 2.4 * $baseFactor;
                    $headingVal = 7.2 + 2.2 * $baseFactor;
                    $duelVal = 7.2 + 2.3 * $baseFactor;
                    $staminaMeter -= 180;
                    $passingVal = 5.2 + 1.5 * $baseFactor;
                } elseif ($isMidAtt) {
                    $passingVal = 7.4 + 2.4 * $baseFactor;
                    $visiVal = 7.6 + 2.2 * $baseFactor;
                    $dribblingSec -= 1.1;
                    $shootingVal = 6.6 + 2.4 * $baseFactor;
                    $speedSec -= 0.08;
                } elseif ($isMidDef) {
                    $passingVal = 7.2 + 2.3 * $baseFactor;
                    $visiVal = 7.2 + 2.2 * $baseFactor;
                    $staminaMeter += 420;
                    $tacklingVal = 7.4 + 2.2 * $baseFactor;
                    $markingVal = 7.0 + 2.2 * $baseFactor;
                    $dribblingSec += 0.8;
                    $shootingVal = 4.2;
                } elseif ($isDefWing) {
                    $speedSec -= 0.28;
                    $staminaMeter += 520;
                    $tacklingVal = 7.2 + 2.2 * $baseFactor;
                    $passingVal = 6.8 + 2.2 * $baseFactor;
                    $dribblingSec -= 0.6;
                    $markingVal = 5.6;
                    $headingVal = 4.8;
                    $visiVal = 5.2;
                } elseif ($isDefCentre) {
                    $speedSec += 0.26;
                    $tacklingVal = 7.8 + 2.0 * $baseFactor;
                    $markingVal = 7.6 + 2.1 * $baseFactor;
                    $headingVal = 7.8 + 2.0 * $baseFactor;
                    $duelVal = 7.6 + 2.1 * $baseFactor;
                    $dribblingSec += 1.4;
                    $visiVal = 5.2;
                } elseif ($isGk) {
                    $speedSec += 0.35;
                    $dribblingSec += 2.2;
                }

                $gkRefleks = 205 + (int) (75 * (1.0 - $baseFactor));
                $gkTangkapan = min(9.5, max(6.5, 7.2 + 2.5 * $baseFactor));
                $gkDistribusi = min(58.0, max(38.0, 42.0 + 15.0 * $baseFactor));
                $gkPositioning = min(9.5, max(6.8, 7.2 + 2.4 * $baseFactor));

                $rawVals = [
                    'TINGGI' => (float) $p['height'],
                    'KECEPATAN' => round(max(3.6, min(7.8, $speedSec)), 2),
                    'AKSELERASI' => round(max(1.5, min(3.2, $accelSec)), 2),
                    'STAMINA' => (float) max(1800, min(3800, $staminaMeter)),
                    'LOMPAT' => (float) max(25, min(85, 46 + (int) (26 * $baseFactor) + (int) ($pVar * 12))),
                    'DRIBBLING' => round(max(6.5, min(20.0, $dribblingSec)), 1),
                    'PASSING' => round(min(10.0, max(1.0, $passingVal)), 1),
                    'SHOOTING' => round(min(10.0, max(1.0, $shootingVal)), 1),
                    'DUEL_FISIK' => round(min(10.0, max(1.0, $duelVal)), 1),
                    'TACKLING' => round(min(10.0, max(1.0, $tacklingVal)), 1),
                    'MARKING' => round(min(10.0, max(1.0, $markingVal)), 1),
                    'HEADING' => round(min(10.0, max(1.0, $headingVal)), 1),
                    'VISI' => round(min(10.0, max(1.0, $visiVal)), 1),
                ];

                if ($isGk) {
                    $rawVals['POSITIONING'] = round($gkPositioning, 1);
                    $rawVals['REFLEKS'] = (float) $gkRefleks;
                    $rawVals['TANGKAPAN'] = round($gkTangkapan, 1);
                    $rawVals['DISTRIBUSI'] = round($gkDistribusi, 1);
                }

                $hasilRows = [];
                foreach ($rawVals as $aKode => $rVal) {
                    $attr = $attrCache->get($aKode);
                    if (!$attr) {
                        continue;
                    }
                    $skor = KonversiService::konversiNilaiKeSkor(
                        (float) $rVal,
                        (float) $attr->nilai_skor_1,
                        (float) $attr->nilai_skor_99,
                        (float) $attr->nilai_valid_min,
                        (float) $attr->nilai_valid_maks
                    );
                    $hasilRows[] = [
                        'id_pemain' => $pemainId,
                        'id_atribut' => $attr->id,
                        'nilai_mentah' => $rVal,
                        'skor' => $skor,
                        'tanggal_tes' => $today,
                        'dibuat_pada' => now(),
                    ];
                }
                if (!empty($hasilRows)) {
                    DB::table('hasil_atribut')->insert($hasilRows);
                }
            }
        });

        return [
            'status' => 'success',
            'club_name' => $data['name'],
            'players_count' => $createdPlayers,
        ];
    }

    public static function resolvePlayerPhotoUrlsBatch(array $items): array
    {
        if (empty($items)) {
            return [];
        }

        $resolved = [];
        $candidates = [];
        $keys = array_keys($items);

        foreach (array_chunk($keys, 20) as $chunkKeys) {
            try {
                $responses = Http::pool(function (Pool $pool) use ($chunkKeys, $items) {
                    foreach ($chunkKeys as $k) {
                        $name = (string) ($items[$k]['name'] ?? '');
                        $pool->as((string) $k)
                            ->withoutVerifying()
                            ->withHeaders(self::HEADERS)
                            ->timeout(6)
                            ->get('https://apigw.fotmob.com/searchapi/suggest', [
                                'term' => $name,
                                'lang' => 'en',
                            ]);
                    }
                });

                foreach ($chunkKeys as $k) {
                    $resp = $responses[(string) $k] ?? null;
                    if (!$resp || $resp instanceof \Throwable || !$resp->successful()) {
                        continue;
                    }
                    $options = data_get($resp->json(), 'squadMemberSuggest.0.options', []);
                    if (!is_array($options) || empty($options)) {
                        continue;
                    }
                    $targetTeamId = (int) ($items[$k]['team_id'] ?? 0);
                    $targetTeamName = mb_strtolower((string) ($items[$k]['team_name'] ?? ''));

                    $bestPid = self::pickBestFotmobPlayerId($options, $targetTeamId, $targetTeamName);
                    if ($bestPid) {
                        $candidates[$k] = "https://images.fotmob.com/image_resources/playerimages/{$bestPid}.png";
                    }
                }
            } catch (\Throwable $e) {
            }
        }

        if (!empty($candidates)) {
            $candKeys = array_keys($candidates);
            foreach (array_chunk($candKeys, 25) as $chunkKeys) {
                try {
                    $checks = Http::pool(function (Pool $pool) use ($chunkKeys, $candidates) {
                        foreach ($chunkKeys as $k) {
                            $pool->as((string) $k)
                                ->withoutVerifying()
                                ->withHeaders(self::HEADERS)
                                ->timeout(6)
                                ->head($candidates[$k]);
                        }
                    });
                    foreach ($chunkKeys as $k) {
                        $resp = $checks[(string) $k] ?? null;
                        if ($resp && !($resp instanceof \Throwable) && $resp->successful()) {
                            $ct = strtolower((string) $resp->header('Content-Type', ''));
                            if ($ct === '' || str_starts_with($ct, 'image/')) {
                                $resolved[$k] = $candidates[$k];
                            }
                        }
                    }
                } catch (\Throwable $e) {
                }
            }
        }

        $stillMissing = [];
        foreach ($items as $k => $info) {
            if (empty($resolved[$k]) && !empty($info['name'])) {
                $stillMissing[$k] = (string) $info['name'];
            }
        }

        if (!empty($stillMissing)) {
            $wikiPhotos = self::fetchWikipediaThumbsBatch($stillMissing);
            foreach ($wikiPhotos as $k => $url) {
                $resolved[$k] = $url;
            }
        }

        return $resolved;
    }

    private static function pickBestFotmobPlayerId(array $options, int $targetTeamId, string $targetTeamName): ?string
    {
        $nonCoaches = array_values(array_filter($options, fn ($o) => !data_get($o, 'payload.isCoach', false)));
        if (empty($nonCoaches)) {
            $nonCoaches = $options;
        }

        if ($targetTeamId > 0) {
            foreach ($nonCoaches as $opt) {
                if ((int) data_get($opt, 'payload.teamId', 0) === $targetTeamId) {
                    $id = self::extractFotmobOptionId($opt);
                    if ($id) return $id;
                }
            }
        }

        if ($targetTeamName !== '') {
            $firstWord = explode(' ', $targetTeamName)[0] ?? $targetTeamName;
            foreach ($nonCoaches as $opt) {
                $optTeam = mb_strtolower((string) data_get($opt, 'payload.teamName', ''));
                if ($optTeam !== '' && (str_contains($optTeam, $targetTeamName) || str_contains($targetTeamName, $optTeam) || (mb_strlen($firstWord) >= 4 && str_contains($optTeam, $firstWord)))) {
                    $id = self::extractFotmobOptionId($opt);
                    if ($id) return $id;
                }
            }
        }

        return self::extractFotmobOptionId($nonCoaches[0]);
    }

    private static function extractFotmobOptionId(array $opt): ?string
    {
        $pid = data_get($opt, 'payload.id');
        if ($pid && is_numeric($pid)) {
            return (string) $pid;
        }
        $text = (string) ($opt['text'] ?? '');
        if (str_contains($text, '|')) {
            $parts = explode('|', $text);
            if (!empty($parts[1]) && is_numeric($parts[1])) {
                return (string) $parts[1];
            }
        }

        return null;
    }

    private static function fetchWikipediaThumbsBatch(array $keyToName): array
    {
        $found = [];
        $nameToKeys = [];
        foreach ($keyToName as $k => $name) {
            $norm = mb_strtolower(trim($name));
            $nameToKeys[$norm][] = $k;
        }

        $uniqueNames = array_values(array_unique(array_values($keyToName)));
        foreach (array_chunk($uniqueNames, 40) as $chunk) {
            try {
                $resp = Http::withoutVerifying()
                    ->withHeaders(['User-Agent' => 'FootballExpertPro/1.0'])
                    ->timeout(8)
                    ->get('https://en.wikipedia.org/w/api.php', [
                        'action' => 'query',
                        'format' => 'json',
                        'prop' => 'pageimages',
                        'piprop' => 'thumbnail',
                        'pithumbsize' => 300,
                        'redirects' => 1,
                        'titles' => implode('|', $chunk),
                    ]);

                if (!$resp->successful()) {
                    continue;
                }

                $json = $resp->json();
                $redirectMap = [];
                foreach (data_get($json, 'query.normalized', []) as $n) {
                    $redirectMap[mb_strtolower($n['to'])] = mb_strtolower($n['from']);
                }
                foreach (data_get($json, 'query.redirects', []) as $r) {
                    $from = $redirectMap[mb_strtolower($r['from'])] ?? mb_strtolower($r['from']);
                    $redirectMap[mb_strtolower($r['to'])] = $from;
                }

                foreach (data_get($json, 'query.pages', []) as $page) {
                    $thumb = data_get($page, 'thumbnail.source');
                    $title = mb_strtolower((string) ($page['title'] ?? ''));
                    if (!$thumb || $title === '') {
                        continue;
                    }
                    $thumb = preg_replace('/\?.*$/', '', (string) $thumb) ?? (string) $thumb;
                    if (strlen($thumb) > 255) {
                        continue;
                    }
                    $origKey = $redirectMap[$title] ?? $title;
                    foreach ($nameToKeys[$origKey] ?? ($nameToKeys[$title] ?? []) as $k) {
                        $found[$k] = $thumb;
                    }
                }
            } catch (\Throwable $e) {
            }
        }

        return $found;
    }

    public static function recreateAllFotmobData(): array
    {
        $cacheDir = public_path('uploads/fotmob_cache');
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }

        $createdClubs = 0;
        $totalPlayers = 0;
        $syncedNames = [];
        $errors = [];

        foreach (self::TOP_FOTMOB_CLUBS as $c) {
            try {
                $res = self::syncTeamAndPlayers($c['id']);
                $createdClubs++;
                $totalPlayers += $res['players_count'] ?? 0;
                $syncedNames[] = $res['club_name'] ?? $c['nama'];
                usleep(120000);
            } catch (\Throwable $e) {
                $errors[] = "{$c['nama']}: {$e->getMessage()}";
            }
        }

        return [
            'status' => $createdClubs > 0 ? 'success' : 'error',
            'created_clubs' => $createdClubs,
            'total_players' => $totalPlayers,
            'clubs' => $syncedNames,
            'errors' => $errors,
        ];
    }
}
