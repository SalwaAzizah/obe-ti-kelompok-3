<?php

namespace App\Support;

/**
 * Rumus murni (tanpa database) agar mudah diuji.
 * Skala huruf mengikuti Tabel Konversi & Bobot Nilai PNL.
 */
class Rumus
{
    /** N = Σ (nilai komponen × bobot). Bobot dalam persen, total 100. */
    public static function nilaiCpmk(array $pasangan): ?float
    {
        if (! $pasangan) {
            return null;
        }
        $n = 0.0;
        foreach ($pasangan as [$nilai, $bobot]) {
            $n += $nilai * $bobot / 100;
        }

        return $n;
    }

    /**
     * NCPL = Σ (N CPMK × bobot kontribusi). Bila baru sebagian CPMK punya nilai,
     * hasil dinormalisasi terhadap bobot yang sudah terisi.
     */
    public static function nilaiCpl(array $pasangan): ?float
    {
        $tb = 0.0;
        $n = 0.0;
        foreach ($pasangan as [$nilai, $bobot]) {
            $tb += $bobot;
            $n += $nilai * $bobot;
        }

        return $tb > 0 ? $n / $tb : null;
    }

    /** K = Jk ÷ Jv × 100% */
    public static function persen(int|float $jk, int|float $jv): ?float
    {
        return $jv > 0 ? $jk / $jv * 100 : null;
    }

    /** Tabel Konversi & Bobot Nilai PNL: [batas bawah, huruf, bobot mutu, sebutan, rentang]. */
    public const SKALA = [
        [80, 'A', 4.0, 'Istimewa / Sangat Baik', '80 – 100'],
        [75, 'AB', 3.5, 'Baik Sekali', '75 – 79'],
        [70, 'B', 3.0, 'Baik', '70 – 74'],
        [66, 'BC', 2.5, 'Cukup Baik', '66 – 69'],
        [60, 'C', 2.0, 'Cukup', '60 – 65'],
        [40, 'D', 1.0, 'Kurang', '40 – 59'],
        [0, 'E', 0.0, 'Gagal (Wajib Mengulang)', '0 – 39'],
    ];

    /** @return array{0:string,1:float,2:string} huruf, bobot mutu, sebutan */
    public static function huruf(?float $nilai): array
    {
        if ($nilai === null) {
            return ['-', 0.0, '-'];
        }
        foreach (self::SKALA as [$min, $huruf, $mutu, $sebutan]) {
            if ($nilai >= $min) {
                return [$huruf, $mutu, $sebutan];
            }
        }

        return ['E', 0.0, 'Gagal (Wajib Mengulang)'];
    }
}
