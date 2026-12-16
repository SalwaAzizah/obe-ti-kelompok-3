<?php

namespace App\Services;

use App\Models\Cpl;
use App\Models\HasilCpl;
use App\Models\HasilCpmk;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\NilaiAsesmen;
use App\Models\PengaturanPenilaian;
use App\Support\Rumus;
use Illuminate\Support\Collection;

/** Mesin hitung CPMK dan CPL (UC-14, UC-15, UC-16). */
class Penilaian
{
    public const DEFAULT = [
        'target_cpmk' => 80,
        'target_cpl' => 80,
        'target_mahasiswa_cpl' => 70,
    ];

    private static array $cache = [];

    public static function param(string $kunci): float
    {
        if (! array_key_exists($kunci, self::$cache)) {
            $v = PengaturanPenilaian::where('kunci', $kunci)->value('nilai');
            self::$cache[$kunci] = $v !== null ? (float) $v : (float) (self::DEFAULT[$kunci] ?? 0);
        }

        return self::$cache[$kunci];
    }

    public static function lupakanCache(): void
    {
        self::$cache = [];
    }

    /** Huruf, bobot mutu, sebutan menurut Tabel Konversi PNL. */
    public static function huruf(?float $nilai): array
    {
        return Rumus::huruf($nilai);
    }

    /**
     * Hitung CPMK semua peserta satu kelas. CPMK dilewati bila total bobot
     * komponen bukan 100% atau ada nilai yang belum terisi.
     *
     * @return string[] peringatan
     */
    public static function hitungKelas(KelasKuliah $kelas, bool $hitungCpl = true): array
    {
        $target = self::param('target_cpmk');
        $peserta = $kelas->peserta()->get();
        $pids = $peserta->pluck('id')->all();
        $komponen = $kelas->komponen()->with('cpmk')->get()->groupBy('cpmk_id');
        $nilai = NilaiAsesmen::whereIn('peserta_kuliah_id', $pids)->get()->groupBy('peserta_kuliah_id');
        $peringatan = [];

        // Hapus hasil CPMK yang komponennya sudah tidak ada.
        HasilCpmk::whereIn('peserta_kuliah_id', $pids)->whereNotIn('cpmk_id', $komponen->keys()->all())->delete();

        foreach ($komponen as $cpmkId => $daftar) {
            $total = $daftar->sum('bobot');
            if (abs($total - 100) > 0.01) {
                $peringatan[] = 'CPMK '.($daftar->first()->cpmk->kode ?? $cpmkId).': total bobot komponen '.fmt($total).'% (harus 100%), belum dihitung.';
                HasilCpmk::whereIn('peserta_kuliah_id', $pids)->where('cpmk_id', $cpmkId)->delete();

                continue;
            }

            foreach ($peserta as $p) {
                $peta = $nilai->get($p->id, collect())->keyBy('komponen_asesmen_id');
                $pasangan = [];
                $lengkap = true;
                foreach ($daftar as $k) {
                    $v = $peta->get($k->id)?->nilai;
                    if ($v === null) {
                        $lengkap = false;
                        break;
                    }
                    $pasangan[] = [(float) $v, (float) $k->bobot];
                }

                if (! $lengkap) {
                    HasilCpmk::where('peserta_kuliah_id', $p->id)->where('cpmk_id', $cpmkId)->delete();

                    continue;
                }

                $n = round(Rumus::nilaiCpmk($pasangan), 2);
                HasilCpmk::updateOrCreate(
                    ['peserta_kuliah_id' => $p->id, 'cpmk_id' => $cpmkId],
                    ['nilai' => $n, 'tercapai' => $n >= $target]
                );
            }
        }

        if ($hitungCpl) {
            self::hitungCplMahasiswa($peserta->pluck('mahasiswa_id')->all());
        }

        return $peringatan;
    }

