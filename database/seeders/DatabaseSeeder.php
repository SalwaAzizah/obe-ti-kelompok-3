<?php

namespace Database\Seeders;

use App\Models\Cpl;
use App\Models\Dosen;
use App\Models\PengaturanPenilaian;
use App\Models\Role;
use App\Models\User;
use App\Services\Penilaian;
use Illuminate\Database\Seeder;

/** Data awal wajib: peran, akun awal, 12 CPL, parameter penilaian. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $role = [];
        foreach (['admin_prodi', 'dosen', 'kaprodi'] as $nama) {
            $role[$nama] = Role::firstOrCreate(['nama' => $nama])->id;
        }

        // Akun awal: GANTI kata sandi setelah login pertama.
        User::firstOrCreate(['email' => 'admin@obe.test'], ['nama' => 'Admin Prodi', 'role_id' => $role['admin_prodi'], 'password' => 'password', 'aktif' => true]);
        User::firstOrCreate(['email' => 'kaprodi@obe.test'], ['nama' => 'Ketua Program Studi', 'role_id' => $role['kaprodi'], 'password' => 'password', 'aktif' => true]);
        $dosen = User::firstOrCreate(['email' => 'dosen@obe.test'], ['nama' => 'Dosen Contoh', 'role_id' => $role['dosen'], 'password' => 'password', 'aktif' => true]);
        Dosen::firstOrCreate(['user_id' => $dosen->id], ['nama' => $dosen->nama, 'nidn' => '0000000001']);

        // 12 CPL Kurikulum OBE 2024. Deskripsi diisi Admin Prodi lewat Data Master > CPL.
        for ($i = 1; $i <= 12; $i++) {
            $kode = sprintf('CPL-%02d', $i);
            Cpl::firstOrCreate(['kode' => $kode], ['deskripsi' => "Deskripsi {$kode} (ubah sesuai dokumen Kurikulum OBE 2024)", 'kurikulum' => 'OBE 2024']);
        }

        $ket = [
            'target_cpmk' => 'Mahasiswa dinyatakan mencapai CPMK bila nilai CPMK ≥ angka ini.',
            'target_cpl' => 'Mahasiswa dinyatakan mencapai CPL bila nilai CPL ≥ angka ini.',
            'target_mahasiswa_cpl' => 'CPMK/CPL kelas atau angkatan berstatus tercapai bila persentase mahasiswa yang mencapai ≥ angka ini.',
        ];
        foreach (Penilaian::DEFAULT as $kunci => $nilai) {
            PengaturanPenilaian::firstOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai, 'keterangan' => $ket[$kunci]]);
        }
    }
}
