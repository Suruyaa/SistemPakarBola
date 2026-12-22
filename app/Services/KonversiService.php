<?php

namespace App\Services;

use InvalidArgumentException;

class KonversiService
{

    public static function roundHalfUp(float $val): int
    {
        return (int) floor($val + 0.5);
    }

    public static function konversiNilaiKeSkor(
        float $nilai,
        float $nilaiSkor1,
        float $nilaiSkor99,
        float $nilaiValidMin,
        float $nilaiValidMaks
    ): int {
        if ($nilai < $nilaiValidMin || $nilai > $nilaiValidMaks) {
            throw new InvalidArgumentException(
                "Nilai {$nilai} berada di luar rentang valid yang diizinkan ({$nilaiValidMin} - {$nilaiValidMaks})."
            );
        }

        if ($nilaiSkor1 == $nilaiSkor99) {
            throw new InvalidArgumentException('nilai_skor_1 dan nilai_skor_99 tidak boleh sama.');
        }

        $skorFloat = 1.0 + 98.0 * ($nilai - $nilaiSkor1) / ($nilaiSkor99 - $nilaiSkor1);
        $skorFloat = min(99.0, max(1.0, $skorFloat));

        return self::roundHalfUp($skorFloat);
    }
}