    /** Hitung CPL per mahasiswa dari hasil CPMK terbaru tiap CPMK. */
    public static function hitungCplMahasiswa(array $mahasiswaIds): void
    {
        $target = self::param('target_cpl');
        $daftarCpl = Cpl::with('cpmkMap')->get();

        foreach (array_unique($mahasiswaIds) as $mid) {
            $terbaru = self::hasilCpmkTerbaru($mid);

            foreach ($daftarCpl as $cpl) {
                $pasangan = [];
                foreach ($cpl->cpmkMap as $m) {
                    if ($m->bobot > 0 && $terbaru->has($m->cpmk_id)) {
                        $pasangan[] = [(float) $terbaru[$m->cpmk_id]->nilai, (float) $m->bobot];
                    }
                }

                $kunci = ['mahasiswa_id' => $mid, 'cpl_id' => $cpl->id];
                if (! $pasangan) {
                    HasilCpl::where($kunci)->delete();

                    continue;
                }

                $n = round(Rumus::nilaiCpl($pasangan), 2);
                HasilCpl::updateOrCreate($kunci, [
                    'nilai' => $n,
                    'tercapai' => $n >= $target,
                    'bobot_terisi' => array_sum(array_column($pasangan, 1)),
                ]);
            }
        }
    }

    /** Hitung ulang seluruh data (setelah bobot kontribusi atau parameter berubah). */
    public static function hitungSemua(): void
    {
        self::lupakanCache();
        foreach (KelasKuliah::all() as $kelas) {
            self::hitungKelas($kelas, false);
        }
        self::hitungCplMahasiswa(Mahasiswa::pluck('id')->all());
    }

    /** Hasil CPMK terbaru (tahun akademik terakhir) tiap CPMK milik satu mahasiswa, di-key cpmk_id. */
    public static function hasilCpmkTerbaru(int $mahasiswaId): Collection
    {
        return HasilCpmk::select('hasil_cpmk.*')
            ->join('peserta_kuliah as pk', 'pk.id', '=', 'hasil_cpmk.peserta_kuliah_id')
            ->join('kelas_kuliah as kk', 'kk.id', '=', 'pk.kelas_kuliah_id')
            ->where('pk.mahasiswa_id', $mahasiswaId)
            ->orderByDesc('kk.tahun_akademik_id')
            ->orderByDesc('hasil_cpmk.id')
            ->get()
            ->unique('cpmk_id')
            ->keyBy('cpmk_id');
    }

    /** Statistik CPL: rata-rata NCPL dan % mahasiswa tercapai, opsional per angkatan. Di-key cpl_id. */
    public static function statistikCpl(?int $angkatan = null): Collection
    {
        return HasilCpl::query()
            ->join('mahasiswa', 'mahasiswa.id', '=', 'hasil_cpl.mahasiswa_id')
            ->when($angkatan, fn ($q) => $q->where('mahasiswa.angkatan', $angkatan))
            ->groupBy('hasil_cpl.cpl_id')
            ->selectRaw('hasil_cpl.cpl_id as cpl_id, COUNT(*) as jml, AVG(hasil_cpl.nilai) as rata, SUM(hasil_cpl.tercapai) as jt')
            ->get()
            ->map(function ($r) {
                $r->persen = Rumus::persen((int) $r->jt, (int) $r->jml);
                $r->status = $r->persen >= self::param('target_mahasiswa_cpl');

                return $r;
            })
            ->keyBy('cpl_id');
    }

    /** Statistik CPMK satu kelas: rata-rata, Jv, Jk, K%. Di-key cpmk_id. */
    public static function statistikCpmkKelas(KelasKuliah $kelas): Collection
    {
        $pids = $kelas->peserta()->pluck('id');

        return HasilCpmk::whereIn('peserta_kuliah_id', $pids)
            ->groupBy('cpmk_id')
            ->selectRaw('cpmk_id, COUNT(*) as jv, SUM(tercapai) as jk, AVG(nilai) as rata')
            ->get()
            ->map(function ($r) {
                $r->persen = Rumus::persen((int) $r->jk, (int) $r->jv);
                $r->status = $r->persen >= self::param('target_mahasiswa_cpl');

                return $r;
            })
            ->keyBy('cpmk_id');
    }
}
