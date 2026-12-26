<?php

namespace App\Http\Controllers;

use App\Services\FotmobService;
use App\Services\OvrService;
use App\Services\PrediksiHelperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class FotmobController extends Controller
{
    public function page(Request $request)
    {
        $leagues = $this->getLeaguesData();
        $selectedLiga = $request->query('liga');
        $teamsQuery = DB::table('tim as t')
            ->leftJoin('liga as l', 'l.id', '=', 't.id_liga')
            ->whereNotNull('t.fotmob_id')
            ->select('t.*', 'l.nama as nama_liga', 'l.negara');

        if ((string) $selectedLiga === '-10059') {
            $teamsQuery->where('t.is_piala_presiden', true);
        } elseif ($selectedLiga) {
            $teamsQuery->where('t.id_liga', (int) $selectedLiga);
        }

        $teams = $teamsQuery->orderByDesc('t.rating_ovr')->orderBy('t.nama')->get();
        $catalog = FotmobService::TOP_FOTMOB_CLUBS;

        return view('pages.klub.index', compact('leagues', 'teams', 'selectedLiga', 'catalog'));
    }

    public function detailPage(int $id)
    {
        $detail = $this->buildTeamDetail($id);
        if (!$detail) {
            abort(404, 'Klub tidak ditemukan.');
        }

        return view('pages.klub.show', ['tim' => $detail]);
    }

    private function getLeaguesData(): array
    {
        $ligas = DB::table('liga')->orderBy('id')->get();
        $res = [];

        $presCount = DB::table('tim')->where('is_piala_presiden', true)->whereNotNull('fotmob_id')->count();
        if ($presCount > 0) {
            $res[] = [
                'id' => -10059,
                'nama' => 'Piala Presiden',
                'negara' => 'Indonesia',
                'logo_url' => 'https://images.fotmob.com/image_resources/logo/leaguelogo/10059.png',
                'fotmob_id' => 10059,
                'jumlah_klub' => $presCount,
                'is_special_tournament' => true,
            ];
        }

        foreach ($ligas as $l) {
            $count = DB::table('tim')->where('id_liga', $l->id)->whereNotNull('fotmob_id')->count();
            if ($count === 0) {
                continue;
            }
            $res[] = [
                'id' => $l->id,
                'nama' => $l->nama,
                'negara' => $l->negara,
                'logo_url' => $l->logo_url,
                'fotmob_id' => $l->fotmob_id,
                'jumlah_klub' => $count,
                'is_special_tournament' => false,
            ];
        }

        return $res;
    }

    private function buildTeamDetail(int $id): ?array
    {
        $tim = DB::table('tim as t')
            ->leftJoin('liga as l', 'l.id', '=', 't.id_liga')
            ->where('t.id', $id)
            ->select('t.*', 'l.nama as nama_liga', 'l.negara')
            ->first();

        if (!$tim) {
            return null;
        }

        $pemains = DB::table('pemain as p')
            ->leftJoin('posisi as pos', 'pos.id', '=', 'p.posisi_asli_id')
            ->where('p.id_tim', $tim->id)
            ->select('p.*', 'pos.kode as posisi_asli_kode', 'pos.nama as posisi_asli_nama')
            ->get();

        $komposisiRows = DB::table('stat_atribut as sa')
            ->join('stat as s', 's.id', '=', 'sa.id_stat')
            ->join('atribut as a', 'a.id', '=', 'sa.id_atribut')
            ->select('s.kode as kode_stat', 'a.kode as kode_atribut', 'sa.bobot')
            ->get()->map(fn ($r) => (array) $r)->all();

        $bobotOvrRows = DB::table('bobot_ovr as bo')
            ->join('posisi as p', 'p.id', '=', 'bo.id_posisi')
            ->join('stat as s', 's.id', '=', 'bo.id_stat')
            ->select('p.kode as kode_posisi', 's.kode as kode_stat', 'bo.bobot')
            ->get()->map(fn ($r) => (array) $r)->all();

        $skuad = [];
        foreach ($pemains as $p) {
            $skorMap = PrediksiHelperService::ambilSkorTerkiniPemain((int) $p->id);
            $calc = OvrService::hitungSeluruhStatDanOvr($skorMap, $komposisiRows, $bobotOvrRows);
            $posKode = $p->posisi_asli_kode ?: 'GELANDANG_SERANG';
            $ovrCalc = $calc['ovr_per_posisi'][$posKode]['ovr'] ?? 75;
            $ovrPosDict = [];
            foreach ($calc['ovr_per_posisi'] as $k => $info) {
                $ovrPosDict[$k] = $info['ovr'];
            }

            $skuad[] = [
                'id' => (int) $p->id,
                'nama' => $p->nama,
                'fotmob_id' => $p->fotmob_id,
                'foto_path' => $p->foto_path,
                'nomor_punggung' => $p->nomor_punggung,
                'usia' => $p->usia,
                'negara' => $p->negara,
                'kaki_dominan' => $p->kaki_dominan,
                'posisi_asli' => $posKode,
                'ovr' => $ovrCalc,
                'ovr_per_posisi' => $ovrPosDict,
                'stats_kartu' => $calc['stats'],
            ];
        }

        usort($skuad, fn ($a, $b) => $b['ovr'] <=> $a['ovr']);

        return [
            'id' => (int) $tim->id,
            'nama' => $tim->nama,
            'fotmob_id' => $tim->fotmob_id,
            'logo_url' => $tim->logo_url,
            'id_liga' => $tim->id_liga,
            'nama_liga' => $tim->nama_liga ?? 'Umum',
            'negara' => $tim->negara ?? '-',
            'rating_ovr' => $tim->rating_ovr ?? 80,
            'rating_att' => $tim->rating_att ?? 80,
            'rating_mid' => $tim->rating_mid ?? 80,
            'rating_def' => $tim->rating_def ?? 80,
            'jumlah_pemain' => count($skuad),
            'skuad' => $skuad,
        ];
    }

    public function leagues()
    {
        return response()->json($this->getLeaguesData());
    }

    public function teams(Request $request)
    {
        $idLiga = $request->query('id_liga');
        $pialaPresiden = $request->boolean('piala_presiden', false);

        $query = DB::table('tim as t')
            ->leftJoin('liga as l', 'l.id', '=', 't.id_liga')
            ->whereNotNull('t.fotmob_id')
            ->select('t.*', 'l.nama as nama_liga', 'l.negara');

        if ((string) $idLiga === '-10059' || $pialaPresiden) {
            $query->where('t.is_piala_presiden', true);
        } elseif ($idLiga !== null && $idLiga !== '') {
            $query->where('t.id_liga', (int) $idLiga);
        }

        $tims = $query->orderByDesc('t.rating_ovr')->orderBy('t.nama')->get();
        $res = [];
        foreach ($tims as $t) {
            $playerCount = DB::table('pemain')->where('id_tim', $t->id)->count();
            $res[] = [
                'id' => $t->id,
                'nama' => $t->nama,
                'id_liga' => $t->id_liga,
                'nama_liga' => $t->nama_liga ?? 'Umum',
                'negara' => $t->negara ?? '-',
                'logo_url' => $t->logo_url,
                'fotmob_id' => $t->fotmob_id,
                'rating_ovr' => $t->rating_ovr ?? 78,
                'rating_att' => $t->rating_att ?? 78,
                'rating_mid' => $t->rating_mid ?? 77,
                'rating_def' => $t->rating_def ?? 76,
                'jumlah_pemain' => $playerCount,
                'is_piala_presiden' => (bool) $t->is_piala_presiden,
            ];
        }

        return response()->json($res);
    }

    public function teamDetail(int $id)
    {
        $detail = $this->buildTeamDetail($id);
        if (!$detail) {
            return response()->json(['detail' => 'Klub tidak ditemukan'], 404);
        }

        return response()->json($detail);
    }

    public function syncTeam(int $teamId)
    {
        try {
            $res = FotmobService::syncTeamAndPlayers($teamId);

            return response()->json($res);
        } catch (\Throwable $e) {
            return response()->json(['detail' => "Gagal menyinkronkan klub FotMob {$teamId}: {$e->getMessage()}"], 500);
        }
    }

    public function seedAll()
    {
        @set_time_limit(300);

        return response()->json(FotmobService::recreateAllFotmobData());
    }

    public function clearDummy()
    {
        $ids = DB::table('pemain')->where('is_dummy', true)->pluck('id')->all();
        if (!empty($ids)) {
            DB::table('hasil_atribut')->whereIn('id_pemain', $ids)->delete();
            DB::table('tim_pemain')->whereIn('id_pemain', $ids)->delete();
            DB::table('riwayat_prediksi')->whereIn('id_pemain', $ids)->delete();
            DB::table('pemain')->whereIn('id', $ids)->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menghapus ' . count($ids) . ' atlet dummy',
            'deleted_count' => count($ids),
        ]);
    }

    public function proxyImage(Request $request)
    {
        $url = (string) $request->query('url', '');
        $allowedHosts = [
            'https://images.fotmob.com/',
            'https://r2.thesportsdb.com/',
            'https://www.thesportsdb.com/',
            'https://a.espncdn.com/',
            'https://thumb.wikimedia.org/',
            'https://upload.wikimedia.org/',
        ];
        $isAllowed = false;
        foreach ($allowedHosts as $prefix) {
            if (str_starts_with($url, $prefix)) {
                $isAllowed = true;
                break;
            }
        }
        if (!$isAllowed) {
            return response()->json(['detail' => 'Hanya URL gambar terverifikasi yang diizinkan'], 400);
        }

        $cacheDir = public_path('uploads/fotmob_cache');
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }

        $cachePath = $cacheDir . DIRECTORY_SEPARATOR . md5($url) . '.png';
        if (is_file($cachePath) && filesize($cachePath) > 100) {
            return response()->file($cachePath, ['Cache-Control' => 'public, max-age=2592000']);
        }

        try {
            $headers = (str_contains($url, 'wikimedia.org'))
                ? ['User-Agent' => 'FootballExpertPro/1.0 (https://localhost:8001)']
                : FotmobService::HEADERS;
            $resp = Http::withoutVerifying()->withHeaders($headers)->timeout(10)->get($url);
            $contentType = (string) $resp->header('Content-Type', '');
            if ($resp->successful() && str_starts_with(strtolower($contentType), 'image/') && strlen($resp->body()) > 100) {
                file_put_contents($cachePath, $resp->body());

                return response($resp->body(), 200, [
                    'Content-Type' => $contentType ?: 'image/png',
                    'Cache-Control' => 'public, max-age=2592000',
                ]);
            }
        } catch (\Throwable $e) {

        }

        return response()->json(['detail' => 'Gambar tidak ditemukan'], 404);
    }
}
