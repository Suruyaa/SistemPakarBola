<?php

namespace Tests\Feature;

use Tests\TestCase;

class SistemPakarFeatureTest extends TestCase
{
    public function test_public_pages_return_200(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/pemain')->assertStatus(200);
        $this->get('/pemain/baru')->assertStatus(200);
        $this->get('/klub')->assertStatus(200);
        $this->get('/tim')->assertStatus(200);
        $this->get('/bandingkan')->assertStatus(200);
        $this->get('/pengujian')->assertStatus(200);
        $this->get('/pengujian?sumber=fotmob')->assertStatus(200);
        $this->get('/tutorial')->assertStatus(200);
        $this->get('/konsultasi')->assertStatus(200);
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->getJson('/api/auth/me')->assertStatus(401);
    }

    public function test_rest_api_endpoints_1_to_1(): void
    {
        $this->getJson('/api/health')->assertStatus(200)->assertJson(['status' => 'ok', 'db' => true]);
        $this->getJson('/api/atribut')->assertStatus(200)->assertJsonCount(17);
        $this->getJson('/api/posisi')->assertStatus(200)->assertJsonCount(7);
        $this->getJson('/api/formasi')->assertStatus(200)->assertJsonCount(4);
        $this->getJson('/api/fotmob/leagues')->assertStatus(200);
        $this->getJson('/api/fotmob/teams')->assertStatus(200);
        $this->getJson('/api/pengujian/akurasi?sumber=benchmark')->assertStatus(200)->assertJsonStructure(['akurasiTop1', 'akurasiTop2', 'confusionMatrix']);

        $this->postJson('/api/pengunjung/ping', ['session_id' => 'test-sid-123', 'halaman' => '/'])
            ->assertStatus(200)
            ->assertJson(['status' => 'ok']);

        $this->getJson('/api/pengunjung/stats')
            ->assertStatus(200)
            ->assertJsonStructure(['total_online', 'total_sesi', 'pengunjung']);

        $this->postJson('/api/konsultasi', ['pesan' => 'Bagaimana cara melatih sprint winger?', 'aktifkan_pencarian_web' => false])
            ->assertStatus(200)
            ->assertJsonStructure(['jawaban', 'sumber', 'topik_valid', 'sumber_web']);

        $firstPemainId = \Illuminate\Support\Facades\DB::table('pemain')->value('id');
        if ($firstPemainId) {
            $this->postJson('/api/simulasi', [
                'id_pemain' => $firstPemainId,
                'override' => ['KECEPATAN' => 90, 'SHOOTING' => 92],
            ])->assertStatus(200)->assertJsonStructure(['asli', 'simulasi', 'selisih']);

            $this->postJson('/api/tim/auto-assign', [
                'id_formasi' => 1,
                'id_pemain' => [$firstPemainId],
            ])->assertStatus(200)->assertJsonStructure(['id_formasi', 'penempatan', 'rata_rata_kecocokan', 'rata_rata_ovr']);
        }
    }
}
