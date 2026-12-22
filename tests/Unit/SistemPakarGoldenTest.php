<?php

namespace Tests\Unit;

use App\Services\FormasiService;
use App\Services\InferenceService;
use App\Services\KonversiService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class SistemPakarGoldenTest extends TestCase
{
    public function test_golden_konversi_nilai_ke_skor(): void
    {

        $this->assertSame(62, KonversiService::konversiNilaiKeSkor(4.5, 5.5, 3.9, 3.5, 8.0));
        $this->assertSame(87, KonversiService::konversiNilaiKeSkor(4.1, 5.5, 3.9, 3.5, 8.0));
        $this->assertSame(68, KonversiService::konversiNilaiKeSkor(4.4, 5.5, 3.9, 3.5, 8.0));

        $this->assertSame(50, KonversiService::konversiNilaiKeSkor(2600, 1800, 3400, 1000, 4000));
        $this->assertSame(75, KonversiService::konversiNilaiKeSkor(3000, 1800, 3400, 1000, 4000));

        $this->assertSame(23, KonversiService::konversiNilaiKeSkor(3, 1, 10, 1, 10));
        $this->assertSame(88, KonversiService::konversiNilaiKeSkor(9, 1, 10, 1, 10));

        $this->assertSame(89, KonversiService::konversiNilaiKeSkor(9, 0, 10, 0, 10));
        $this->assertSame(71, KonversiService::konversiNilaiKeSkor(45, 20, 55, 10, 80));

        $this->assertSame(99, KonversiService::konversiNilaiKeSkor(3.6, 5.5, 3.9, 3.5, 8.0));
        $this->assertSame(1, KonversiService::konversiNilaiKeSkor(7.0, 5.5, 3.9, 3.5, 8.0));
    }

    public function test_konversi_out_of_valid_range_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);
        KonversiService::konversiNilaiKeSkor(3.0, 5.5, 3.9, 3.5, 8.0);
    }

    public function test_golden_certainty_factor(): void
    {
        $rules = [
            ['id' => 1, 'kode_posisi' => 'STRIKER', 'nama_posisi' => 'Striker', 'kode_atribut' => 'A', 'cf_pakar' => 0.7, 'ambang_skor' => 60, 'aktif' => true],
            ['id' => 2, 'kode_posisi' => 'STRIKER', 'nama_posisi' => 'Striker', 'kode_atribut' => 'B', 'cf_pakar' => 0.5, 'ambang_skor' => 60, 'aktif' => true],
            ['id' => 3, 'kode_posisi' => 'WINGER', 'nama_posisi' => 'Winger', 'kode_atribut' => 'A', 'cf_pakar' => 0.7, 'ambang_skor' => 60, 'aktif' => true],
            ['id' => 4, 'kode_posisi' => 'WINGER', 'nama_posisi' => 'Winger', 'kode_atribut' => 'B', 'cf_pakar' => 0.5, 'ambang_skor' => 60, 'aktif' => true],
            ['id' => 5, 'kode_posisi' => 'WINGER', 'nama_posisi' => 'Winger', 'kode_atribut' => 'C', 'cf_pakar' => 0.25, 'ambang_skor' => 60, 'aktif' => true],
        ];

        $skor = ['A' => 80, 'B' => 70, 'C' => 80, 'D' => 50];
        $hasil = InferenceService::hitungCertaintyFactor($skor, $rules);

        $this->assertSame('WINGER', $hasil['ranking'][0]['kode']);
        $this->assertSame(77.1, $hasil['ranking'][0]['persentase']);

        $this->assertSame('STRIKER', $hasil['ranking'][1]['kode']);
        $this->assertSame(71.4, $hasil['ranking'][1]['persentase']);
    }

    public function test_hungarian_auto_assign(): void
    {
        $pemain = [
            ['id_pemain' => 1, 'nama' => 'Striker A', 'cf_per_posisi' => ['STRIKER' => 90.0, 'KIPER' => 10.0], 'ovr_per_posisi' => ['STRIKER' => 85, 'KIPER' => 40]],
            ['id_pemain' => 2, 'nama' => 'Kiper B', 'cf_per_posisi' => ['STRIKER' => 15.0, 'KIPER' => 92.0], 'ovr_per_posisi' => ['STRIKER' => 45, 'KIPER' => 86]],
        ];
        $slots = [
            ['id_slot' => 10, 'kode_slot' => 'GK', 'kode_posisi' => 'KIPER', 'nama_posisi' => 'Kiper', 'x' => 50, 'y' => 92],
            ['id_slot' => 11, 'kode_slot' => 'ST', 'kode_posisi' => 'STRIKER', 'nama_posisi' => 'Striker', 'x' => 50, 'y' => 14],
        ];

        $res = FormasiService::selesaikanAutoAssign($pemain, $slots);
        $this->assertSame(2, $res['penempatan'][0]['id_pemain']);
        $this->assertSame(1, $res['penempatan'][1]['id_pemain']);
        $this->assertSame(91.0, $res['rata_rata_kecocokan']);
    }
}
