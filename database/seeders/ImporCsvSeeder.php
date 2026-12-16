<?php

namespace Database\Seeders;

use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\CpmkCpl;
use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\KomponenAsesmen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\NilaiAsesmen;
use App\Models\PesertaKuliah;
use App\Models\Role;
use App\Models\TahunAkademik;
use App\Models\User;
use App\Services\Penilaian;
use Illuminate\Database\Seeder;

/**
 * Impor data dari database/data/*.csv. Edit CSV di Excel, lalu:
 *   php artisan db:seed --class=ImporCsvSeeder
 * Aman dijalankan berulang: baris yang sama diperbarui, bukan digandakan.
 */
class ImporCsvSeeder extends Seeder
{
    private int $galat = 0;

    private function baca(string $nama): array
    {
        $path = database_path("data/{$nama}.csv");
        if (! is_file($path)) {
            return [];
        }
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($path));
        $baris = preg_split('/\r\n|\r|\n/', trim($isi));
        $d = substr_count($baris[0], ';') > substr_count($baris[0], ',') ? ';' : ',';
        $kepala = array_map('trim', str_getcsv(array_shift($baris), $d));
        $hasil = [];
        foreach ($baris as $b) {
            if (trim($b, " ;,\t") === '') {
                continue;
            }
            $k = array_pad(array_map('trim', str_getcsv($b, $d)), count($kepala), '');
            $hasil[] = array_combine($kepala, array_slice($k, 0, count($kepala)));
        }

