<?php

if (! function_exists('fmt')) {
    /** Format angka gaya Indonesia: 84,70 */
    function fmt($n, int $d = 2): string
    {
        return $n === null || $n === '' ? '-' : number_format((float) $n, $d, ',', '.');
    }
}

if (! function_exists('huruf')) {
    /** Huruf dan bobot mutu (Tabel Konversi PNL), contoh "AB / 3,5". */
    function huruf($nilai): string
    {
        if ($nilai === null) {
            return '-';
        }
        [$h, $mutu] = \App\Services\Penilaian::huruf((float) $nilai);

        return $h.' / '.fmt($mutu, 1);
    }
}