        return $hasil;
    }

    private function warn(string $berkas, string $pesan): void
    {
        $this->galat++;
        $this->command?->warn("[{$berkas}.csv] {$pesan}");
    }

    private function kelas(array $r, string $berkas): ?KelasKuliah
    {
        $mk = MataKuliah::where('kode', $r['mk_kode'])->first();
        $ta = TahunAkademik::where('kode', $r['tahun'])->where('semester', $r['semester'])->first();
        $k = $mk && $ta ? KelasKuliah::where(['mata_kuliah_id' => $mk->id, 'tahun_akademik_id' => $ta->id, 'nama_kelas' => $r['kelas']])->first() : null;
        if (! $k) {
            $this->warn($berkas, "kelas tidak ditemukan: {$r['mk_kode']} {$r['tahun']} {$r['semester']} kelas {$r['kelas']}");
        }

        return $k;
    }

    private function angka(string $v): float
    {
        return (float) str_replace(',', '.', $v);
    }

    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        foreach ($this->baca('dosen') as $r) {
            $u = User::updateOrCreate(['email' => $r['email']], ['nama' => $r['nama'], 'role_id' => Role::where('nama', 'dosen')->value('id'), 'aktif' => true]);
            if ($u->wasRecentlyCreated) {
                $u->update(['password' => 'password']);
            }
            Dosen::updateOrCreate(['user_id' => $u->id], ['nama' => $r['nama'], 'nidn' => $r['nidn'] ?: null]);
        }

        foreach ($this->baca('mahasiswa') as $r) {
            Mahasiswa::updateOrCreate(['nim' => $r['nim']], ['nama' => $r['nama'], 'angkatan' => (int) $r['angkatan']]);
        }

        foreach ($this->baca('tahun_akademik') as $r) {
            TahunAkademik::updateOrCreate(['kode' => $r['kode'], 'semester' => $r['semester']], ['aktif' => in_array(strtolower($r['aktif']), ['1', 'ya', 'true', 'y'], true)]);
        }

        foreach ($this->baca('cpl') as $r) {
            Cpl::updateOrCreate(['kode' => $r['kode']], ['deskripsi' => $r['deskripsi'], 'kurikulum' => 'OBE 2024']);
        }

        foreach ($this->baca('mata_kuliah') as $r) {
            MataKuliah::updateOrCreate(['kode' => $r['kode']], ['nama' => $r['nama'], 'sks' => (int) $r['sks'], 'semester' => (int) $r['semester'], 'kurikulum' => 'OBE 2024']);
        }

        foreach ($this->baca('cpl_mata_kuliah') as $r) {
            $mk = MataKuliah::where('kode', $r['mk_kode'])->first();
            $cpl = Cpl::where('kode', $r['cpl_kode'])->first();
            $mk && $cpl ? $mk->cpl()->syncWithoutDetaching([$cpl->id]) : $this->warn('cpl_mata_kuliah', "tidak ditemukan: {$r['mk_kode']} / {$r['cpl_kode']}");
        }

        foreach ($this->baca('kelas') as $r) {
            $mk = MataKuliah::where('kode', $r['mk_kode'])->first();
            $ta = TahunAkademik::where('kode', $r['tahun'])->where('semester', $r['semester'])->first();
            if (! $mk || ! $ta) {
                $this->warn('kelas', "mata kuliah/tahun tidak ditemukan: {$r['mk_kode']} {$r['tahun']} {$r['semester']}");

                continue;
            }
            $k = KelasKuliah::firstOrCreate(['mata_kuliah_id' => $mk->id, 'tahun_akademik_id' => $ta->id, 'nama_kelas' => $r['kelas']]);
            $d = Dosen::whereHas('user', fn ($q) => $q->where('email', $r['dosen_email']))->first();
            $d ? $k->dosen()->syncWithoutDetaching([$d->id]) : $this->warn('kelas', "dosen tidak ditemukan: {$r['dosen_email']}");
        }

        foreach ($this->baca('peserta') as $r) {
            $k = $this->kelas($r, 'peserta');
            $m = Mahasiswa::where('nim', $r['nim'])->first();
            if ($k && $m) {
                PesertaKuliah::firstOrCreate(['kelas_kuliah_id' => $k->id, 'mahasiswa_id' => $m->id]);
            } elseif ($k) {
                $this->warn('peserta', "NIM tidak ditemukan: {$r['nim']}");
            }
        }

        foreach ($this->baca('cpmk') as $r) {
            $mk = MataKuliah::where('kode', $r['mk_kode'])->first();
            $mk ? Cpmk::updateOrCreate(['mata_kuliah_id' => $mk->id, 'kode' => $r['kode']], ['deskripsi' => $r['deskripsi']]) : $this->warn('cpmk', "mata kuliah tidak ditemukan: {$r['mk_kode']}");
        }

        foreach ($this->baca('cpmk_cpl') as $r) {
            $mk = MataKuliah::where('kode', $r['mk_kode'])->first();
            $cpmk = $mk ? Cpmk::where(['mata_kuliah_id' => $mk->id, 'kode' => $r['cpmk_kode']])->first() : null;
            $cpl = Cpl::where('kode', $r['cpl_kode'])->first();
            if ($cpmk && $cpl) {
                CpmkCpl::updateOrCreate(['cpmk_id' => $cpmk->id, 'cpl_id' => $cpl->id], ['bobot' => $this->angka($r['bobot'])]);
                $mk->cpl()->syncWithoutDetaching([$cpl->id]);
            } else {
                $this->warn('cpmk_cpl', "tidak ditemukan: {$r['mk_kode']} {$r['cpmk_kode']} / {$r['cpl_kode']}");
            }
        }

        foreach ($this->baca('komponen') as $r) {
            $k = $this->kelas($r, 'komponen');
            $cpmk = $k ? Cpmk::where(['mata_kuliah_id' => $k->mata_kuliah_id, 'kode' => $r['cpmk_kode']])->first() : null;
            if ($k && $cpmk) {
                KomponenAsesmen::updateOrCreate(['kelas_kuliah_id' => $k->id, 'cpmk_id' => $cpmk->id, 'nama' => $r['komponen']], ['bobot' => $this->angka($r['bobot'])]);
            } elseif ($k) {
                $this->warn('komponen', "CPMK tidak ditemukan: {$r['mk_kode']} {$r['cpmk_kode']}");
            }
        }

        foreach ($this->baca('nilai') as $r) {
            if ($r['nilai'] === '') {
                continue;
            }
            $k = $this->kelas($r, 'nilai');
            if (! $k) {
                continue;
            }
            $m = Mahasiswa::where('nim', $r['nim'])->first();
            $p = $m ? PesertaKuliah::where(['kelas_kuliah_id' => $k->id, 'mahasiswa_id' => $m->id])->first() : null;
            $cpmk = Cpmk::where(['mata_kuliah_id' => $k->mata_kuliah_id, 'kode' => $r['cpmk_kode']])->first();
            $kom = $cpmk ? KomponenAsesmen::where(['kelas_kuliah_id' => $k->id, 'cpmk_id' => $cpmk->id, 'nama' => $r['komponen']])->first() : null;
            $nilai = $this->angka($r['nilai']);
            if (! $p || ! $kom || $nilai < 0 || $nilai > 100) {
                $this->warn('nilai', "baris ditolak: {$r['nim']} {$r['cpmk_kode']} {$r['komponen']} = {$r['nilai']}");

                continue;
            }
            NilaiAsesmen::updateOrCreate(['peserta_kuliah_id' => $p->id, 'komponen_asesmen_id' => $kom->id], ['nilai' => $nilai]);
        }

        Penilaian::hitungSemua();
        $this->command?->info($this->galat ? "Selesai dengan {$this->galat} peringatan di atas." : 'Selesai tanpa peringatan.');
    }
}
